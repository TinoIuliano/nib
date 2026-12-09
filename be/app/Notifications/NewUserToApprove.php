<?php

namespace App\Notifications;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use App\Support\MailTemplates;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Avvisa gli admin che un nuovo utente ha verificato l'email e attende l'approvazione */
class NewUserToApprove extends Notification
{
    public function __construct(public User $newUser) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return MailTemplates::message('new_user_to_approve', [
            'nome' => $notifiable->name,
            'utente' => $this->newUser->displayName(),
            'email' => $this->newUser->email,
        ], UserResource::getUrl('view', ['record' => $this->newUser]));
    }
}
