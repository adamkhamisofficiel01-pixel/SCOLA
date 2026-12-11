<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordFr extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        $url = $this->resetUrl($notifiable);
        $minutes = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return (new MailMessage)
            ->subject('SCOLA – Réinitialisation de votre mot de passe')
            ->greeting('Bonjour '.($notifiable->prenom ?? '').',')
            ->line('Vous recevez cet e-mail car une demande de réinitialisation du mot de passe a été effectuée pour votre compte SCOLA.')
            ->line('Votre identifiant de connexion est : '.$notifiable->username)
            ->action('Réinitialiser mon mot de passe', $url)
            ->line("Ce lien expirera dans {$minutes} minutes.")
            ->line("Si vous n'êtes pas à l'origine de cette demande, ignorez simplement ce message.")
            ->salutation('— L\'équipe SCOLA');
    }
}
