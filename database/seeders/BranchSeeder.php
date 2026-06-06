<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Store;
use App\Models\Branch;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stores = Store::all();

        if ($stores->isEmpty()) {
            $this->command->warn('Please run StoreSeeder first.');
            return;
        }

        foreach ($stores as $store) {
            $count = rand(1, 3);
            for ($i = 1; $i <= $count; $i++) {
                Branch::create([
                    'store_id' => $store->id,
                    'name' => $store->name . ' Branch ' . $i,
                ]);
            }
        }
    }
}
