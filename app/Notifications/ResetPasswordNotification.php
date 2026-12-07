<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    public function __construct(#[\SensitiveParameter] private readonly string $token) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $resetUrl = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        return (new MailMessage)
            ->subject(trans('auth.password_reset_mail_subject'))
            ->greeting(trans('auth.password_reset_mail_greeting', ['name' => $notifiable->name]))
            ->line(trans('auth.password_reset_mail_line'))
            ->action(trans('auth.reset_password_button'), $resetUrl)
            ->line(trans('auth.password_reset_mail_expiry', ['minutes' => config('auth.passwords.users.expire', 60)]))
            ->line(trans('auth.password_reset_mail_ignore'));
    }
}
