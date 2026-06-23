<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'featured_image',
        'category_id',
        'subcategory_id',
        'brand_id',
        'price',
        'sale_price',
        'is_sale',
        'description',
        'status'
    ];

    protected $appends = ['final_price', 'discount_label', 'discount_percentage', 'original_price', 'has_category_discount', 'has_sale_discount'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    /**
     * Check if product has active category discount
     */
    public function getHasCategoryDiscountAttribute(): bool
    {
        $category = $this->category;
        return $category && $category->is_discount_active && $category->discount_value > 0;
    }

    /**
     * Check if product has sale discount (no category discount)
     */
    public function getHasSaleDiscountAttribute(): bool
    {
        if ($this->has_category_discount) {
            return false;
        }
        return $this->is_sale && $this->sale_price && $this->sale_price > 0 && $this->sale_price < $this->price;
    }

    /**
     * Get the final price
     */
    public function getFinalPriceAttribute(): float
    {
        // Priority 1: Category discount
        if ($this->has_category_discount) {
            return $this->category->applyDiscount($this->price);
        }

        // Priority 2: Product sale price
        if ($this->has_sale_discount) {
            return $this->sale_price;
        }

        return $this->price;
    }

    /**
     * Get original price (before any discount)
     */
    public function getOriginalPriceAttribute(): float
    {
        return $this->price;
    }

    /**
     * Get discount label
     */
    public function getDiscountLabelAttribute(): ?string
    {
        // Category discount label
        if ($this->has_category_discount) {
            if ($this->category->discount_type === 'percentage') {
                return '-' . round($this->category->discount_value) . '%';
            }
            return '-$' . number_format($this->category->discount_value, 0);
        }

        // Sale discount label
        if ($this->has_sale_discount) {
            $discount = round((($this->price - $this->sale_price) / $this->price) * 100);
            return '-' . $discount . '%';
        }

        return null;
    }

    /**
     * Get discount percentage
     */
    public function getDiscountPercentageAttribute(): ?int
    {
        if ($this->has_category_discount && $this->category->discount_type === 'percentage') {
            return round($this->category->discount_value);
        }

        if ($this->has_sale_discount) {
            return round((($this->price - $this->sale_price) / $this->price) * 100);
        }

        return null;
    }

    /**
     * Check if product has ANY discount
     */
    public function hasDiscount(): bool
    {
        return $this->discount_label !== null;
    }

    /**
     * Get image URL
     */
    public function imageUrl(): string
    {
        if ($this->relationLoaded('images') && $this->images->isNotEmpty()) {
            return asset('storage/' . $this->images->first()->image);
        }

        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }

        return asset('frontend/assets/images/no-image.png');
    }
}