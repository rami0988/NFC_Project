<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Store;

class StoreSeeder extends Seeder
{
     /**
      * Run the database seeds.
      */
     public function run(): void
     {
          // Create multiple stores and multiple branches per store
          $stores = [
               [
                    'Name' => 'Nike',
                    'ProfileImageUrl' => 'https://res.cloudinary.com/dqwxegpun/image/upload/v1780145787/w3z3ir5bmbcozzb40zqc.jpg'
               ],
               [
                    'Name' => 'Adidas',
                    'ProfileImageUrl' => 'https://res.cloudinary.com/dqwxegpun/image/upload/v1780146138/w2u8vuf9t8ao5qdikmxv.png'
               ],
               [
                    'Name' => 'carfour',
                    'ProfileImageUrl' => 'https://res.cloudinary.com/dqwxegpun/image/upload/v1780149282/gzmul627j6katuokr6rh.png'
               ],
               [
                    'Name' => 'shein',
                    'ProfileImageUrl' => 'https://res.cloudinary.com/dqwxegpun/image/upload/v1780149352/xjamz0qc5zwlp0ylyvjd.png'
               ],
               [
                    'Name' => 'Zara',
                    'ProfileImageUrl' => 'https://res.cloudinary.com/dqwxegpun/image/upload/v1780150679/oyvhweom96b0kdvklun1.jpg'
               ]
          ];

          foreach ($stores as $index => $storeData) {
               $profileImageUrl = $storeData['ProfileImageUrl'] ?? null;
               $storeName = $storeData['Name'];

               Store::create([
                    'name' => $storeName,
                    'profile_image_url' => $profileImageUrl,
               ]);
          }
     }
}
