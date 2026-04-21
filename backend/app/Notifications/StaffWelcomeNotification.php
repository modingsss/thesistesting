<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Config;

class StaffWelcomeNotification extends Notification
{
    use Queueable;

    private string $temporaryPassword;
    private string $trainingCenterName;

    public function __construct(string $temporaryPassword, string $trainingCenterName = 'the training center')
    {
        $this->temporaryPassword = $temporaryPassword;
        $this->trainingCenterName = $trainingCenterName;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        // Use SMTP username as from address to ensure Gmail accepts the email
        $fromAddress = Config::get('mail.mailers.smtp.username') ?: Config::get('mail.from.address');
        $fromName = Config::get('mail.from.name', 'Combat Sports Platform');
        
        return (new MailMessage)
            ->from($fromAddress, $fromName)
            ->subject('Your CombatPro Staff Account Has Been Created')
            ->greeting('Hello ' . $notifiable->first_name . '!')
            ->line('Your staff account at **' . $this->trainingCenterName . '** has been created.')
            ->line('Use the following credentials to log in:')
            ->line('**Email:** ' . $notifiable->email)
            ->line('**Temporary Password:** ' . $this->temporaryPassword)
            ->line('For your security, you will be required to set a new password the first time you log in.')
            ->line('If you did not expect this email, please contact your training center owner.')
            ->salutation('Best regards, Combat Sports Management Team');
    }
}
