<x-filament-panels::page>
    <x-filament::section heading="Cerca per email">
        <form wire:submit="cerca" style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: flex-start;">
            <div style="flex: 1 1 auto; min-width: 0;">
                <x-filament::input.wrapper :valid="! $errors->has('email')">
                    <x-filament::input type="email" wire:model="email" placeholder="Email del socio (anche di account eliminati)" required />
                </x-filament::input.wrapper>
                @error('email') <p class="fi-fo-field-wrp-error-message" style="margin-top: 0.5rem;">{{ $message }}</p> @enderror
            </div>
            <x-filament::button type="submit" icon="heroicon-m-magnifying-glass">Cerca</x-filament::button>
        </form>
    </x-filament::section>

    @if ($searched !== '')
        @php($rows = $this->records())
        <x-filament::section :heading="'Prove trovate per '.$searched.': '.$rows->count()">
            <div style="overflow-x: auto;"><table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem;">
                <thead style="border-bottom: 1px solid rgba(128,128,128,.3);"><tr>
                    <th style="padding: 0.75rem 1rem; font-weight: 600; white-space: nowrap;">Data (UTC)</th>
                    <th style="padding: 0.75rem 1rem; font-weight: 600; white-space: nowrap;">Consenso</th>
                    <th style="padding: 0.75rem 1rem; font-weight: 600; white-space: nowrap;">Esito</th>
                    <th style="padding: 0.75rem 1rem; font-weight: 600; white-space: nowrap;">Fonte</th>
                    <th style="padding: 0.75rem 1rem; font-weight: 600; white-space: nowrap;">Versione testi</th>
                    <th style="padding: 0.75rem 1rem; font-weight: 600; white-space: nowrap;">IP (troncato)</th>
                </tr></thead><tbody>

                @forelse ($rows as $row)
                    <tr style="border-top: 1px solid rgba(128,128,128,.2);">
                        <td><div style="padding: 0.75rem 1rem; white-space: nowrap;">{{ $row->created_at?->utc()->format('d/m/Y H:i:s') }}</div></td>
                        <td><div style="padding: 0.75rem 1rem;">{{ \App\Models\ConsentLog::TYPES[$row->type] ?? $row->type }}</div></td>
                        <td>
                            <div style="padding: 0.75rem 1rem;">
                                <x-filament::badge :color="$row->granted ? 'success' : 'danger'">{{ $row->granted ? 'Concesso' : 'Revocato' }}</x-filament::badge>
                            </div>
                        </td>
                        <td><div style="padding: 0.75rem 1rem;">{{ $row->source }}</div></td>
                        <td><div style="padding: 0.75rem 1rem;">{{ $row->document_version ?? '-' }}</div></td>
                        <td><div style="padding: 0.75rem 1rem;">{{ $row->ip_truncated ?? '-' }}</div></td>
                    </tr>
                @empty
                    <tr style="border-top: 1px solid rgba(128,128,128,.2);">
                        <td colspan="6"><div style="padding: 0.75rem 1rem;">Nessuna prova trovata.</div></td>
                    </tr>
                @endforelse
            </tbody></table></div>
        </x-filament::section>
    @endif
</x-filament-panels::page>
