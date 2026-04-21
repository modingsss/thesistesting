<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordResetNotification extends Notification
{
    use Queueable;

    private $resetCode;

    public function __construct($resetCode)
    {
        $this->resetCode = $resetCode;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Combat Sports Platform - Password Reset Code')
            ->greeting('Hello ' . $notifiable->first_name . '!')
            ->line('You requested a password reset. Your verification code is:')
            ->line('**' . $this->resetCode . '**')
            ->line('This code will expire in 10 minutes.')
            ->line('If you did not request a password reset, please ignore this email.')
            ->salutation('Best regards, Combat Sports Management Team');
    }
}
