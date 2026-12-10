<?php

namespace App\Notifications;

use App\Models\Ride;
use App\Models\User;
use App\Support\MailTemplates;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Avvisa l'organizzatore che un socio si è iscritto al suo giro */
class RideParticipantJoined extends Notification
{
    public function __construct(public Ride $ride, public User $participant) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return MailTemplates::message('ride_participant_joined', [
            'nome' => $notifiable->publicName(),
            'giro' => $this->ride->name,
            'data_giro' => $this->ride->starts_at->translatedFormat('l j F Y, H:i'),
            'partecipante' => $this->participant->publicName(),
        ], route('rides.show', $this->ride));
    }
}
