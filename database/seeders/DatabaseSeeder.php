<?php

namespace Database\Seeders;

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
        // 1. Buat Akun ADMIN
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@telkom.ac.id', // Ingat email ini untuk Login!
            'password' => Hash::make('admin123'), // Ingat password ini!
            'role' => 'admin', // Ini kuncinya
        ]);
        
        // 2. Buat Akun Mahasiswa Contoh (Opsional)
        User::create([
            'name' => 'Mahasiswa Telkom',
            'email' => 'maba@telkom.ac.id',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);
    }
}