<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'contact' => '09171234567',
            'password' => Hash::make('password'), 
            'is_admin' => true,
            'email_verified_at' => now(), 
        ]);

        $this->call([
            ProductSeeder::class,
        ]);
    }
}
