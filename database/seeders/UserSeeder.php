<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'name' => 'Admin Lab',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'unique_key' => Str::uuid(),
        ]);

        UserProfile::create([
            'user_id' => $admin->id,
            'is_profile_complete' => true,
        ]);

        // Member
        $member = User::create([
            'name' => 'Anggota Satu',
            'email' => 'member@lab.com',
            'password' => Hash::make('member123'),
            'role' => 'member',
            'unique_key' => Str::uuid(),
        ]);

        UserProfile::create([
            'user_id' => $member->id,
            'phone_number' => '081234567890',
            'address' => 'Jl. Contoh Alamat',
            'is_profile_complete' => true,
        ]);
    }
}
