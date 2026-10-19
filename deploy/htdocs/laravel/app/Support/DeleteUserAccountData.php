<?php

namespace App\Support;

use App\Models\Feedback;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Removes account access and private data while preserving anonymized community history. */
class DeleteUserAccountData
{
    public function delete(User $user): void
    {
        $commentIds = DB::table('content_comments')->where('user_id', $user->id)->pluck('id');
        $contacts = Feedback::query()
            ->where('user_id', $user->id)
            ->get(['id', 'reference_code', 'name']);

        $formerNames = $contacts->pluck('name')->merge([$user->name, $user->displayName()])->filter()->unique();

        DB::transaction(function () use ($user, $commentIds, $contacts, $formerNames): void {
            DB::table('sessions')->where('user_id', $user->id)->delete();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();

            // The deleted user's own inbox goes away with the account.
            DB::table('notifications')
                ->where('notifiable_type', User::class)
                ->where('notifiable_id', $user->id)
                ->delete();

            // Keep contact requests for the admin team, but remove identifying details.
            Feedback::where('user_id', $user->id)->update([
                'user_id' => null,
                'name' => 'Unavailable',
                'email' => null,
                'submitter_deleted_at' => now(),
            ]);

            // Public comments and replies remain visible with no account reference.
            DB::table('content_comments')->where('user_id', $user->id)->update(['user_id' => null]);

            if (Schema::hasTable('chat_sessions')) {
                DB::table('chat_sessions')->where('user_id', $user->id)->delete();
            }

            $notificationIds = $this->actorNotificationIds($user);
            if ($contacts->isNotEmpty()) {
                $contactIds = $contacts->pluck('id');
                $contactReferences = $contacts->pluck('reference_code')->filter();
                $notificationIds = $notificationIds->merge(
                    DB::table('notifications')
                        ->where('notifiable_type', Feedback::class)
                        ->whereIn('notifiable_id', $contactIds)
                        ->pluck('id')
                );
                if ($contactReferences->isNotEmpty()) {
                    $notificationIds = $notificationIds->merge(
                        DB::table('notifications')->whereIn('data->meta->reference', $contactReferences)->pluck('id')
                    );
                }
            }

            // Older comment alerts may not carry an actor ID; match them to preserved comments.
            if ($commentIds->isNotEmpty()) {
                DB::table('notifications')->where('data->kind', 'comment')
                    ->get(['id', 'data'])
                    ->each(function ($notification) use ($commentIds, &$notificationIds): void {
                        $data = is_array($notification->data)
                            ? $notification->data
                            : json_decode((string) $notification->data, true);
                        if (! is_array($data)) {
                            return;
                        }
                        $commentId = $data['meta']['comment_id'] ?? null;
                        $fragment = parse_url($data['url'] ?? '', PHP_URL_FRAGMENT);
                        if (! $commentId && preg_match('/^comments-(\d+)$/', (string) $fragment, $matches)) {
                            $commentId = (int) $matches[1];
                        }
                        if ($commentId && $commentIds->contains((int) $commentId)) {
                            $notificationIds->push($notification->id);
                        }
                    });
            }

            $this->markActorsUnavailable($notificationIds, $user, $formerNames);

            if (! $user->forceDelete()) {
                throw new \RuntimeException('The account could not be permanently deleted.');
            }
        });
    }

    private function actorNotificationIds(User $user): Collection
    {
        return DB::table('notifications')->where(function ($query) use ($user): void {
            $query->where('data->meta->actor_id', (string) $user->id)
                ->orWhere('data->meta->actor_id', $user->id)
                ->orWhere('data->meta->actor_email', $user->email);
        })->pluck('id');
    }

    private function markActorsUnavailable(Collection $notificationIds, User $user, Collection $formerNames): void
    {
        $avatar = asset('images/fanhub-avatar.svg');

        foreach ($notificationIds->unique() as $id) {
            $notification = DB::table('notifications')->where('id', $id)->first(['id', 'data']);
            if (! $notification) {
                continue;
            }

            $data = is_array($notification->data)
                ? $notification->data
                : json_decode((string) $notification->data, true);
            if (! is_array($data)) {
                continue;
            }

            $meta = is_array($data['meta'] ?? null) ? $data['meta'] : [];
            $meta = array_merge($meta, [
                'actor_id' => null,
                'actor_name' => 'Unavailable',
                'actor_email' => null,
                'actor_avatar' => $avatar,
                'actor_deleted' => true,
                'actor_is_admin' => false,
                'actor_is_super_admin' => false,
                'actor_is_banned' => false,
            ]);
            $data['meta'] = $meta;

            $message = (string) ($data['message'] ?? '');
            foreach ($formerNames as $name) {
                if (str_starts_with(mb_strtolower($message), mb_strtolower($name))) {
                    $data['message'] = 'Unavailable'.mb_substr($message, mb_strlen($name));
                    break;
                }
            }

            DB::table('notifications')->where('id', $id)->update([
                'data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ]);
        }
    }
}
