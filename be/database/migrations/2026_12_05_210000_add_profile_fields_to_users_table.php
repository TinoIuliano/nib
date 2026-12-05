<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('avatar_path')->nullable()->after('last_name');
            $table->unsignedTinyInteger('age')->nullable()->after('avatar_path');
            $table->decimal('weight', 4, 1)->nullable()->after('age');
            $table->string('strava_url')->nullable()->after('weight');
            $table->string('phone', 30)->nullable()->after('strava_url');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'last_name', 'avatar_path', 'age', 'weight', 'strava_url', 'phone']);
        });
    }
};