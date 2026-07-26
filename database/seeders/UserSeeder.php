<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo admin mặc định
        User::create([
            'UserID' => 'AD' . strtoupper(\Illuminate\Support\Str::random(8)),
            'UserName' => 'Administrator',
            'Email' => 'admin@englishlistening.com',
            'Password' => Hash::make('admin123'),
            'Role' => 'admin',
            'Status' => 'active',
            'CreatedAt' => now()
        ]);

        // Tạo user mẫu
        User::create([
            'UserID' => 'US' . strtoupper(\Illuminate\Support\Str::random(8)),
            'UserName' => 'John Doe',
            'Email' => 'user@englishlistening.com',
            'Password' => Hash::make('user123'),
            'Role' => 'user',
            'SDT' => '0123456789',
            'Status' => 'active',
            'CreatedAt' => now()
        ]);
    }
}