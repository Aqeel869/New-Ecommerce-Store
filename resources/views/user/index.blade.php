<x-userlayout title="Home">
<!-- Popular category Carousel start -->
<section class="mt-13 mb-3">
    <div class="container">
        <div class="row align-items-center">

            <!-- Left text -->
            <div class="col-md-12 col-sm-12 col-lg-3 category-text">
                <h3 class="blue">Popular Categories</h3>
                <p>
                    Discover our most-loved hat styles, blending comfort, fashion, and versatility for every occasion.
                </p>
            </div>

            <!-- Right carousel -->
            <div class="col-lg-9 col-md-12 col-sm-12">
                <div class="category-carousel">

                    @forelse($categories as $category)
                        <div class="category-item">

                            <h6 class="blue text-truncate">{{ $category->name }}</h6>

                            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="category-img-wrapper">
                                <img 
                                    src="{{ $category->image_url }}"
                                    alt="{{ $category->name }}"
                                >
                            </a>

                        </div>
                    @empty

                        {{-- <div class="category-item">
                            <h6 class="blue text-truncate">Caps</h6>
                            <a href="#" class="category-img-wrapper">
                                <img src="{{ asset('frontend/assets/images/caps/caps.png') }}" alt="Caps">
                            </a>
                        </div>

                        <div class="category-item">
                            <h6 class="blue text-truncate">Beanies</h6>
                            <a href="#" class="category-img-wrapper">
                                <img src="{{ asset('frontend/assets/images/caps/beanies.png') }}" alt="Beanies">
                            </a>
                        </div>

                        <div class="category-item">
                            <h6 class="blue text-truncate">Hats</h6>
                            <a href="#" class="category-img-wrapper">
                                <img src="{{ asset('frontend/assets/images/caps/hats.png') }}" alt="Hats">
                            </a>
                        </div> --}}

                    @endforelse

                </div>
            </div>

        </div>
    </div>
</section>
<!-- Popular category Carousel end -->

    <!-- hero carousel start -->
  <div id="owl-1-carousal" class="owl-carousel owl-theme">
    @forelse($heroSlides as $slide)
        <div class="item">
            <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}">
            <div class="cover">
                <div class="container">
                    <div class="header-content">
                        <p class="p-bold brown-text">{{ $slide['subtitle'] }}</p>
                        <h1 class="p-text blue">{{ $slide['title'] }}</h1>
                        <a href="{{ $slide['button_link'] }}" class="btn banner-button">{{ $slide['button_text'] }}</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="item">
            <img src="{{ asset('frontend/assets/images/banner/banner1.jpg') }}" alt="Banner">
            <div class="cover">
                <div class="container">
                    <div class="header-content">
                        <p class="p-bold brown-text">Welcome</p>
                        <h1 class="p-text blue">Discover Our Collection</h1>
                        <a href="{{ route('products.index') }}" class="btn banner-button">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
    @endforelse
</div>
    <!-- hero carousel end -->

  <!-- New arrival carousel start -->
<section class="owl-2-carousal mb-5">
    <div class="container">
        <div class="col-md-12 mt-5 mb-3">
            <h2 class="section-title blue">NEW ARRIVALS</h2>
        </div>
        <div class="owl-slider">
            <div id="owl-2-carousal" class="owl-carousel">
                @forelse($newArrivals as $product)
                    <div class="item">
                        <div class="product-card">
                            <div class="product-image">
                                @if($product->created_at->diffInDays(now()) <= 7)
                                    <span class="new-badge small-text">New</span>
                                @endif
                                <button class="wishlist-btn" onclick="addToWishlist({{ $product->id }})">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M8 5C5.7912 5 4 6.73964 4 8.88594C4 10.6185 4.7 14.7305 11.5904 18.8873C11.7138 18.961 11.8555 19 12 19C12.1445 19 12.2862 18.961 12.4096 18.8873C19.3 14.7305 20 10.6185 20 8.88594C20 6.73964 18.2088 5 16 5C13.7912 5 12 7.35511 12 7.35511C12 7.35511 10.2088 5 8 5Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                                
                                <a href="{{ route('products.show', $product->slug) }}">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->title }}">
                                </a>
                            </div>
                            <div class="product-info">
                                <p class="brand-name">{{ $product->brand->name ?? 'Brand Name' }}</p>
                                <h3 class="product-title p-bold">{{ $product->title }}</h3>
                                <p class="product-price">
    @if($product->hasDiscount())
        <span class="old-price">${{ number_format($product->original_price, 2) }}</span>
        <span class="discount-badge">-{{ $product->discount_percentage }}%</span>
        ${{ number_format($product->final_price, 2) }}
    @elseif($product->is_sale && $product->sale_price)
        <span class="old-price">${{ number_format($product->price, 2) }}</span>
        ${{ number_format($product->sale_price, 2) }}
    @else
        ${{ number_format($product->price, 2) }}
    @endif
</p>
                                <a href="{{ route('products.show', $product->slug) }}" class="btn buy-btn">
                                    Buy Now
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M5 12h14M12 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p>No new arrivals available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('products.index') }}" class="btn view-all-btn button-text">View All</a>
        </div>
    </div>
</section>
<!-- New arrivals carousel end -->
    <!-- Brands carousel start -->
    <x-userbrands :brands="$brands"/>
    <!-- Brands carousel end -->

  <!-- Kundfavouriter carousel start -->
<section class="Kundfavouriter mb-5">
    <div class="container">
        <div class="col-md-12 mt-5 mb-3">
            <h2 class="section-title blue">Customer Favorites</h2>
        </div>
        <div class="owl-slider">
            <div id="Kundfavouriter" class="owl-carousel">
                @forelse($customerFavorites as $product)
                    <div class="item">
                        <div class="product-card">
                            <div class="product-image">
                                <span class="new-badge small-text">Popular</span>
                                <button class="wishlist-btn" onclick="addToWishlist({{ $product->id }})">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M8 5C5.7912 5 4 6.73964 4 8.88594C4 10.6185 4.7 14.7305 11.5904 18.8873C11.7138 18.961 11.8555 19 12 19C12.1445 19 12.2862 18.961 12.4096 18.8873C19.3 14.7305 20 10.6185 20 8.88594C20 6.73964 18.2088 5 16 5C13.7912 5 12 7.35511 12 7.35511C12 7.35511 10.2088 5 8 5Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                              
                                <a href="{{ route('products.show', $product->slug) }}">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->title }}">
                                </a>
                            </div>
                            <div class="product-info">
                                <p class="brand-name">{{ $product->brand->name ?? 'Brand Name' }}</p>
                                <h3 class="product-title p-bold">{{ $product->title }}</h3>
                                <p class="product-price">
                                    @if($product->is_sale && $product->sale_price)
                                        <span class="old-price">${{ number_format($product->price, 2) }}</span>
                                        ${{ number_format($product->sale_price, 2) }}
                                    @else
                                        ${{ number_format($product->price, 2) }}
                                    @endif
                                </p>
                                <a href="{{ route('products.show', $product->slug) }}" class="btn buy-btn">
                                    Buy Now
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M5 12h14M12 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p>No favorite products available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- View All Button -->
        <div class="text-center">
            <a href="{{ route('products.index') }}" class="btn view-all-btn button-text">View All</a>
        </div>
    </div>
</section>
<!-- Kundfavouriter carousel end -->

    <!--About us Sections start-->
    <section class="about-us mb-5">
        <div class="container">
            <h4 class="about">Welcome to Mr Hat of Sweden – Your destination for caps, hats, and beanies</h4>
            <p class="para">Since our journey began in 2011, we have grown into one of the leading online headwear stores in Scandinavia, and today we proudly serve customers worldwide. Based in Sweden, we ship all our products directly from our warehouse to your doorstep.</p>
            <h5>Mr Hat of Sweden – A global leader in headwear</h5>
            <p class="para">With over a decade of experience and thousands of satisfied customers, we are more than just an online shop. Mr Hat of Sweden has become a trusted and reliable partner for anyone passionate about headwear. Shopping with us means peace of mind – every item is licensed, genuine, and of the highest quality.</p>
            <p class="para">Our business is built on the idea of offering a unique experience with a wide range of caps and hats to suit every personality and occasion. From stylish everyday caps for men and women to colorful designs for kids, we have something for everyone. You'll also find premium headwear from top brands such as New Era, Mitchell & Ness, '47 Brand, Capslab, and more. In addition, we proudly offer exclusive collections only available at Mr Hat of Sweden – unique designs you won't find anywhere else.</p>
        </div>
    </section>
    <!--About us Sections start-->

    <!-- Features Section (Overlapping Footer) -->
    <section class="features-section">
        <div class="container mb-5">
            <div class="features-wrapper light-bg">
                <div class="row">
                    <!-- Free Shipping -->
                    <div class="col-lg-4 col-md-12 feature-item d-flex">
                        <div class="feature-content text-center w-100">
                            <div class="feature-icon mb-3">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                </svg>
                            </div>
                            <h3 class="feature-title mb-3">Free Shipping</h3>
                            <p class="feature-description mb-0">Free Shipping for orders over £130</p>
                        </div>
                        <div class="vertical-divider d-none d-lg-block"></div>
                    </div>

                    <!-- Money Guarantee -->
                    <div class="col-lg-4 col-md-12 feature-item d-flex">
                        <div class="feature-content text-center w-100">
                            <div class="feature-icon mb-3">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <line x1="12" y1="1" x2="12" y2="23"></line>
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                </svg>
                            </div>
                            <h3 class="feature-title mb-3">Money Guarantee</h3>
                            <p class="feature-description mb-0">Within 30 days for an exchange.</p>
                        </div>
                        <div class="vertical-divider d-none d-lg-block"></div>
                    </div>

                    <!-- Online Support -->
                    <div class="col-lg-4 col-md-12 feature-item d-flex">
                        <div class="feature-content text-center w-100">
                            <div class="feature-icon mb-3">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                                    <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                                </svg>
                            </div>
                            <h3 class="feature-title mb-3">Online Support</h3>
                            <p class="feature-description mb-0">24 hours a day, 7 days a week</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-userlayout>