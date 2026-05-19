<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@ongc.com',
            'password' => Hash::make('password'),
        ]);
        
        $this->command->info('User created: admin@ongc.com / password');
    }
}