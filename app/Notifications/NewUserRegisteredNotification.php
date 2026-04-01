<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewUserRegisteredNotification extends Notification
{
    use Queueable;

    protected $user;
    protected $answers;

    public function __construct($user, $answers = [])
    {
        $this->user = $user;
        $this->answers = $answers;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('عضو جديد - تسجيل من الاستبيان')
            ->view('emails.new_user_registered', [
                'notifiable' => $notifiable,
                'user'       => $this->user,
                'answers'    => $this->answers,
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'تسجيل عضو جديد',
            'user_id' => $this->user->id,
            'user_email' => $this->user->email,
            'user_phone' => $this->user->phone,
            'role' => $this->user->role ?? null,
            'answers' => $this->answers,
        ];
    }
}
