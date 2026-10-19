<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SiteNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $title,
        private readonly string $message,
        private readonly string $url,
        private readonly string $kind = 'update',
        private readonly bool $sendEmail = false,
        private readonly bool $storeInDatabase = true,
        private readonly array $meta = [],
    ) {}

    public function via($notifiable): array
    {
        $channels = $this->storeInDatabase ? ['database'] : [];

        if ($this->sendEmail && filled($notifiable->routeNotificationFor('mail'))) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toDatabase($notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'url' => $this->url,
            'kind' => $this->kind,
            'meta' => $this->meta,
        ];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->title)
            ->greeting('Hello '.($notifiable->name ?: 'FanHub+ member'))
            ->line($this->message)
            ->action('Open FanHub+', $this->url)
            ->line('You received this email because of activity on your FanHub+ account.');
    }
}
