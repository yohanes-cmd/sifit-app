<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            UserSeeder::class,

        // 1. Jalankan Role & Permission
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
        ]);

        // 2. Buat / Pastikan Akun Super Admin tersedia
        $admin = User::firstOrCreate(
            ['email' => 'pekanbarufarmasi@gmail.com'],
            [
                'name' => 'Pekanbaru Farmasi',
                'password' => Hash::make('password'),
            ]
        );

        if ($admin && method_exists($admin, 'assignRole')) {
            $admin->assignRole('super_admin');
        }

        // 3. Isi Seluruh Konten Resmi Frontend (Profil, Visi Misi, FAQ, Galeri)
        $this->call([
            FrontendContentSeeder::class,
        ]);
    }
}
