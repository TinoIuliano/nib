<?php

namespace App\Filament\Resources\AuditLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AuditLogsTable
{
    public const ACTIONS = [
        'user.created' => 'Utente creato',
        'user.approved' => 'Utente approvato',
        'user.approval_revoked' => 'Approvazione revocata',
        'user.updated' => 'Dati utente modificati',
        'user.roles_changed' => 'Ruoli utente modificati',
        'user.deleted' => 'Utente eliminato',
        'csi_card.uploaded' => 'Tessera CSI caricata',
        'csi_card.removed' => 'Tessera CSI rimossa',
        'gpx_track.created' => 'Traccia GPX caricata',
        'gpx_track.deleted' => 'Traccia GPX eliminata',
        'ride.created' => 'Giro creato',
        'ride.updated' => 'Giro modificato',
        'ride.deleted' => 'Giro eliminato',
        'page.created' => 'Pagina creata',
        'page.updated' => 'Pagina modificata',
        'page.deleted' => 'Pagina eliminata',
        'news_feed.created' => 'Fonte notizie creata',
        'news_feed.updated' => 'Fonte notizie modificata',
        'news_feed.deleted' => 'Fonte notizie eliminata',
        'sponsor.created' => 'Sponsor creato',
        'sponsor.updated' => 'Sponsor modificato',
        'sponsor.deleted' => 'Sponsor eliminato',
        'meeting_point.created' => 'Punto di incontro creato',
        'meeting_point.updated' => 'Punto di incontro modificato',
        'meeting_point.deleted' => 'Punto di incontro eliminato',
        'contact_message.deleted' => 'Messaggio ricevuto eliminato',
        'menu.reordered' => 'Ordine del menù admin modificato',
        'menu.reset' => 'Ordine del menù admin ripristinato',
        'maintenance.enabled' => 'Manutenzione attivata',
        'maintenance.disabled' => 'Manutenzione disattivata',
        'notice.updated' => 'Avviso del sito aggiornato',
        'notice_preset.created' => 'Messaggio predefinito creato',
        'notice_preset.updated' => 'Messaggio predefinito modificato',
        'notice_preset.deleted' => 'Messaggio predefinito eliminato',
        'member.data_exported' => 'Dati scaricati dal socio',
        'consent.searched' => 'Registro consensi consultato',
        'consent.exported' => 'Prove di consenso esportate',
        'consent.purged' => 'Prove di consenso scadute eliminate',
        'campaign.sent' => 'Mail inviata agli iscritti',
    ];

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Data')->dateTime('d/m/Y H:i:s')->sortable(),
                TextColumn::make('user.name')->label('Eseguita da')->placeholder('-'),
                TextColumn::make('action')->label('Azione')->badge()
                    ->formatStateUsing(fn (string $state) => self::ACTIONS[$state] ?? $state),
                TextColumn::make('subject_label')->label('Oggetto')->placeholder('-')->searchable(),
                TextColumn::make('details')->label('Dettagli')
                    ->formatStateUsing(fn ($state) => collect($state)->map(
                        fn ($value, $key) => $key.': '.(is_array($value) ? implode(', ', $value) : $value)
                    )->implode(' | '))
                    ->wrap(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('action')->label('Azione')->options(self::ACTIONS),
            ]);
    }
}
