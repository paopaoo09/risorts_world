<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class BrandedPasswordResetNotification extends ResetPassword
{
    public function toMail($notifiable)
    {
        $data = [
            'url' => $this->resetUrl($notifiable),
            'userName' => $notifiable->full_name ?? $notifiable->getEmailForPasswordReset(),
            'expiresIn' => config('auth.passwords.'.config('auth.defaults.passwords').'.expire'),
        ];

        return (new MailMessage)
            ->subject('Reset your Amaryllis Cove Resorts password')
            ->view('emails.auth.password-reset', $data)
            ->text('emails.auth.password-reset-text', $data);
    }
}
