<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder: UserSeeder
 *
 * Membuat 2 akun admin awal untuk AW Tour Operator.
 * Data ini digunakan untuk login ke panel admin.
 *
 * Cara jalankan:
 * php artisan db:seed --class=UserSeeder
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin Utama ────────────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@awtour.com'],
            [
                'name'     => 'Admin AW Tour',
                'role'     => 'admin',
                'password' => Hash::make('AWAdi565280'),
            ]
        );

        // ── Admin Kedua ────────────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin2@awtour.com'],
            [
                'name'     => 'Admin Dua',
                'role'     => 'admin',
                'password' => Hash::make('AdiOperator90900'),
            ]
        );

        $this->command->info('✅ UserSeeder: 2 akun admin berhasil dibuat.');
    }
}
