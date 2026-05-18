<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'customer']);
        Role::create(['name' => 'store_manager']);
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'pyton_agent']);

        $customers = [
            ['name' => 'Sofia Martinez', 'email' => 'sofia.martinez@example.com'],
            ['name' => 'Luca Smith', 'email' => 'luca.smith@example.com'],
            ['name' => 'Amira Hassan', 'email' => 'amira.hassan@example.com'],
            ['name' => 'Carlos Rivera', 'email' => 'carlos.rivera@example.com'],
            ['name' => 'Nina Johnson', 'email' => 'nina.johnson@example.com'],
        ];

        foreach ($customers as $customerData) {
            $customer = User::create([
                'name' => $customerData['name'],
                'email' => $customerData['email'],
                'password' => bcrypt('password'),
            ]);
            $customer->assignRole('customer');
        }

        $user1 = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
        $user1->assignRole('admin');


    }
}
