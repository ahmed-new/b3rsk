<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class AdminPanelNotification extends Notification
{
    use Queueable;

    protected $title;
    protected $body;
    protected $link;
    protected $meta;
    protected $sendMail;

    public function __construct(string $title, string $body, ?string $link = null, array $meta = [], bool $sendMail = false)
    {
        $this->title = $title;
        $this->body = $body;
        $this->link = $link;
        $this->meta = $meta;
        $this->sendMail = $sendMail;
    }

    public function via(object $notifiable): array
    {
        $channels = ['database', 'broadcast'];
        if ($this->sendMail && !empty($notifiable->email)) {
            $channels[] = 'mail';
        }
        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->title)
            ->view('emails.admin_panel_notification', [
                'title' => $this->title,
                'body'  => $this->body,
                'link'  => $this->link,
                'meta'  => $this->meta,
            ]);
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'link' => $this->link,
            'meta' => $this->meta,
        ];
    }
}
