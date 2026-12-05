<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        // Il vecchio ruolo «user» diventa «socio»
        Role::where('name', 'user')->where('guard_name', 'web')->update(['name' => 'socio']);

        foreach (['admin', 'moderatore', 'socio'] as $name) {
            Role::findOrCreate($name, 'web');
        }

        // Gli utenti senza ruolo diventano soci
        \App\Models\User::doesntHave('roles')->each(fn ($user) => $user->assignRole('socio'));

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Role::where('name', 'socio')->where('guard_name', 'web')->update(['name' => 'user']);
        Role::where('name', 'moderatore')->where('guard_name', 'web')->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
