<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Models\Branch;
use App\Models\PosDevice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have products and stores seeded first
        $products = Product::all();
        $stores = Store::all();
        $users = User::all();

        if ($products->isEmpty() || $stores->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Please run ProductSeeder, StoreSeeder, and UserSeeder first.');
            return;
        }

        // Create a set of invoices with consistent store->branch->pos_device relations
        for ($i = 0; $i < 20; $i++) {
            $store = $stores->random();
            $user = $users->random();

            // pick a branch that belongs to the store
            $branch = $store->branches()->inRandomOrder()->first();
            if (! $branch) {
                // no branch for this store, skip
                continue;
            }

            // pick a pos device on that branch
            $pos = $branch->pos_devices()->inRandomOrder()->first();
            if (! $pos) {
                // no pos device for this branch, skip
                continue;
            }

            $subtotal = rand(50, 2000);
            $tax = $subtotal * 0.1;
            $total = $subtotal + $tax;

            $invoice = Invoice::create([
                'uuid' => Str::uuid(),
                'external_invoice_id' => 'POS-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT),
                'user_id' => $user->id,
                'store_id' => $store->id,
                'branch_id' => $branch->id,
                'pos_device_id' => $pos->id,
                'claimed' => true,
                'claimed_at' => Carbon::now(),
                'expires_at' => Carbon::now()->addDays(7),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'currency' => 'EUR',
                'payment_method' => 'cash',
                'status' => ['created', 'claimed', 'cancelled'][rand(0, 2)],
            ]);

            // Create 1-8 realistic invoice items per invoice
            $numItems = rand(1, 8);
            $itemSubtotal = 0;

            for ($j = 0; $j < $numItems; $j++) {
                $product = $products->random();
                $quantity = rand(1, 5);
                $unitPrice = rand(10, 1000);
                $itemTotal = $quantity * $unitPrice;

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total' => $itemTotal,
                ]);

                $itemSubtotal += $itemTotal;
            }

            // Recalculate totals based on actual items
            $invoice->update([
                'subtotal' => $itemSubtotal,
                'tax' => $itemSubtotal * 0.1,
                'total' => $itemSubtotal * 1.1,
            ]);
        }
    }
}
