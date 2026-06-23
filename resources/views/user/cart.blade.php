<x-userlayout title="Shopping Cart">
    <div class="container mt-13 mb-10 mb-3">
        <div class="row">
            <h2 class="mb-3 blue">Shopping Cart</h2>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($cartItems->count() > 0)
                <div class="col-lg-8 col-12 mb-4 mb-lg-0">
                    <div class="cart-items">

                        <div class="cart-header">
                            <span>Product</span>
                            <span>Price</span>
                            <span>Quantity</span>
                            <span>Total</span>
                            <span>Remove</span>
                        </div>

                        @php
                            $totalSavings = 0;
                            $categoryDiscountTotal = 0;
                            $saleDiscountTotal = 0;
                        @endphp

                        @foreach($cartItems as $item)
                            @php
                                $hasCategoryDiscount = $item->attributes->discount_type === 'category';
                                $hasSaleDiscount = $item->attributes->discount_type === 'sale';
                                $hasAnyDiscount = $hasCategoryDiscount || $hasSaleDiscount;

                                $originalPrice = (float) ($item->attributes->original_price ?? 0);
                                $qty = (int) $item->quantity;

                                $finalTotal = (float) $item->price * $qty;
                                $originalTotal = $hasAnyDiscount ? $originalPrice * $qty : 0;

                                $itemSavings = $hasAnyDiscount
                                    ? max(0, $originalTotal - $finalTotal)
                                    : 0;

                                $totalSavings += $itemSavings;

                                if ($hasCategoryDiscount) {
                                    $categoryDiscountTotal += $itemSavings;
                                } elseif ($hasSaleDiscount) {
                                    $saleDiscountTotal += $itemSavings;
                                }
                            @endphp

                            <div class="cart-item"
                                 data-item-id="{{ $item->id }}"
                                 data-price="{{ $item->price }}"
                                 data-original-price="{{ $originalPrice }}">

                                <div class="product-infos">
                                    <div class="product-images">
                                        <img src="{{ $item->attributes->image }}" alt="{{ $item->name }}">
                                    </div>

                                    <div class="product-details">
                                        <div class="product-name">{{ $item->name }}</div>

                                        @if($item->attributes->size)
                                            <div class="product-size">Size: {{ $item->attributes->size }}</div>
                                        @endif

                                        <div class="product-brand">{{ $item->attributes->brand }}</div>

                                        @if($hasCategoryDiscount && $item->attributes->discount_label)
                                            <div class="mt-1">
                                                <span class="badge bg-danger" style="font-size: 0.7rem;">
                                                    {{ $item->attributes->discount_label }} OFF
                                                </span>
                                            </div>
                                        @endif

                                        @if($hasSaleDiscount)
                                            <div class="mt-1">
                                                <span class="badge bg-warning" style="font-size: 0.7rem; color: #000;">
                                                    🔥 Sale Price
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="price-col">
                                    @if($hasAnyDiscount)
                                        <div class="original-price" style="text-decoration: line-through; color: #999; font-size: 0.85em;">
                                            ${{ number_format($originalPrice, 2) }}
                                        </div>
                                    @endif
                                    <div class="final-price" style="color: #16315D; font-weight: bold;">
                                        ${{ number_format($item->price, 2) }}
                                    </div>
                                </div>

                                {{-- ===== FIXED QUANTITY COLUMN ===== --}}
                                <div class="quantity-col">
                                    <div class="quantity-control">
                                        <button type="button" class="qty-btn qty-decrease" data-id="{{ $item->id }}">−</button>
                                        <input type="text"
                                               class="qty-input"
                                               data-id="{{ $item->id }}"
                                               value="{{ $qty }}"
                                               readonly>
                                        <button type="button" class="qty-btn qty-increase" data-id="{{ $item->id }}">+</button>
                                    </div>
                                </div>

                                <div class="total-col">
                                    @if($hasAnyDiscount)
                                        <div class="original-total" style="text-decoration: line-through; color: #999; font-size: 0.85em;">
                                            ${{ number_format($originalTotal, 2) }}
                                        </div>
                                    @endif

                                    <div class="final-total" style="color: #16315D; font-weight: bold;">
                                        ${{ number_format($finalTotal, 2) }}
                                    </div>

                                    @if($itemSavings > 0)
                                        <div class="savings" style="color: #27ae60; font-size: 0.75rem; margin-top: 4px;">
                                            @if($hasCategoryDiscount)
                                                Save ${{ number_format($itemSavings, 2) }} (Category Discount)
                                            @elseif($hasSaleDiscount)
                                                Save ${{ number_format($itemSavings, 2) }} (Sale)
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <div class="remove-col">
                                    <button type="button" class="remove-btn ajax-remove" data-id="{{ $item->id }}">×</button>
                                </div>

                            </div>
                        @endforeach

                    </div>

                    <div class="cart-footer">
                        <form action="{{ route('cart.coupon') }}" method="POST" class="coupon-wrapper">
                            @csrf
                            <input type="text" name="coupon" class="coupon-input" placeholder="Enter coupon code">
                            <button type="submit" class="coupon-btn">→</button>
                        </form>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            <button type="submit" class="update-btn">Clear Cart</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4 col-12">
                    <div class="cart-summary">

                        <div class="summary-title">Cart Total</div>

                        @if($categoryDiscountTotal > 0)
                            <div class="discount-summary category-discount-box" style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 8px; padding: 12px; margin-bottom: 15px;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span style="color: #856404; font-weight: 600;">
                                        <i class="fas fa-tag"></i> Category Discount
                                    </span>
                                    <span class="category-discount-amount" style="color: #27ae60; font-weight: bold; font-size: 1.1rem;">
                                        -${{ number_format($categoryDiscountTotal, 2) }}
                                    </span>
                                </div>
                                <small style="color: #856404;">Discount applied from category</small>
                            </div>
                        @endif

                        @if($saleDiscountTotal > 0)
                            <div class="discount-summary sale-discount-box" style="background: #ffe6e6; border: 1px solid #ffcccc; border-radius: 8px; padding: 12px; margin-bottom: 15px;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span style="color: #cc0000; font-weight: 600;">
                                        <i class="fas fa-fire"></i> Sale Savings
                                    </span>
                                    <span class="sale-discount-amount" style="color: #e74c3c; font-weight: bold; font-size: 1.1rem;">
                                        -${{ number_format($saleDiscountTotal, 2) }}
                                    </span>
                                </div>
                                <small style="color: #cc0000;">Product on sale</small>
                            </div>
                        @endif

                        @if($totalSavings > 0)
                            <div class="discount-summary total-savings-box" style="background: #d4edda; border: 1px solid #c3e6cb; border-radius: 8px; padding: 12px; margin-bottom: 15px;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span style="color: #155724; font-weight: 600;">
                                        <i class="fas fa-piggy-bank"></i> Total You Saved
                                    </span>
                                    <span class="total-savings-amount" style="color: #155724; font-weight: bold; font-size: 1.1rem;">
                                        ${{ number_format($totalSavings, 2) }}
                                    </span>
                                </div>
                            </div>
                        @endif

                        <div class="summary-row">
                            <span class="summary-label">Subtotal:</span>
                            <span class="summary-value subtotal-amount">${{ number_format($subtotal, 2) }}</span>
                        </div>

                        @if($totalSavings > 0)
                            <div class="summary-row total-discount-row" style="color: #27ae60;">
                                <span class="summary-label">Total Discount:</span>
                                <span class="summary-value total-discount-amount">-${{ number_format($totalSavings, 2) }}</span>
                            </div>
                        @endif

                        <div class="summary-row">
                            <span class="summary-label">Shipping:</span>
                            <span class="summary-value shipping-free">Free Shipping</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Tax:</span>
                            <span class="summary-value tax-amount">$0.00</span>
                        </div>

                        @if($totalSavings > 0)
                            <div class="summary-row original-total-row" style="text-decoration: line-through; color: #999;">
                                <span class="summary-label">Original Total:</span>
                                <span class="summary-value original-total-amount">${{ number_format($subtotal + $totalSavings, 2) }}</span>
                            </div>
                        @endif

                        <div class="summary-total">
                            <span>Total:</span>
                            <span class="grand-total-amount">${{ number_format($total, 2) }}</span>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="checkout-btn d-block text-center text-decoration-none">Proceed to Checkout</a>

                        <a href="{{ route('products.index') }}" class="continue-shopping-btn d-block text-center text-decoration-none">
                            <span class="cart-icon"></span>
                            Continue Shopping
                        </a>
                    </div>
                </div>

            @else
                <div class="col-12 text-center py-5">
                    <h3 class="mb-3">Your cart is empty</h3>
                    <p class="mb-4">Looks like you haven't added any products yet.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Continue Shopping</a>
                </div>
            @endif

        </div>
    </div>

    {{-- ===== QUANTITY COLUMN FIX CSS ===== --}}
    <style>
        /* Quantity column alignment fix */
        .quantity-col {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .quantity-control {
            display: inline-flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow: hidden;
            background: #fff;
        }

        .qty-btn {
            width: 32px;
            height: 32px;
            border: none;
            background: #f8f9fa;
            color: #16315D;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
            line-height: 1;
            padding: 0;
        }

        .qty-btn:hover {
            background: #e9ecef;
        }

        .qty-btn:active {
            background: #dee2e6;
        }

        .qty-input {
            width: 40px;
            height: 32px;
            border: none;
            border-left: 1px solid #ddd;
            border-right: 1px solid #ddd;
            text-align: center;
            font-size: 14px;
            font-weight: 600;
            color: #16315D;
            background: #fff;
            outline: none;
            padding: 0;
        }

        /* Cart item row alignment */
        .cart-item {
            display: flex;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-header {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 2px solid #16315D;
            font-weight: 600;
            color: #16315D;
            font-size: 14px;
        }

        .cart-header span,
        .cart-item > div {
            flex: 1;
            text-align: center;
        }

        .cart-header span:first-child,
        .cart-item .product-infos {
            flex: 2;
            text-align: left;
        }

        /* Product info alignment */
        .product-infos {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product-images img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .product-details {
            text-align: left;
        }

        .product-name {
            font-weight: 600;
            color: #16315D;
            font-size: 14px;
        }

        .product-size,
        .product-brand {
            font-size: 12px;
            color: #888;
        }

        /* Price, Total, Remove column alignment */
        .price-col,
        .total-col,
        .remove-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .remove-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: none;
            background: #ffebee;
            color: #e74c3c;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            padding: 0;
        }

        .remove-btn:hover {
            background: #e74c3c;
            color: #fff;
        }

        /* Mobile responsive */
        @media (max-width: 768px) {
            .cart-header {
                display: none;
            }

            .cart-item {
                flex-wrap: wrap;
                gap: 12px;
                padding: 16px;
                background: #f8f9fa;
                border-radius: 12px;
                margin-bottom: 12px;
                border: none;
            }

            .cart-item > div {
                flex: none !important;
            }

            .product-infos {
                width: 100%;
            }

            .price-col,
            .quantity-col,
            .total-col {
                width: 30%;
            }

            .remove-col {
                width: 10%;
            }
        }
    </style>

    {{-- ===== WORKING AJAX ===== --}}
    <script>
    document.addEventListener('DOMContentLoaded', () => {

        const csrf = document.querySelector('meta[name="csrf-token"]').content;

        const num = v => isFinite(Number(v)) ? Number(v) : 0;

        function updateRow(id, data) {
            const row = document.querySelector(`.cart-item[data-item-id="${id}"]`);
            if (!row) return;

            const qty = num(data.quantity);
            const price = num(row.dataset.price);
            const original = num(row.dataset.originalPrice);

            const finalTotal = price * qty;
            const originalTotal = original * qty;
            const savings = Math.max(0, originalTotal - finalTotal);

            row.querySelector('.qty-input').value = qty;
            row.querySelector('.final-total').textContent = '$' + finalTotal.toFixed(2);

            const originalEl = row.querySelector('.original-total');
            if (originalEl) {
                originalEl.textContent = '$' + originalTotal.toFixed(2);
            }

            const savingsEl = row.querySelector('.savings');
            if (savingsEl) {
                if (savings > 0) {
                    savingsEl.textContent = 'Save $' + savings.toFixed(2);
                    savingsEl.style.display = 'block';
                } else {
                    savingsEl.style.display = 'none';
                }
            }
        }

        document.querySelectorAll('.qty-increase, .qty-decrease').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const input = document.querySelector(`.qty-input[data-id="${id}"]`);

                let qty = num(input.value);
                qty = btn.classList.contains('qty-increase') ? qty + 1 : qty - 1;
                if (qty < 1) qty = 1;
                if (qty > 10) qty = 10;

                input.value = qty;

                fetch("{{ route('cart.update.ajax') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrf,
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({ item_id: id, quantity: qty })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        updateRow(id, res.item);
                    } else {
                        location.reload();
                    }
                })
                .catch(() => location.reload());
            });
        });

    });
    </script>

</x-userlayout>