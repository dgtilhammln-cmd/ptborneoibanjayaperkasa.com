<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus akun admin lama dari proyek sebelumnya
        DB::table('users')
            ->whereIn('email', [
                'superadmin@jasamaintenancetrafo.com',
                'admin@jasamaintenancetrafo.com',
                'superadmin@pancajayaequipment.com',
                'admin@pancajayaequipment.com',
            ])
            ->delete();

        // 1. Super Admin PT Borneo Iban Jaya Perkasa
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

        // 2. Admin atas nama Karin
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

        $this->command?->info('[OK] Akun Admin PT Borneo Iban Jaya Perkasa berhasil dibuat!');
        $this->command?->info('     Super Admin : superadmin@ptborneoibanjayaperkasa.com / BijpSuperAdmin2026!');
        $this->command?->info('     Admin Karin : karin@ptborneoibanjayaperkasa.com / KarinAdmin2026!');
        $this->command?->info('     Login URL   : https://ptborneoibanjayaperkasa.hvmdigital.id/admin/login');
    }
}
