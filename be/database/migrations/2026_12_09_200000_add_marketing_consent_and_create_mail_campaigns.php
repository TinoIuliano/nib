<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Data del consenso alle comunicazioni promozionali; null = nessun consenso (o revocato)
            $table->timestamp('marketing_consent_at')->nullable()->after('privacy_accepted_at');
        });

        Schema::create('mail_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->text('body');
            $table->json('roles');
            $table->unsignedInteger('recipients_count');
            $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mail_campaigns');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('marketing_consent_at');
        });
    }
};
