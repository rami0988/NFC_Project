<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;
use App\Models\Store;
use Illuminate\Support\Facades\Http;

class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create multiple stores and multiple branches per store
        $storeNames = [
            'Main Electronics Store',
            'Gadget Galaxy',
            'Tech Haven',
            'Digital Dreams',
            'Circuit Central',
        ];

        foreach ($storeNames as $index => $storeName) {
            $profileImageUrl = null;

            // Try to upload a profile image from picsum.photos
            try {
                $imageUrl = "https://picsum.photos/400/400?random=" . uniqid();
                $response = Http::get($imageUrl);

                if ($response->successful()) {
                    $profileImageUrl = $imageUrl;
            $branchCount = rand(1, 3);
            for ($i = 1; $i <= $branchCount; $i++) {
                Branch::create([
                    'store_id' => $store->id,
                    'name' => $storeName . ' - Branch ' . $i,
                ]);
            }
        }
    }catch (\Exception $e) {
                // Log the error and continue without a profile image
                \Log::error("Failed to fetch profile image for store '{$storeName}': " . $e->getMessage());
            }

            $store = Store::create([
                'name' => $storeName,
                'profile_image_url' => $profileImageUrl,
            ]);
        }
}
}
