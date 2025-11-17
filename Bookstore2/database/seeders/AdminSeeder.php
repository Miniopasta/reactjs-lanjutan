<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk membuat akun admin default.
     */
    public function run(): void
    {
        // Cegah duplikasi akun admin
        if (!User::where('email', 'admin@gmail.com')->exists()) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('password'), // default password
            ]);

            $this->command->info('✅ Akun admin berhasil dibuat:');
            $this->command->warn('Email: admin@gmail.com');
            $this->command->warn('Password: password');
        } else {
            $this->command->info('ℹ️ Akun admin sudah ada, tidak dibuat ulang.');
        }
    }
}
