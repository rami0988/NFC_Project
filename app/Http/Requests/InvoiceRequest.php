<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed $image
 */
class InvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'invoice_id' => 'required|string|max:255',
            'subtotal' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:255',
            'currency' => 'required|string|max:3',
            'voucher' => 'nullable|numeric|max:255',
            'invoice_items' => 'required|array',
            'invoice_items.*.product_id' => 'nullable|exists:products,id|required_without:invoice_items.*.product_name',
            'invoice_items.*.product_name' => 'nullable|string|max:255|required_without:invoice_items.*.product_id',
            'invoice_items.*.quantity' => 'required|integer|min:1',
            'invoice_items.*.unit_price' => 'required|numeric|min:0',
            'invoice_items.*.total' => 'required|numeric|min:0',
        ];
    }
}
