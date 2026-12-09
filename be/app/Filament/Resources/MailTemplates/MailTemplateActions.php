<?php

namespace App\Filament\Resources\MailTemplates;

use App\Models\MailTemplate;
use App\Support\MailTemplates;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Mail;

class MailTemplateActions
{
    /** @return array{subject: string, body: string, action_label: ?string} Testo del form se si sta modificando, altrimenti quello salvato */
    private static function currentText(MailTemplate $record, mixed $livewire): array
    {
        $data = $livewire instanceof EditRecord ? $livewire->data : $record->only(['subject', 'body', 'action_label']);

        return [
            'subject' => (string) ($data['subject'] ?? ''),
            'body' => MailTemplates::html($data['body'] ?? ''),
            'action_label' => $data['action_label'] ?? $record->action_label,
        ];
    }

    private static function rendered(MailTemplate $record, mixed $livewire): array
    {
        return MailTemplates::renderTemplate(self::currentText($record, $livewire), MailTemplates::examples($record->key), url('/'));
    }

    public static function preview(): Action
    {
        return Action::make('anteprima')
            ->label('Anteprima')
            ->icon(Heroicon::OutlinedEye)
            ->color('gray')
            ->modalHeading('Anteprima con dati di esempio')
            ->modalWidth('3xl')
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Chiudi')
            ->modalContent(fn (MailTemplate $record, $livewire) => view('filament.mail-preview', self::rendered($record, $livewire)));
    }

    public static function sendTest(): Action
    {
        return Action::make('prova')
            ->label('Invia prova a me')
            ->icon(Heroicon::OutlinedPaperAirplane)
            ->color('gray')
            ->requiresConfirmation()
            ->modalDescription(fn () => 'La mail di prova, con dati di esempio, viene inviata a '.auth()->user()->email.'.')
            ->action(function (MailTemplate $record, $livewire): void {
                $rendered = self::rendered($record, $livewire);
                Mail::html($rendered['html'], fn ($message) => $message->to(auth()->user()->email)->subject('[PROVA] '.$rendered['subject']));
                Notification::make()->title('Mail di prova inviata')->success()->send();
            });
    }

    public static function restoreDefault(): Action
    {
        return Action::make('ripristina')
            ->label('Ripristina testo predefinito')
            ->icon(Heroicon::OutlinedArrowUturnLeft)
            ->color('danger')
            ->requiresConfirmation()
            ->modalDescription('Il testo attuale viene sostituito da quello predefinito.')
            ->action(function (MailTemplate $record, $livewire): void {
                $record->update(MailTemplates::defaults($record->key));
                $livewire->refreshFormData(['subject', 'body', 'action_label']);
                Notification::make()->title('Testo predefinito ripristinato')->success()->send();
            });
    }
}
