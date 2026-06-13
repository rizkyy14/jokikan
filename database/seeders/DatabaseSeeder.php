<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Category;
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
        // 1. Seed Tabel Roles
        $adminRole = Role::create(['name' => 'admin']);
        $jokiRole = Role::create(['name' => 'joki']);
        $customerRole = Role::create(['name' => 'customer']);

        // 2. Seed Tabel Users (Membuat Akun Demo untuk Tiap Role)
        User::create([
            'role_id' => $adminRole->id,
            'name' => 'Admin Jokikan',
            'email' => 'admin@jokikan.com',
            'password' => Hash::make('password123'),
            'phone_number' => '081234567890',
        ]);

        User::create([
            'role_id' => $jokiRole->id,
            'name' => 'Ahmad Joki Programming',
            'email' => 'ahmad@jokikan.com',
            'password' => Hash::make('password123'),
            'phone_number' => '081234567891',
        ]);

        User::create([
            'role_id' => $customerRole->id,
            'name' => 'Rizky Customer',
            'email' => 'rizky@gmail.com',
            'password' => Hash::make('password123'),
            'phone_number' => '081234567892',
        ]);

        // 3. Seed Tabel Categories (Kategori Tugas)
        $categories = [
            'Web Development',
            'Mobile Apps',
            'UI/UX Design',
            'Makalah & Jurnal',
            'Berkas & Dokumen',
            'Data Analysis'
        ];

        foreach ($categories ?? [] as $category) {
            Category::create([
                'name' => $category,
                'slug' => Str::slug($category),
            ]);
        }
    }
}