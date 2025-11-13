<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; // <-- Import model User
use Illuminate\Support\Facades\Hash; // <-- Import Hash facade

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        User::updateOrCreate(
            [
                'email' => 'admin@gmail.com' 
            ],
            [
                'name' => 'Admin Toko',
                'password' => Hash::make('admin123'), 
                'email_verified_at' => now(),
            ]
        );
    }
}
