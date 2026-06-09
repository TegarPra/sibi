<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Admin SIBI',
            'username' => 'admin',
            'email' => 'admin@sibi.com',
            'password' => Hash::make('admin123'), // password default: admin123
            'phone' => '081234567890',
            'role' => 'admin',
            'created_by' => null,
            'profile_photo' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}