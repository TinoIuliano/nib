<x-filament-panels::page>
    <p class="text-sm text-gray-500 dark:text-gray-400">
        Scrivi il messaggio, controllalo con «Anteprima», prova l'invio a te stesso e poi invialo. Le mail usano lo stesso
        modello grafico, con il logo, degli altri messaggi del sito.
    </p>

    <form class="space-y-6">
        {{ $this->form }}
    </form>

    <x-filament::section heading="Ultimi invii">
        @forelse ($this->campagneRecenti() as $campagna)
            <p class="text-sm">
                {{ $campagna->created_at->format('d/m/Y H:i') }} — <strong>{{ $campagna->subject }}</strong>
                ({{ $campagna->recipients_count }} destinatari; ruoli: {{ implode(', ', $campagna->roles) }})
            </p>
        @empty
            <p class="text-sm text-gray-500">Nessun invio effettuato.</p>
        @endforelse
    </x-filament::section>
</x-filament-panels::page>
