<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'image',
        'short_description',
        'status',
        'discount_value',
        'discount_type',
        'is_discount_active'
    ];

    protected $casts = [
        'is_discount_active' => 'boolean',
    ];

    // Helper to calculate discounted price
    public function applyDiscount(float $price): float
    {
        if (!$this->is_discount_active || !$this->discount_value) {
            return $price;
        }

        if ($this->discount_type === 'percentage') {
            return $price - ($price * $this->discount_value / 100);
        }

        // Fixed amount discount
        return max(0, $price - $this->discount_value);
    }

    public function getDiscountLabel(): string
    {
        if (!$this->is_discount_active || !$this->discount_value) {
            return 'No Discount';
        }

        if ($this->discount_type === 'percentage') {
            return $this->discount_value . '% OFF';
        }

        return '$' . number_format($this->discount_value, 2) . ' OFF';
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}