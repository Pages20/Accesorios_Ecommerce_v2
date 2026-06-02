<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'price', 'compare_price',
        'stock', 'sku', 'colors', 'is_customizable', 'is_featured', 'is_new',
        'is_active', 'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'colors' => 'array',
        'is_customizable' => 'boolean',
        'is_featured' => 'boolean',
        'is_new' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->where('type', 'product')->orderBy('sort_order');
    }

    public function modelPhotos(): HasMany
    {
        return $this->hasMany(ModelPhoto::class)->orderBy('sort_order');
    }

    public function customizations(): HasMany
    {
        return $this->hasMany(ProductCustomization::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderByRaw("CASE color WHEN 'Rosa' THEN 1 WHEN 'Verde' THEN 2 WHEN 'Morado' THEN 3 ELSE 4 END");
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('type', 'product')->orderBy('sort_order');
    }

    public function defaultVariant()
    {
        return $this->hasOne(ProductVariant::class)->where('is_default', true);
    }
}
