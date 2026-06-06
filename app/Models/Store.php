<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Models\Invoice;
use App\Models\Branch;
class Store extends Model
{
    protected $fillable = [
        'name',
        'profile_image_url',
        'profile_image_public_id',
    ];

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function invoices(): HasManyThrough
    {
        return $this->hasManyThrough(Invoice::class, Branch::class, 'store_id', 'branch_id', 'id', 'id');
    }

}
