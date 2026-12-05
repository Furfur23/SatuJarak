<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Admin (diambil dari .env agar kredensial tidak tertulis di repository)
        $adminEmail = env('ADMIN_EMAIL');
        $adminPassword = env('ADMIN_PASSWORD');

        if ($adminEmail && $adminPassword) {
            User::updateOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => 'Administrator SatuJarak',
                    'password' => $adminPassword,
                    'is_admin' => true,
                    'role' => 'Admin',
                    'status' => 'Aktif',
                ]
            );
        } else {
            $this->command?->warn('ADMIN_EMAIL atau ADMIN_PASSWORD belum diatur di .env. Pembuatan akun admin dilewati.');
        }

        $this->call([
            LayananSeeder::class,
            PotensiDesaSeeder::class,
        ]);
    }
}
