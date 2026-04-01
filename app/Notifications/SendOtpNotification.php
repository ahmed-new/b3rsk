<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class SendOtpNotification extends Notification
{
    use Queueable;

    protected $otp;

    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('رمز التحقق - بعرسك')
            ->greeting('مرحباً!')
            ->line('رمز التحقق الخاص بك هو:')
            ->line('**' . $this->otp . '**')
            ->line('هذا الرمز صالح لمدة 10 دقائق فقط.')
            ->line('إذا لم تطلب هذا الرمز، يرجى تجاهل هذه الرسالة.')
            ->salutation('مع تحيات فريق بعرسك');
    }
}