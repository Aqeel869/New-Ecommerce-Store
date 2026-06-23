@props(['brands' => null])

<section class="brown brands-carousel">
    <div class="container-fluid mb-5 mt-5">
        <h2>Discover Premium Brands</h2>
        <div id="brands" class="container brand-carousel section-padding owl-carousel">
            @if($brands && $brands->count() > 0)
                @foreach($brands as $brand)
                    <div class="single-logo">
                        <a href="{{ route('products.index', ['brand' => $brand->slug]) }}">
                            {{-- Use logo_url from controller instead of raw storage path --}}
                            <img src="{{ $brand->logo_url }}" alt="{{ $brand->name }}">
                        </a>
                    </div>
                @endforeach
            @else
                <!-- Fallback static brands if no data in database -->
                <div class="single-logo">
                    <img src="{{ asset('frontend/assets/images/brands/AD.png') }}" alt="Adidas">
                </div>
                <div class="single-logo">
                    <img src="{{ asset('frontend/assets/images/brands/BR.png') }}" alt="Brand">
                </div>
                <div class="single-logo">
                    <img src="{{ asset('frontend/assets/images/brands/GB.png') }}" alt="Brand">
                </div>
                <div class="single-logo">
                    <img src="{{ asset('frontend/assets/images/brands/MN.png') }}" alt="Mitchell & Ness">
                </div>
                <div class="single-logo">
                    <img src="{{ asset('frontend/assets/images/brands/NE.png') }}" alt="New Era">
                </div>
                <div class="single-logo">
                    <img src="{{ asset('frontend/assets/images/brands/TNF.png') }}" alt="The North Face">
                </div>
                <div class="single-logo">
                    <img src="{{ asset('frontend/assets/images/brands/UA.png') }}" alt="Under Armour">
                </div>
            @endif
        </div>
    </div>
</section>