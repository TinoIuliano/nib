<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gpx_tracks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('path');
            $table->json('route');
            $table->unsignedInteger('distance_m');
            $table->unsignedSmallInteger('ascent_m')->nullable();
            $table->timestamps();
        });

        Schema::table('rides', function (Blueprint $table) {
            $table->foreignId('gpx_track_id')->nullable()->after('meeting_lng')->constrained('gpx_tracks')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('rides', function (Blueprint $table) {
            $table->dropConstrainedForeignId('gpx_track_id');
        });

        Schema::dropIfExists('gpx_tracks');
    }
};
