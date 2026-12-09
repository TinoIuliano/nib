<?php

namespace App\Notifications;

use App\Support\MailTemplates;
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
        return MailTemplates::message('account_approved', ['nome' => $notifiable->name], route('login'));
    }
}
