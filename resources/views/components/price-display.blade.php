@props(['product'])

<div class="price-wrapper">
    @if($product->hasDiscount())
        <!-- Show discount badge -->
        <span class="discount-badge">{{ $product->discount_label }}</span>
        
        <!-- Show original price with strikethrough -->
        <span class="original-price" style="text-decoration: line-through; color: #999; font-size: 0.9em;">
            ${{ number_format($product->original_price, 2) }}
        </span>
        
        <!-- Show final price -->
        <span class="final-price" style="color: #e74c3c; font-weight: bold;">
            ${{ number_format($product->final_price, 2) }}
        </span>
    @else
        <!-- No discount, show regular price -->
        <span class="regular-price" style="font-weight: bold;">
            ${{ number_format($product->price, 2) }}
        </span>
    @endif
</div>

<style>
.price-wrapper {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.discount-badge {
    background: #e74c3c;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: bold;
}

.final-price {
    font-size: 1.1em;
}
</style>