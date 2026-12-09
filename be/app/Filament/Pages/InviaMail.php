<?php

namespace App\Filament\Pages;

use App\Mail\CampaignMessage;
use App\Models\AuditLog;
use App\Models\MailCampaign;
use App\Support\MailTemplates;
use App\Support\Newsletter;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Mail;

class InviaMail extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaperAirplane;

    protected static ?string $navigationLabel = 'Invia mail agli iscritti';

    protected static ?string $title = 'Invia mail agli iscritti';

    protected static ?string $slug = 'invia-mail';

    protected string $view = 'filament.pages.invia-mail';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function mount(): void
    {
        $this->form->fill(['roles' => ['socio']]);
    }

    private function recipientsCount(?array $roles = null): int
    {
        $roles ??= $this->data['roles'] ?? [];

        return $roles ? Newsletter::recipients($roles)->count() : 0;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                CheckboxList::make('roles')->label('Destinatari per ruolo')
                    ->options(Newsletter::roleOptions())
                    ->required()
                    ->live()
                    ->helperText('Ricevono la mail solo i soci approvati, con email verificata e consenso alle comunicazioni promozionali (che ciascuno può dare o revocare dal proprio profilo).'),
                Text::make(fn ($get) => new HtmlString('Destinatari attuali: <strong>'.$this->recipientsCount($get('roles') ?? []).'</strong>')),
                TextInput::make('subject')->label('Oggetto')->required()->maxLength(255),
                RichEditor::make('body')->label('Testo')->required()
                    ->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList', 'undo', 'redo'])
                    ->helperText('Puoi usare {nome} per inserire il nome del destinatario. In fondo a ogni mail compare il link per annullare l\'iscrizione.'),
            ])
            ->statePath('data');
    }

    /** @return array{subject: string, html: string} */
    public function rendered(): array
    {
        return CampaignMessage::compose(
            (string) ($this->data['subject'] ?? ''),
            MailTemplates::html($this->data['body'] ?? ''),
            auth()->user(),
            '#',
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('anteprima')
                ->label('Anteprima')
                ->icon(Heroicon::OutlinedEye)
                ->color('gray')
                ->modalHeading('Anteprima (il nome è quello dell\'amministratore)')
                ->modalWidth('3xl')
                ->modalSubmitAction(false)
                ->modalCancelActionLabel('Chiudi')
                ->modalContent(fn () => view('filament.mail-preview', $this->rendered())),
            Action::make('prova')
                ->label('Invia prova a me')
                ->icon(Heroicon::OutlinedEnvelope)
                ->color('gray')
                ->requiresConfirmation()
                ->action(function (): void {
                    $this->form->validate();
                    $rendered = $this->rendered();
                    Mail::html($rendered['html'], fn ($message) => $message->to(auth()->user()->email)->subject('[PROVA] '.$rendered['subject']));
                    Notification::make()->title('Mail di prova inviata')->success()->send();
                }),
            Action::make('invia')
                ->label('Invia agli iscritti')
                ->icon(Heroicon::OutlinedPaperAirplane)
                ->requiresConfirmation()
                ->modalHeading('Confermi l\'invio?')
                ->modalDescription(fn () => 'La mail verrà inviata a '.$this->recipientsCount().' soci. L\'operazione non si può annullare.')
                ->action(fn () => $this->invia()),
        ];
    }

    public function invia(): void
    {
        abort_unless(static::canAccess(), 403);

        $data = $this->form->getState();
        $recipients = Newsletter::recipients($data['roles'])->get();

        if ($recipients->isEmpty()) {
            Notification::make()->title('Nessun destinatario: nessun socio con consenso nei ruoli scelti')->warning()->send();

            return;
        }

        $campaign = MailCampaign::create([
            'subject' => $data['subject'],
            'body' => MailTemplates::html($data['body']),
            'roles' => $data['roles'],
            'recipients_count' => $recipients->count(),
            'sent_by' => auth()->id(),
        ]);

        foreach ($recipients as $recipient) {
            Mail::to($recipient)->queue(new CampaignMessage($campaign, $recipient));
        }

        AuditLog::record('campaign.sent', $campaign, $campaign->subject, ['destinatari' => $recipients->count(), 'ruoli' => $data['roles']]);

        $this->form->fill(['roles' => $data['roles']]);
        Notification::make()->title('Mail inviata a '.$recipients->count().' soci')->success()->send();
    }

    /** Ultimi invii, mostrati sotto il form */
    public function campagneRecenti()
    {
        return MailCampaign::latest()->limit(10)->get();
    }
}
