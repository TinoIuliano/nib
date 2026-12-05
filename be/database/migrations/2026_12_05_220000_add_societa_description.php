<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $paragrafi = [
            'Napoli in Bike, iniziativa a carattere sportivo, nasce nel 2020, un anno che ha segnato profondamente il mondo intero. La pandemia non ha stravolto soltanto la nostra quotidianità, ma anche gli animi delle persone, costrette a combattere contro un nemico invisibile che ci ha isolati fisicamente dagli affetti per paura del contagio.',
            'Mentre ogni Paese concentrava le proprie energie nello studio del virus, la Campania si è distinta fin dalle prime fasi per la capacità di tutelarsi, riuscendo a fronteggiare l’emergenza Covid-19 in modo ineccepibile grazie allo straordinario impegno del personale sanitario.',
            'Il lockdown ha inevitabilmente colpito il tessuto economico, turistico e sociale di Napoli, una delle metropoli più grandi e affascinanti d\'Italia. Eppure, proprio in quel silenzio surreale, la città ha saputo regalare al mondo immagini di rara bellezza paesaggistica e umana, lontane dal caos quotidiano.',
            'Le restrizioni, svuotando le strade dal traffico, hanno messo a nudo l\'essenza di Napoli, esaltandone lo splendore dal lungomare al centro storico. Perché Napoli, tanto criticata quanto meravigliosa, è un angolo di paradiso ricco di storia, cultura e tradizioni che meritano di essere valorizzate.',
            'È da questa consapevolezza che prende vita “Napoli in Bike”. La risposta al perché è già nel nome: la bicicletta è per eccellenza il mezzo migliore per scoprire un territorio. Permette di muoversi in libertà, senza inquinare, raggiungendo anche gli angoli più nascosti della città — e a Napoli ce ne sono infiniti.',
        ];

        $html = collect($paragrafi)->map(fn (string $testo) => '<p>'.e($testo).'</p>')->implode('');

        // Non sovrascrive un contenuto già scritto dall'amministrazione
        DB::table('pages')
            ->where('slug', 'societa')
            ->where(fn ($query) => $query->whereNull('content')->orWhere('content', ''))
            ->update(['content' => $html, 'updated_at' => now()]);
    }

    public function down(): void
    {
        //
    }
};
