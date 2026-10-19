<?php

namespace App\Support;

use App\Models\User;
use App\Notifications\SiteNotification;

class SiteNotifications
{
    public static function actorMeta(User $actor, ?string $heading = null): array
    {
        return array_filter([
            'actor_id' => $actor->getKey(),
            'actor_name' => $actor->displayName(),
            'actor_email' => $actor->email,
            'actor_avatar' => $actor->avatarUrl(),
            'heading' => $heading,
        ], static fn ($value) => $value !== null);
    }

    public static function notifyAdmins(
        string $title,
        string $message,
        string $url,
        string $kind,
        ?int $exceptUserId = null,
        array $meta = [],
        array $exceptUserIds = [],
    ): void {
        if (filled($meta['actor_email'] ?? null)) {
            $actor = User::withTrashed()->whereRaw('LOWER(email) = ?', [mb_strtolower($meta['actor_email'])])->first();
            if ($actor) {
                $meta = array_merge($meta, self::actorMeta($actor, $meta['heading'] ?? null));
            }
        }

        User::query()
            ->where('is_admin', true)
            ->when($exceptUserId, fn ($query) => $query->whereKeyNot($exceptUserId))
            ->when($exceptUserIds !== [], fn ($query) => $query->whereNotIn('id', $exceptUserIds))
            ->each(fn (User $admin) => $admin->notify(new SiteNotification($title, $message, $url, $kind, meta: $meta)));
    }
}
