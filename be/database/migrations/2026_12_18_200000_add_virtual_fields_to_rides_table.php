<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rides', function (Blueprint $table) {
            $table->string('type', 10)->default('reale')->after('name');
            $table->string('virtual_platform', 30)->nullable()->after('type');
            $table->string('virtual_link', 255)->nullable()->after('virtual_platform');
            $table->decimal('meeting_lat', 9, 6)->nullable()->change();
            $table->decimal('meeting_lng', 9, 6)->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('rides')->whereNull('meeting_lat')->update(['meeting_lat' => 0, 'meeting_lng' => 0]);

        Schema::table('rides', function (Blueprint $table) {
            $table->decimal('meeting_lat', 9, 6)->nullable(false)->change();
            $table->decimal('meeting_lng', 9, 6)->nullable(false)->change();
            $table->dropColumn(['type', 'virtual_platform', 'virtual_link']);
        });
    }
};
