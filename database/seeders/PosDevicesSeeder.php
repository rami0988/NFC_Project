<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Store;
use App\Models\Branch;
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

        if ($branches->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Please run StoreSeeder and UserSeeder first.');
            return;
        }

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
