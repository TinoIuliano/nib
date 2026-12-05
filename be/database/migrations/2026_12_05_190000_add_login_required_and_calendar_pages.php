<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->boolean('login_required')->default(false)->after('is_visible');
        });

        DB::table('pages')->whereIn('slug', ['squadra', 'completino', 'storico-giri'])->update(['login_required' => true]);
        DB::table('pages')->where('slug', 'eventi')->update(['route_name' => 'events.index']);

        // «Gare» subito dopo «Eventi»
        $eventi = DB::table('pages')->where('slug', 'eventi')->value('position');
        $posizione = $eventi === null ? (int) DB::table('pages')->max('position') + 1 : $eventi + 1;

        if ($eventi !== null) {
            DB::table('pages')->where('position', '>=', $posizione)->increment('position');
        }

        if (! DB::table('pages')->where('slug', 'gare')->exists()) {
            DB::table('pages')->insert([
                'title' => 'Gare',
                'slug' => 'gare',
                'route_name' => 'races.index',
                'content' => null,
                'position' => $posizione,
                'is_visible' => true,
                'login_required' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('pages')->where('slug', 'gare')->delete();
        DB::table('pages')->where('slug', 'eventi')->update(['route_name' => null]);

        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('login_required');
        });
    }
};
