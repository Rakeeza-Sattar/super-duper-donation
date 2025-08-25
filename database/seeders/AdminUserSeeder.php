<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@harf.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $admin->assignRole('super_admin');
    }
}