<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sponsors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('url', 500);
            $table->string('logo_path', 255);
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Voce di menù pubblica «Sponsor», subito dopo «Gare»
        $gare = DB::table('pages')->where('slug', 'gare')->value('position');
        $posizione = $gare === null ? (int) DB::table('pages')->max('position') + 1 : $gare + 1;

        if ($gare !== null) {
            DB::table('pages')->where('position', '>=', $posizione)->increment('position');
        }

        if (! DB::table('pages')->where('slug', 'sponsor')->exists()) {
            DB::table('pages')->insert([
                'title' => 'Sponsor',
                'slug' => 'sponsor',
                'route_name' => 'sponsors.index',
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
        DB::table('pages')->where('slug', 'sponsor')->delete();
        Schema::dropIfExists('sponsors');
    }
};
