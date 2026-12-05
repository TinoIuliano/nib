<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Impostazioni del sito modificabili dall'admin (chiave/valore)
        Schema::create('site_settings', function (Blueprint $table) {
            $table->string('key', 60)->primary();
            $table->text('value')->nullable();
            $table->timestamp('updated_at')->nullable();
        });

        $html = '<p>Questo sito usa cookie tecnici, necessari al funzionamento (sessione di accesso e sicurezza), che non richiedono consenso.</p>'
            .'<p>Con il tuo consenso, e solo se il tracciamento è attivo, usiamo Google Tag Manager per misurare in forma statistica come viene usato il sito. Se rifiuti, non viene caricato nessuno strumento di terze parti. Puoi cambiare scelta in ogni momento dal link «Gestisci cookie» in fondo alla pagina; la scelta viene richiesta di nuovo dopo circa sei mesi.</p>';

        if (! DB::table('pages')->where('slug', 'cookie-policy')->exists()) {
            DB::table('pages')->insert([
                'title' => 'Cookie policy',
                'slug' => 'cookie-policy',
                'content' => $html,
                'position' => (int) DB::table('pages')->max('position') + 1,
                'is_visible' => true,
                'login_required' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        DB::table('pages')->where('slug', 'cookie-policy')->delete();
    }
};