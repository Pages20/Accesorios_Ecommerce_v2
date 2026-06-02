<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductCustomization extends Model
{
    protected $fillable = ['product_id', 'type', 'label', 'options', 'price_extra', 'is_required'];

    protected $casts = [
        'options' => 'array',
        'price_extra' => 'decimal:2',
        'is_required' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
