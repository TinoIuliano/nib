<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('caption');
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        // Pagina «Completini»: l'indirizzo resta /pagine/completino, il titolo e le foto sono modificabili dal pannello
        DB::table('pages')->where('slug', 'completino')->whereIn('title', ['Completino', 'Completino 2026'])->update(['title' => 'Completini']);

        $page = DB::table('pages')->where('slug', 'completino')->first();
        $source = public_path('images/completino-2026.png');

        if ($page && is_file($source)) {
            Storage::disk('public')->put('pages/completino-2026.png', file_get_contents($source));
        }

        if ($page && Storage::disk('public')->exists('pages/completino-2026.png')) {
            DB::table('page_images')->insert([
                'page_id' => $page->id,
                'path' => 'pages/completino-2026.png',
                'caption' => 'Completino 2026',
                'position' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('page_images');
    }
};