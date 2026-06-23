<x-userlayout title="{{ $product->title }}">
    <div class="mt-13">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Shop</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category?->slug]) }}">{{ $product->category?->name ?? 'Products' }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->title }}</li>
                </ol>
            </nav>

            <!-- Product Section -->
            <div class="row">
                <!-- Product Gallery -->
                <div class="col-lg-6">
                    <div class="outer">
                        <div id="big" class="owl-carousel owl-theme">
                            @foreach($product->gallery as $image)
                                <div class="item">
                                    <img src="{{ $image }}" alt="{{ $product->title }}">
                                </div>
                            @endforeach
                        </div>

                        <div id="thumbs" class="owl-carousel owl-theme">
                            @foreach($product->gallery as $image)
                                <div class="item">
                                    <img src="{{ $image }}" alt="{{ $product->title }}">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-6">
                    <div class="product-info">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h2 class="product-title mb-0">{{ $product->title }}</h2>
                            <button class="favorite-btn" id="favoriteBtn" onclick="addToWishlist({{ $product->id }})">
                                <img src="{{ asset('frontend/assets/images/icons/heart.svg') }}">
                            </button>
                        </div>

<!-- Price Section -->
<div class="price-section">
    @if($product->hasDiscount())
        {{-- Show original price crossed out --}}
        <span class="original-price">${{ number_format($product->original_price, 2) }}</span>
        
        {{-- Show final (discounted) price --}}
        <span class="current-price" style="color: #16315D;">
            ${{ number_format($product->final_price, 2) }}
        </span>
        
        {{-- Show discount badge --}}
        <span class="discount-badge" style="background: #16315D; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; margin-left: 10px;">
            {{ $product->discount_label }} OFF
        </span>
        
        {{-- FIXED: use property (attribute) not method --}}
        @if($product->has_category_discount)
            <small style="display: block; color: #27ae60; margin-top: 5px;">
                <i class="fas fa-tag"></i> Category discount applied
            </small>
        @endif
    @else
        {{-- No discount - show regular price --}}
        <span class="current-price">${{ number_format($product->price, 2) }}</span>
    @endif
</div>

                        <!-- Stock Status -->
                        <p class="stock-status mb-3">
                            {{ $product->stock > 0 ? 'In stock, at your place within 1-2 business days' : 'Out of stock' }}
                        </p>

                        <!-- Color Section -->
                        @if($product->colors && count($product->colors) > 0)
                            <div class="color-section">
                                <h2>Color: <span id="colorDisplay" style="color: #999;">{{ $product->colors[0] ?? 'Select' }}</span></h2>
                                <div class="cap-grid">
                                    <div class="row">
                                        @foreach($product->colors as $index => $color)
                                            <div class="col-md-2 col-3 mb-3">
                                                <div class="cap-item {{ $index === 0 ? 'active' : '' }}" data-color="{{ $color }}">
                                                    <img src="{{ $product->image_url }}" alt="{{ $color }}">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Size Section -->
                        @if($product->sizes && count($product->sizes) > 0)
                            <div style="margin-bottom: 20px;">
                                <div class="size-section" data-bs-toggle="collapse" href="#sizeDropdown" role="button">
                                    <h3>Choose size</h3>
                                    <div class="chevron" id="chevron">
                                        <img src="{{ asset('frontend/assets/images/icons/arrow-up-down.png') }}" alt="arrows">
                                    </div>
                                </div>
                                <div class="size-dropdown" id="sizeDropdown">
                                    @foreach($product->sizes as $size)
                                        <div class="size-option">
                                            <input type="radio" name="size" class="radio-input" value="{{ $size }}">
                                            <div class="size-info">
                                                <div class="size-label">{{ $size }}</div>
                                            </div>
                                            <span class="stock-badge in-stock">● In stock</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Quantity and Add to Cart -->
<form action="{{ route('cart.add') }}" method="POST" id="addToCartForm">
    @csrf
    <input type="hidden" name="product_id" value="{{ $product->id }}">
    
    @if($product->sizes && count($product->sizes) > 0)
        <input type="hidden" name="size" id="selectedSize" value="">
    @endif

    <div class="d-flex gap-3 mb-3">
        <div class="quantity-selector">
            <button type="button" class="qty-btn-left" id="decreaseQty">−</button>
            <input type="number" class="qty-input" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock ?? 10 }}">
            <button type="button" class="qty-btn-right" id="increaseQty">+</button>
        </div>
        <button type="submit" class="add-to-cart-btn flex-grow-1">Add to Cart</button>
    </div>
</form>

                        <!-- Nice Price Info -->
                        @if($product->is_sale && $product->sale_price)
                            <div class="info-box nice-price-info">
                                <h6>Nice Price</h6>
                                <p>The "Nice Price" label means that the product has a competitive price — often the lowest on the market. All so that you can feel confident that you are getting a fair and good price.</p>
                            </div>
                        @endif

                        <!-- Benefits -->
                        <div class="info-box benefits-box">
                            <div class="benefit-item">
                                <i class="fas fa-check-circle"></i>
                                <span>In stock, available for immediate shipping</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Free shipping on orders over £49</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Fast dispatch & trackable shipping</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-check-circle"></i>
                                <span>100 days return policy</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Details Section -->
            <div class="product-details-section">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab">Product Details</button>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane fade show active" id="details" role="tabpanel">
                        <div class="product-description">
                            {!! nl2br(e($product->description ?? 'No description available.')) !!}
                        </div>
                    </div>
                </div>

                <!-- Accordion Sections -->
                <div class="accordion accordion-section" id="productAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sizeGuide">
                                Size Guide
                            </button>
                        </h2>
                        <div id="sizeGuide" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
                            <div class="accordion-body">
                                <p><strong>One Size Fits Most</strong></p>
                                <p>This cap features an adjustable snapback closure that fits head circumferences from 54cm to 62cm (21" - 24.5").</p>
                                <ul>
                                    <li>Crown Height: 10cm (4")</li>
                                    <li>Brim Length: 7cm (2.75")</li>
                                    <li>Adjustable: Yes (Snapback)</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#materialCare">
                                Material & Care
                            </button>
                        </h2>
                        <div id="materialCare" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
                            <div class="accordion-body">
                                <p><strong>Materials:</strong></p>
                                <ul>
                                    <li>Front Panel: 100% Cotton</li>
                                    <li>Back Panel: 100% Polyester Mesh</li>
                                    <li>Brim: Cotton Twill with Distressed Finish</li>
                                </ul>
                                <p><strong>Care Instructions:</strong></p>
                                <ul>
                                    <li>Hand wash only with cold water</li>
                                    <li>Use mild detergent</li>
                                    <li>Do not bleach or iron</li>
                                    <li>Air dry only, do not tumble dry</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#productInfo">
                                Product Information
                            </button>
                        </h2>
                        <div id="productInfo" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li><strong>Product Code:</strong> {{ $product->slug }}</li>
                                    {{-- FIXED: brand uses 'title' column not 'name' --}}
                                    <li><strong>Brand:</strong> {{ $product->brand?->title ?? 'N/A' }}</li>
                                    <li><strong>Category:</strong> {{ $product->category?->name ?? 'N/A' }}</li>
                                    <li><strong>Gender:</strong> {{ ucfirst($product->department ?? 'Unisex') }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <section class="Kundfavouriter mb-5">
            <div class="container">
                <div class="col-md-12 mt-5 mb-5">
                    <h2 class="section-title blue">Related Products</h2>
                </div>
                <div class="owl-slider">
                    <div id="Related-products" class="owl-carousel">
                        @foreach($relatedProducts as $related)
                            <div class="item">
                                <div class="product-card">
                                    <div class="product-image">
                                        @if($related->created_at->diffInDays(now()) <= 7)
                                            <span class="new-badge small-text">New</span>
                                        @endif
                                        <button class="wishlist-btn" onclick="addToWishlist({{ $related->id }})">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M8 5C5.7912 5 4 6.73964 4 8.88594C4 10.6185 4.7 14.7305 11.5904 18.8873C11.7138 18.961 11.8555 19 12 19C12.1445 19 12.2862 18.961 12.4096 18.8873C19.3 14.7305 20 10.6185 20 8.88594C20 6.73964 18.2088 5 16 5C13.7912 5 12 7.35511 12 7.35511C12 7.35511 10.2088 5 8 5Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>
                                        <img src="{{ $related->image_url }}" alt="{{ $related->title }}">
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-title p-bold">{{ $related->title }}</h3>
                                        <p class="product-price">
                                            @if($related->is_sale && $related->sale_price)
                                                <span style="text-decoration: line-through; color: #999;">${{ number_format($related->price, 2) }}</span>
                                                ${{ number_format($related->sale_price, 2) }}
                                            @else
                                                ${{ number_format($related->price, 2) }}
                                            @endif
                                        </p>
                                        <a href="{{ route('products.show', $related->slug) }}" class="btn buy-btn">
                                            Buy Now
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M5 12h14M12 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <script>
    // Quantity buttons
    document.getElementById('decreaseQty')?.addEventListener('click', function() {
        let qty = document.getElementById('quantity');
        if (parseInt(qty.value) > 1) qty.value = parseInt(qty.value) - 1;
    });

    document.getElementById('increaseQty')?.addEventListener('click', function() {
        let qty = document.getElementById('quantity');
        let max = parseInt(qty.max) || 10;
        if (parseInt(qty.value) < max) qty.value = parseInt(qty.value) + 1;
    });

    // Size selection
    document.querySelectorAll('.size-option input[name="size"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.getElementById('selectedSize').value = this.value;
        });
    });

    // Select first size by default
    let firstSize = document.querySelector('.size-option input[name="size"]');
    if (firstSize) {
        firstSize.checked = true;
        document.getElementById('selectedSize').value = firstSize.value;
    }
    </script>
</x-userlayout>