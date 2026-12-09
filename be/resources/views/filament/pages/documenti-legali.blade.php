<x-filament-panels::page>
    @php($documenti = $this->documenti())
    <x-filament::section heading="Documenti del menù «i»" description="Si aprono in una pagina di stampa: usa «Stampa / Salva come PDF» del browser per ottenere il PDF. Il testo si modifica da «Pagine e menù».">
        <div style="overflow-x: auto;"><table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem;">
            <thead style="border-bottom: 1px solid rgba(128,128,128,.3);"><tr>
                <th style="padding: 0.75rem 1rem; font-weight: 600;">Documento</th>
                <th style="padding: 0.75rem 1rem; font-weight: 600;">Pubblicato</th>
                <th style="padding: 0.75rem 1rem; font-weight: 600;">Aggiornato il</th>
                <th style="padding: 0.75rem 1rem; font-weight: 600;">Stampa / PDF</th>
            </tr></thead>
            <tbody>
                @foreach ($documenti as $documento)
                    <tr style="border-top: 1px solid rgba(128,128,128,.2);">
                        <td><div style="padding: 0.75rem 1rem;">{{ $documento->title }}</div></td>
                        <td><div style="padding: 0.75rem 1rem;"><x-filament::badge :color="$documento->is_visible ? 'success' : 'gray'">{{ $documento->is_visible ? 'Sì' : 'No' }}</x-filament::badge></div></td>
                        <td><div style="padding: 0.75rem 1rem; white-space: nowrap;">{{ $documento->updated_at?->format('d/m/Y H:i') }}</div></td>
                        <td><div style="padding: 0.75rem 1rem;">
                            <x-filament::button tag="a" size="sm" icon="heroicon-m-printer" target="_blank" :href="route('admin.documenti.stampa', ['slug' => $documento->slug])">Stampa</x-filament::button>
                        </div></td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        <div class="admin-btn-stack" style="margin-top: 1rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <x-filament::button tag="a" icon="heroicon-m-printer" target="_blank" :href="route('admin.documenti.stampa', ['slug' => 'tutti'])">Tutti i documenti</x-filament::button>
        </div>
    </x-filament::section>
</x-filament-panels::page>
