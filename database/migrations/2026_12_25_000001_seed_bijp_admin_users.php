<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->whereIn('email', [
                'superadmin@jasamaintenancetrafo.com',
                'admin@jasamaintenancetrafo.com',
                'superadmin@pancajayaequipment.com',
                'admin@pancajayaequipment.com',
            ])
            ->delete();

        DB::table('users')->updateOrInsert(
            ['email' => 'superadmin@ptborneoibanjayaperkasa.com'],
            [
                'name'              => 'Super Admin PT BIJP',
                'email'             => 'superadmin@ptborneoibanjayaperkasa.com',
                'password'          => Hash::make('BijpSuperAdmin2026!'),
                'role'              => 'superadmin',
                'permissions'       => null,
                'is_active'         => true,
                'email_verified_at' => now(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]
        );

        DB::table('users')->updateOrInsert(
            ['email' => 'karin@ptborneoibanjayaperkasa.com'],
            [
                'name'              => 'Karin',
                'email'             => 'karin@ptborneoibanjayaperkasa.com',
                'password'          => Hash::make('KarinAdmin2026!'),
                'role'              => 'admin',
                'permissions'       => json_encode([
                    'dashboard', 'analytics', 'services', 'service_categories',
                    'gallery', 'articles', 'testimonials', 'clients',
                    'leads', 'wa', 'page_management',
                ]),
                'is_active'         => true,
                'email_verified_at' => now(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]
        );
    }

    public function down(): void
    {
        // No-op for safety
    }
};
