<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@platform.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create Vendors
        User::create([
            'name' => 'Electronics Hub',
            'email' => 'vendor@hub.com',
            'password' => Hash::make('password'),
            'role' => 'vendor',
            'commission_rate' => 10.00,
            'is_active' => true,
        ]);

        // Create Agents
        User::create([
            'name' => 'John Agent',
            'email' => 'agent@sales.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
            'commission_rate' => 5.00,
            'is_active' => true,
        ]);

        // Create Customers
        User::factory(10)->create([
            'role' => 'customer',
        ]);
    }
}
