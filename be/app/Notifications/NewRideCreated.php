<?php

namespace App\Notifications;

use App\Models\Ride;
use App\Support\MailTemplates;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Avvisa i soci che è stato inserito un nuovo giro */
class NewRideCreated extends Notification
{
    public function __construct(public Ride $ride) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return MailTemplates::message('new_ride', [
            'nome' => $notifiable->publicName(),
            'giro' => $this->ride->name,
            'data_giro' => $this->ride->starts_at->translatedFormat('l j F Y, H:i'),
            'organizzatore' => $this->ride->organizer->publicName(),
        ], route('rides.show', $this->ride));
    }
}
