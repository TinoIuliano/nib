<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notice_presets', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10)->default('info');
            $table->string('title', 120);
            $table->string('text', 1000);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notice_presets');
    }
};
