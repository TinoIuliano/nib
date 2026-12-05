<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('difficulty', 20);
            $table->text('description')->nullable();
            $table->decimal('meeting_lat', 9, 6);
            $table->decimal('meeting_lng', 9, 6);
            $table->timestamps();

            $table->index('starts_at');
        });

        Schema::create('ride_user', function (Blueprint $table) {
            $table->foreignId('ride_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->primary(['ride_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ride_user');
        Schema::dropIfExists('rides');
    }
};
