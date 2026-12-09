<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Copia dei testi legali mostrati al socio, identificata dall'hash del contenuto
        Schema::create('legal_document_snapshots', function (Blueprint $table) {
            $table->id();
            $table->char('hash', 64)->unique();
            $table->string('version', 20);
            $table->longText('content');
            $table->timestamp('created_at')->nullable();
        });

        // Registro di sola aggiunta: ogni consenso o revoca è una nuova riga, mai modificata
        Schema::create('consent_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->char('subject_email_hash', 64)->index();
            $table->string('type', 40)->index();
            $table->boolean('granted');
            $table->string('source', 60);
            $table->string('document_version', 20)->nullable();
            $table->char('document_hash', 64)->nullable();
            $table->string('ip_truncated', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('created_at')->nullable()->index();
            // Dopo questa data la prova non serve più e viene eliminata (consents:purge)
            $table->date('retain_until')->nullable()->index();
        });

        // Consensi già raccolti prima del registro: senza IP, user agent e copia del testo (non registrati all'epoca)
        $rows = [];
        DB::table('users')->whereNotNull('privacy_accepted_at')->orderBy('id')->each(function ($user) use (&$rows) {
            $rows[] = [
                'user_id' => $user->id,
                'subject_email_hash' => hash('sha256', mb_strtolower(trim($user->email))),
                'type' => 'terms_acceptance',
                'granted' => true,
                'source' => 'backfill',
                'created_at' => $user->privacy_accepted_at,
            ];
        });
        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('consent_logs')->insert($chunk);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('consent_logs');
        Schema::dropIfExists('legal_document_snapshots');
    }
};
