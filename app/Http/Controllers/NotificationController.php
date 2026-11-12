<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ContentComment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function redirectLegacy(): RedirectResponse
    {
        return redirect()->route('home');
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $kind = $this->requestedKind($request);
        $unreadQuery = $user->unreadNotifications();
        $readQuery = $user->readNotifications();
        if ($kind !== null) {
            $unreadQuery->where('data->kind', $kind);
            $readQuery->where('data->kind', $kind);
        }
        $unreadCount = (clone $unreadQuery)->count();
        $unread = $unreadQuery->latest()->limit(50)->get();
        $recentRead = $readQuery->latest()->limit(15)->get();
        $notifications = $unread->sortByDesc('created_at')
            ->concat($recentRead->sortByDesc('created_at'))
            ->values();
        $actorIds = $notifications->pluck('data.meta.actor_id')->filter()->unique();
        $actors = User::withTrashed()->whereKey($actorIds)->get()->keyBy('id');
        $actorEmails = $notifications->pluck('data.meta.actor_email')->filter()->map(fn ($email) => mb_strtolower($email))->unique();
        $actorsByEmail = User::withTrashed()
            ->whereIn(DB::raw('LOWER(email)'), $actorEmails)
            ->get()
            ->keyBy(fn (User $actor) => mb_strtolower($actor->email));
        $actorNames = $notifications->map(function ($notification) {
            $message = (string) ($notification->data['message'] ?? '');
            return preg_match('/^(.+?) (?:replied to your comment|mentioned you in a reply|commented on|replied on) /u', $message, $matches)
                ? trim($matches[1])
                : null;
        })->filter()->unique();
        $actorsByName = User::withTrashed()
            ->whereIn('name', $actorNames)
            ->get()
            ->groupBy('name')
            ->filter(fn ($matches) => $matches->count() === 1)
            ->map(fn ($matches) => $matches->first());
        $legacyReplyIds = $notifications->filter(function ($notification) {
            $meta = $notification->data['meta'] ?? [];
            return in_array($notification->data['title'] ?? null, ['New reply to your comment', 'You were mentioned in a reply'], true)
                && empty($meta['actor_id'])
                && preg_match('/(?:^|&)comments-(\d+)$/', (string) parse_url($notification->data['url'] ?? '', PHP_URL_FRAGMENT));
        })->map(fn ($notification) => (int) preg_replace('/^comments-/', '', (string) parse_url($notification->data['url'] ?? '', PHP_URL_FRAGMENT)))->unique();
        $legacyReplies = ContentComment::with('user')->whereKey($legacyReplyIds)->get()->keyBy('id');
        $isAdmin = $user->isAdmin();

        return response()->json([
            'unread_count' => $unreadCount,
            'notifications' => $notifications->map(function ($notification) use ($actors, $actorsByEmail, $actorsByName, $legacyReplies, $isAdmin) {
                $meta = is_array($notification->data['meta'] ?? null) ? $notification->data['meta'] : [];
                $message = (string) ($notification->data['message'] ?? '');
                $actor = null;
                $actorDeleted = ! empty($meta['actor_deleted'])
                    || (filled($meta['actor_id'] ?? null) && ! $actors->has($meta['actor_id']));
                if (! $actorDeleted) {
                    $actor = isset($meta['actor_id']) ? $actors->get($meta['actor_id']) : null;
                    if (! $actor && filled($meta['actor_email'] ?? null)) {
                        $actor = $actorsByEmail->get(mb_strtolower($meta['actor_email']));
                    }
                    if (! $actor) {
                        $message = (string) ($notification->data['message'] ?? '');
                        if (preg_match('/^(.+?) (?:replied to your comment|mentioned you in a reply|commented on|replied on) /u', $message, $matches)) {
                            $actor = $actorsByName->get(trim($matches[1]));
                        }
                    }
                    if (! $actor && in_array($notification->data['title'] ?? null, ['New reply to your comment', 'You were mentioned in a reply'], true)) {
                        $replyId = (int) preg_replace('/^comments-/', '', (string) parse_url($notification->data['url'] ?? '', PHP_URL_FRAGMENT));
                        $actor = $legacyReplies->get($replyId)?->user;
                    }
                }
                if ($actor) {
                    $meta = array_merge($meta, [
                        'actor_id' => $actor->getKey(),
                        'actor_name' => $actor->displayName(),
                        'actor_email' => $actor->email,
                        'actor_avatar' => $actor->avatarUrl(),
                        'actor_is_admin' => $actor->isAdmin(),
                        'actor_is_super_admin' => $actor->isSuperAdmin(),
                        'actor_is_banned' => $actor->isBanned(),
                    ]);
                } elseif ($actorDeleted) {
                    $formerName = (string) ($meta['actor_name'] ?? '');
                    $meta = array_merge($meta, [
                        'actor_id' => null,
                        'actor_name' => 'Unavailable',
                        'actor_email' => null,
                        'actor_avatar' => asset('images/fanhub-avatar.svg'),
                        'actor_deleted' => true,
                        'actor_is_admin' => false,
                        'actor_is_super_admin' => false,
                        'actor_is_banned' => false,
                    ]);
                    if ($formerName !== '' && str_starts_with(mb_strtolower($message), mb_strtolower($formerName))) {
                        $message = 'Unavailable'.mb_substr($message, mb_strlen($formerName));
                    }
                }

                return [
                'id' => $notification->id,
                'title' => (string) ($notification->data['title'] ?? 'Update'),
                'message' => $message,
                'url' => (string) ($notification->data['url'] ?? route('home')),
                'kind' => (string) ($notification->data['kind'] ?? 'update'),
                'admin_url' => $isAdmin ? match ($notification->data['kind'] ?? null) {
                    'comment' => route('admin.comments.index', ['status' => 'all']),
                    'feedback' => route('admin.contact.index'),
                    default => null,
                } : null,
                'category' => match ($notification->data['kind'] ?? null) {
                    'comment' => 'Comment',
                    'feedback' => 'Contact Form',
                    default => null,
                },
                'meta' => $meta,
                'read_at' => $notification->read_at?->toISOString(),
                'created_at' => filled($notification->data['meta']['occurred_at'] ?? null)
                    ? \Illuminate\Support\Carbon::parse($notification->data['meta']['occurred_at'])->diffForHumans()
                    : $notification->created_at?->diffForHumans(),
                ];
            })->values(),
        ]);
    }

    public function markRead(Request $request, string $notification): JsonResponse
    {
        $record = $request->user()->notifications()->findOrFail($notification);
        $record->markAsRead();

        return response()->json(['ok' => true, 'unread_count' => $request->user()->unreadNotifications()->count()]);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $query = $request->user()->unreadNotifications();
        if (($kind = $this->requestedKind($request)) !== null) {
            $query->where('data->kind', $kind);
        }
        $query->update(['read_at' => now()]);

        return response()->json(['ok' => true, 'unread_count' => $request->user()->unreadNotifications()->count()]);
    }

    public function clearAll(Request $request): JsonResponse
    {
        $query = $request->user()->notifications();
        if (($kind = $this->requestedKind($request)) !== null) {
            $query->where('data->kind', $kind);
        }
        $query->delete();

        return response()->json(['ok' => true, 'unread_count' => $request->user()->unreadNotifications()->count()]);
    }

    public function destroy(Request $request, string $notification): JsonResponse|RedirectResponse
    {
        $record = $request->user()->notifications()->findOrFail($notification);
        $wasUnread = $record->read_at === null;
        $record->delete();

        $payload = [
            'ok' => true,
            'unread_count' => $wasUnread ? $request->user()->unreadNotifications()->count() : null,
        ];

        return $request->expectsJson()
            ? response()->json($payload)
            : back()->with('success', 'Notification removed.');
    }

    private function requestedKind(Request $request): ?string
    {
        $kind = $request->query('kind');
        abort_if($kind !== null && ! in_array($kind, ['comment', 'feedback', 'rating'], true), 404);

        return $kind;
    }
}
