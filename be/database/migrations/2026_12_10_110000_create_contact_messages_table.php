<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 255);
            $table->string('subject', 30);
            $table->text('message');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // Voce di menù pubblica «Contattaci», subito dopo «Sponsor»
        $sponsor = DB::table('pages')->where('slug', 'sponsor')->value('position');
        $posizione = $sponsor === null ? (int) DB::table('pages')->max('position') + 1 : $sponsor + 1;

        if ($sponsor !== null) {
            DB::table('pages')->where('position', '>=', $posizione)->increment('position');
        }

        if (! DB::table('pages')->where('slug', 'contattaci')->exists()) {
            DB::table('pages')->insert([
                'title' => 'Contattaci',
                'slug' => 'contattaci',
                'route_name' => 'contact.show',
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
        DB::table('pages')->where('slug', 'contattaci')->delete();
        Schema::dropIfExists('contact_messages');
    }
};
