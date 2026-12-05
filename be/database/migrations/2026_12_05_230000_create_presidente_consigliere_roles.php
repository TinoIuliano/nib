<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    // Presidente e consigliere sono cariche sociali: nel sito si comportano come un socio qualsiasi
    public function up(): void
    {
        foreach (['presidente', 'consigliere'] as $name) {
            Role::findOrCreate($name, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Role::whereIn('name', ['presidente', 'consigliere'])->where('guard_name', 'web')->delete();
    }
};