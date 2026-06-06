<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
   
    public function run(): void
    {
        Role::create(['name' => 'customer']);
        Role::create(['name' => 'store_manager']);
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'pyton_agent']);

        $customers = [
            ['name' => 'Zaid', 'email' => 'zaid@gmail.com'],
            ['name' => 'Rami', 'email' => 'rami@gmail.com'],
            ['name' => 'Ahmad', 'email' => 'ahmad@gmail.com'],
            ['name' => 'Sara', 'email' => 'sara@gmail.com'],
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
            'email' => 'admin@gmail.com',
            'password' => bcrypt('123@admin'),
        ]);
        $user1->assignRole('admin');


    }
}
