<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@designflow.test',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('Admin');

        $user = User::create([
            'name' => 'Test User',
            'email' => 'user@designflow.test',
            'password' => Hash::make('password'),
        ]);
        $user->assignRole('User');
    }
}
