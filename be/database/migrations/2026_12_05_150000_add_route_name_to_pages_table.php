<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pagine che puntano a una rotta del sito invece di avere un contenuto proprio
        Schema::table('pages', function (Blueprint $table) {
            $table->string('route_name')->nullable()->after('slug');
        });

        $now = now();

        DB::table('pages')->insert([
            'title' => 'Storico Giri',
            'slug' => 'storico-giri',
            'route_name' => 'rides.history',
            'position' => (int) DB::table('pages')->max('position') + 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        DB::table('pages')->where('slug', 'storico-giri')->delete();

        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('route_name');
        });
    }
};
