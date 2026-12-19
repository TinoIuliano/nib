<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Lo Storico Giri resta raggiungibile dalla home: lo si toglie dal menù hamburger
    public function up(): void
    {
        DB::table('pages')->where('slug', 'storico-giri')->delete();
    }

    public function down(): void
    {
        if (! DB::table('pages')->where('slug', 'storico-giri')->exists()) {
            DB::table('pages')->insert([
                'title' => 'Storico Giri',
                'slug' => 'storico-giri',
                'route_name' => 'rides.history',
                'content' => null,
                'position' => (int) DB::table('pages')->max('position') + 1,
                'is_visible' => true,
                'login_required' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
};
