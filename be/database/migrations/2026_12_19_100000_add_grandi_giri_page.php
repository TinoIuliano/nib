<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('pages')->where('slug', 'grandi-giri')->exists()) {
            return;
        }

        // Voce di menù pubblica «Grandi Giri», subito dopo «Gare»
        $gare = DB::table('pages')->where('slug', 'gare')->value('position');
        $posizione = $gare === null ? (int) DB::table('pages')->max('position') + 1 : $gare + 1;

        if ($gare !== null) {
            DB::table('pages')->where('position', '>=', $posizione)->increment('position');
        }

        DB::table('pages')->insert([
            'title' => 'Grandi Giri',
            'slug' => 'grandi-giri',
            'route_name' => 'grandi-giri.index',
            'content' => null,
            'position' => $posizione,
            'is_visible' => true,
            'login_required' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('pages')->where('slug', 'grandi-giri')->delete();
    }
};
