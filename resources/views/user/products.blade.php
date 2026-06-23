<x-userlayout title="Shop">
    <!-- hero banner start -->
    <div class="container">
        <div class="caps-banner mt-13">
            <h1 class="caps-text">PRODUCTS</h1>
        </div>
    </div>
    <!-- hero banner end -->

    <div class="container container-main">
        <!-- Initial Text -->
        <div class="intro-text para">
            <p>With over a decade of experience and thousands of satisfied customers, we are more than just an
                online shop. Mr Haf of Sweden has become a trusted and reliable partner for anyone passionate about
                headwear. Shopping with us means peace of mind — every item is licensed, genuine, and of the highest quality.
            </p>
        </div>

        <!-- Read More Button -->
        <div class="read-more-btn" id="topButton">
            <button onclick="toggleContent()">
                <span>READ MORE</span>
                <span class="toggle-icon"></span>
            </button>
        </div>

        <!-- Expanded Content -->
        <div class="expanded-content" id="expandedContent">
            <div class="full-text"></div>

            <div class="faq-section">
                <h5 class="faq-title">Frequently Asked Questions</h5>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>Where can I watch?</span>
                        <span class="faq-toggle-icon">+</span>
                    </div>
                    <div class="faq-answer para">
                        Nibh quisque suscipit fermentum netus nulla cras porttitor euismod nulla.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>Mauris id nibh eu fermentum mattis purus?</span>
                        <span class="faq-toggle-icon">+</span>
                    </div>
                    <div class="faq-answer para">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>Eros imperdiet rhoncus?</span>
                        <span class="faq-toggle-icon">+</span>
                    </div>
                    <div class="faq-answer para">
                        Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.
                    </div>
                </div>
            </div>

            <div class="read-more-btn" style="margin-top: 40px;">
                <button onclick="toggleContent()">
                    <span>READ LESS</span>
                    <span class="toggle-icon rotated"></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Brands Carousel -->
<section class="brands-carousel products-brands">
    <div class="container">
        <h2 class="blue">Discover Premium Brands</h2>
        <div id="brands" class="brand-carousel section-padding owl-carousel">
            @forelse($brands as $brand)
                <div class="single-logo">
                    <a href="{{ route('products.index', ['brand' => $brand->slug]) }}">
                        <img src="{{ $brand->logo ? asset($brand->logo) : asset('frontend/assets/images/no-image.png') }}" 
                             alt="{{ $brand->title }}">
                    </a>
                </div>
            @empty
                <div class="single-logo"><img src="{{ asset('frontend/assets/images/brands/AD.png') }}" alt=""></div>
                <div class="single-logo"><img src="{{ asset('frontend/assets/images/brands/BR.png') }}" alt=""></div>
                <div class="single-logo"><img src="{{ asset('frontend/assets/images/brands/GB.png') }}" alt=""></div>
                <div class="single-logo"><img src="{{ asset('frontend/assets/images/brands/MN.png') }}" alt=""></div>
                <div class="single-logo"><img src="{{ asset('frontend/assets/images/brands/NE.png') }}" alt=""></div>
                <div class="single-logo"><img src="{{ asset('frontend/assets/images/brands/TNF.png') }}" alt=""></div>
                <div class="single-logo"><img src="{{ asset('frontend/assets/images/brands/UA.png') }}" alt=""></div>
            @endforelse
        </div>
    </div>
</section>

    <!-- Products Section -->
    <div class="container mb-5">
        <!-- Breadcrumb -->
        <div class="row page-header">
            <div class="col-lg-3 col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Shop</li>
                    </ol>
                </nav>
            </div>
            <div class="col-lg-9 col-12">
                <div class="row align-items-center">
                    <div class="col-md-9 col-6">
                        <h1 class="page-title">PRODUCTS</h1>
                    </div>
                    <div class="col-md-3 col-6">
                        <form method="GET" action="{{ route('products.index') }}" id="sortForm">
                            @foreach(request()->except('sort', 'page') as $key => $value)
                                @if(is_array($value))
                                    @foreach($value as $v)
                                        <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                    @endforeach
                                @else
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endif
                            @endforeach
                            <select class="form-select d-inline-block" name="sort" onchange="document.getElementById('sortForm').submit()">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Sort by</option>
                                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Search -->
        <div class="mobile-search">
            <div class="search-input-group">
                <input type="text" class="search-input" placeholder="Search Now">
                <button class="search-btn">Search</button>
                <button class="filter-btn" id="openFilterBtn">
                    <img src="{{ asset('frontend/assets/images/icons/filter.svg') }}">
                </button>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <form method="GET" action="{{ route('products.index') }}" id="filterForm">
                    <div class="sidebar">
                        <!-- Categories -->
                        <div class="filter-section">
                            <h5 class="filter-title">Filters</h5>
                            @foreach($categories as $category)
                                <div class="filter-item">
                                    <label class="form-check-label" for="cat_{{ $category->id }}">
                                        {{ $category->name }}
                                    </label>
                                    <input class="form-check-input" type="checkbox" name="category[]" value="{{ $category->slug }}" id="cat_{{ $category->id }}"
                                        {{ in_array($category->slug, (array) request('category', [])) ? 'checked' : '' }}>
                                </div>
                            @endforeach
                        </div>

                      <!-- Price -->
<div class="filter-section">
    <h5 class="filter-title">Price</h5>
    <div class="price-range">
        <input type="range" 
               class="form-range" 
               name="max_price" 
               min="0" 
               max="700000" 
               value="{{ request('max_price', 700000) }}" 
               oninput="this.nextElementSibling.querySelector('span:last-child').textContent = '$' + parseInt(this.value).toLocaleString()">
        <div class="price-labels">
            <span>$0</span>
            <span>${{ number_format(request('max_price', 700000)) }}</span>
        </div>
    </div>
</div>

                        <!-- Brands -->
<div class="filter-section">
    <h5 class="filter-title">Brands</h5>
    @forelse($brands as $brand)
        <div class="filter-item">
            <label class="form-check-label" for="brand_{{ $brand->id }}">
                {{ $brand->title ?? 'Unnamed Brand' }}
            </label>
            <input class="form-check-input" type="checkbox" name="brand[]" value="{{ $brand->slug }}" id="brand_{{ $brand->id }}"
                {{ in_array($brand->slug, (array) request('brand', [])) ? 'checked' : '' }}>
        </div>
    @empty
        <p class="text-muted">No brands available</p>
    @endforelse
</div>

                        <!-- Department -->
                        {{-- <div class="filter-section">
                            <h5 class="filter-title">Department</h5>
                            <div class="filter-item">
                                <label class="form-check-label" for="dept_men">Man</label>
                                <input class="form-check-input" type="checkbox" name="department[]" value="men" id="dept_men"
                                    {{ in_array('men', (array) request('department', [])) ? 'checked' : '' }}>
                            </div>
                            <div class="filter-item">
                                <label class="form-check-label" for="dept_kids">Kids</label>
                                <input class="form-check-input" type="checkbox" name="department[]" value="kids" id="dept_kids"
                                    {{ in_array('kids', (array) request('department', [])) ? 'checked' : '' }}>
                            </div>
                            <div class="filter-item">
                                <label class="form-check-label" for="dept_women">Women</label>
                                <input class="form-check-input" type="checkbox" name="department[]" value="women" id="dept_women"
                                    {{ in_array('women', (array) request('department', [])) ? 'checked' : '' }}>
                            </div>
                        </div> --}}

                        <button type="submit" class="btn btn-primary w-100 mt-3 filter-button">Apply Filter</button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-2">Clear All</a>
                    </div>
                </form>
            </div>

            <!-- Products Grid -->
  <div class="col-lg-9">
    <div class="row">
        @forelse($products as $product)
            <div class="col-md-6 col-6 col-lg-4 mb-3 d-flex">
                <div class="products-card">
                    <div class="products-image">
                        @if($product->created_at->diffInDays(now()) <= 7)
                            <span class="new-badge small-text">New</span>
                        @endif
                        <button class="wishlist-btn" onclick="addToWishlist({{ $product->id }})">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none">
                                <path d="M8 5C5.7912 5 4 6.73964 4 8.88594C4 10.6185 4.7 14.7305 11.5904 18.8873C11.7138 18.961 11.8555 19 12 19C12.1445 19 12.2862 18.961 12.4096 18.8873C19.3 14.7305 20 10.6185 20 8.88594C20 6.73964 18.2088 5 16 5C13.7912 5 12 7.35511 12 7.35511C12 7.35511 10.2088 5 8 5Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <a href="{{ route('products.show', $product->slug) }}">
                            <img src="{{ $product->image_url }}" alt="{{ $product->title }}">
                        </a>
                    </div>
                    
                    <div class="product-info">
                        <p class="brand-name">{{ $product->brand->title ?? 'Brand Name' }}</p>
                        <h3 class="product-title">{{ $product->title }}</h3>

                        <p class="product-price">
                            @if($product->hasDiscount())
                                <span class="old-price">${{ number_format($product->original_price, 2) }}</span>
                                <span class="discount-badge" style="background: {{ $product->has_sale_discount ? '#0B2647' : '#0B2647' }};">
                                    {{ $product->discount_label }}
                                </span>
                                <br>
                                <span style="color: {{ $product->has_sale_discount ? '#0b2647' : '#0B2647' }};">
                                    ${{ number_format($product->final_price, 2) }}
                                </span>
                            @else
                                ${{ number_format($product->price, 2) }}
                            @endif
                        </p>

                        <a href="{{ route('products.show', $product->slug) }}" class="btn buy-btn">
                            Buy Now
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p>No products found.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
</div>
        </div>
    </div>

    <!-- Mobile Filter Modal -->
    <div class="filter-modal" id="filterModal">
        <div class="filter-modal-content">
            <div class="filter-modal-header">
                <h5>Filters</h5>
                <button class="close-modal" id="closeModalBtn">&times;</button>
            </div>
            <div class="filter-modal-body">
                <!-- Copy of desktop filters for mobile -->
            </div>
            <div class="filter-modal-footer">
                <button class="apply-filter-btn" onclick="document.getElementById('filterForm').submit()">Apply Filters</button>
            </div>
        </div>
    </div>

    <style>
        /* Badge below product title */
        .product-type-badge {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            padding: 3px 10px;
            border-radius: 4px;
            margin-bottom: 6px;
        }
        /* Sale — red */
        .product-type-badge--sale {
            background: #e74c3c;
            color: #fff;
        }
        /* Category discount — navy */
        .product-type-badge--discount {
            background: #0B2647;
            color: #fff;
        }
        /* No discount — invisible, keeps height consistent */
        .product-type-badge--empty {
            background: transparent;
            color: transparent;
            pointer-events: none;
        }
    </style>

</x-userlayout>