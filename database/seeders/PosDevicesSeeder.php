<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Store;
use App\Models\Branch;
use App\Models\Invoice;
use App\Models\PosDevice;
use App\Models\User;



class PosDevicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $branches = Branch::with('store')->get();
        $users = User::all();


        PosDevice::create([
                    'name' => 'POS-token',
                    'api_token' => 'bb7f835441b0dd38083386a6b1feaf48',
                    'status' => 'active',
                    'branch_id' => $branches->random()->id,
                    'created_by' => $users->random()->id,
                ]);

        foreach ($branches as $branch) {
            // create 1-2 pos devices per branch
            $count = rand(1, 2);
            for ($i = 0; $i < $count; $i++) {
                PosDevice::create([
                    'name' => 'POS-' . strtoupper(substr(sha1(uniqid()), 0, 6)),
                    'api_token' => bin2hex(random_bytes(16)),
                    'status' => 'active',
                    'branch_id' => $branch->id,
                    'created_by' => $users->random()->id,
                ]);
            }
        }
    }

}
