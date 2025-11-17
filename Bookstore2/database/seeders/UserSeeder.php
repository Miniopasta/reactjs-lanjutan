<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * 🌱 Jalankan seeder untuk tabel users.
     *
     * Membuat akun default:
     * - 🛡️ Super Admin (admin@example.com / admin123)
     * - 👤 Customer User (customer@example.com / password123)
     */
    public function run(): void
    {
        $this->command->info('👥 Menjalankan UserSeeder...');

        // 🛡️ ADMIN DEFAULT
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'], // Cegah duplikasi
            [
                'name'       => 'Super Admin',
                'password'   => Hash::make('admin123'),
                'role'       => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        if ($admin->wasRecentlyCreated) {
            $this->command->info('✅ Admin berhasil dibuat: admin@example.com (password: admin123)');
        } else {
            $this->command->warn('⚠️ Admin sudah ada, tidak dibuat ulang.');
        }

        // 👤 CUSTOMER DEFAULT
        $customer = User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name'       => 'Customer User',
                'password'   => Hash::make('password123'),
                'role'       => 'customer',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        if ($customer->wasRecentlyCreated) {
            $this->command->info('✅ Customer berhasil dibuat: customer@example.com (password: password123)');
        } else {
            $this->command->warn('⚠️ Customer sudah ada, tidak dibuat ulang.');
        }

        $this->command->info('🎉 UserSeeder selesai dijalankan!');
    }
}
