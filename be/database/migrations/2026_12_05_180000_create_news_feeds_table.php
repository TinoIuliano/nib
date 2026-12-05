<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_feeds', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('url', 500);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        $now = now();

        foreach ([
            ['Cicloweb', 'https://www.cicloweb.it/feed/'],
            ['Bikeitalia', 'https://www.bikeitalia.it/feed/'],
            ['Cyclinside', 'https://www.cyclinside.it/feed/'],
        ] as $i => [$name, $url]) {
            DB::table('news_feeds')->insert(['name' => $name, 'url' => $url, 'is_active' => true, 'position' => $i + 1, 'created_at' => $now, 'updated_at' => $now]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('news_feeds');
    }
};
