<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserApproved extends Notification
{
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Il tuo account è stato approvato'))
            ->greeting(__('Ciao :name,', ['name' => $notifiable->name]))
            ->line(__('La tua registrazione è stata approvata: ora puoi accedere a :app.', ['app' => config('app.name')]))
            ->action(__('Accedi'), route('login'));
    }
}
