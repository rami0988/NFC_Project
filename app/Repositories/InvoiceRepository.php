<?php

namespace App\Repositories;

use App\Models\Invoice;
use App\Exceptions\InvoiceNotFoundException;
use App\Models\Product;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class InvoiceRepository
{
    /**
     * Default eager loaded relations.
     */
    private array $relations = [
        'items',
        'store',
        'branch',
    ];

    /**
     * Create invoice.
     */
    public function create(array $data): Invoice
    {
        return Invoice::create($data);
    }

    /**
     * Find invoice by UUID with row locking.
     */
    public function findByUuid(string $uuid): Invoice
    {
        try {
            return Invoice::with($this->relations)
                ->where('uuid', $uuid)
                ->lockForUpdate()
                ->firstOrFail();

        } catch (ModelNotFoundException $e) {

            Log::warning('Invoice not found by UUID', [
                'uuid' => $uuid,
            ]);

            throw new ModelNotFoundException(
                'Invoice not found.'
            );
        }
    }

    /**
     * Find invoice by ID.
     */
    public function findById(int $id): Invoice
    {
        try {
            return Invoice::with($this->relations)
                ->findOrFail($id);

        } catch (ModelNotFoundException $e) {

            Log::warning('Invoice not found by ID', [
                'invoice_id' => $id,
            ]);

            throw new ModelNotFoundException(
                'Invoice not found.'
            );
        }
    }

    /**
     * Get invoices by user ID.
     */
    public function getByUserId(int $userId): Collection
    {
        return Invoice::with($this->relations)
            ->where('user_id', $userId)
            ->latest('claimed_at')
            ->latest('id')
            ->get();
    }

    /**
     * Get invoices list by user ID.
     */
   public function userInvoices(int $userId): Collection
{
    return Invoice::query()
        ->with([
            'store:id,name,profile_image_url',
            'branch:id,name',
        ])
        ->select([
            'id',
            'store_id',
            'branch_id',
            'total',
            'claimed_at',
        ])
        ->where('user_id', $userId)
        ->latest('claimed_at')
        ->latest('id')
        ->get();
}

    /**
     * Update invoice.
     */
    public function update(
        Invoice $invoice,
        array $data
    ): Invoice {
        $invoice->update($data);

        return $invoice->fresh($this->relations);
    }

    /**
     * Delete invoice.
     */
    public function delete(Invoice $invoice): bool
    {
        return $invoice->delete();
    }

    public function getProductName(?int $productId): ?string
    {
        if (! $productId) {
            return null;
        }

        try {
            $product = Product::findOrFail($productId);
            return $product->name;
        } catch (ModelNotFoundException $e) {
            Log::warning('Product not found for invoice item', [
                'product_id' => $productId,
            ]);
            return null;
        }
    }
}