<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@fashion.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Categories
        $categoryData = [
            ['nama' => 'Dress', 'icon' => 'suit-heart', 'deskripsi' => 'Koleksi dress wanita cantik'],
            ['nama' => 'Kemeja', 'icon' => 'suit-club', 'deskripsi' => 'Kemeja pria dan wanita'],
            ['nama' => 'Celana', 'icon' => 'scissors', 'deskripsi' => 'Celana berbagai model'],
            ['nama' => 'Rok', 'icon' => 'suit-diamond', 'deskripsi' => 'Rok wanita trendy'],
            ['nama' => 'Blazer', 'icon' => 'briefcase', 'deskripsi' => 'Blazer formal dan casual'],
            ['nama' => 'Batik', 'icon' => 'palette', 'deskripsi' => 'Batik modern dan tradisional'],
            ['nama' => 'Hijab', 'icon' => 'flower1', 'deskripsi' => 'Hijab dan aksesoris muslim'],
            ['nama' => 'Aksesoris', 'icon' => 'gem', 'deskripsi' => 'Aksesoris fashion'],
        ];

        foreach ($categoryData as $data) {
            Category::create([
                'nama' => $data['nama'],
                'slug' => Str::slug($data['nama']),
                'deskripsi' => $data['deskripsi'],
                'icon' => $data['icon'],
            ]);
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('');
        $this->command->info('Login Credentials:');
        $this->command->info('==================');
        $this->command->info('Admin: admin@fashion.com / password');
        $this->command->info('');
        $this->command->info('Silakan daftar sebagai UMKM Owner baru untuk menambahkan data UMKM Anda.');
    }
}
