<nav class="navbar fixed-top">
    <div class="container">
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('frontend/assets/logo/logo.png') }}" alt="Mr Hat of Sweden">
        </a>
        <div class="menu" id="menu">
            <ul class="menu-inner d-flex">
                <li class="menu-item">
                    <a href="{{ route('home') }}" class="menu-link {{ request()->routeIs('home') || request()->routeIs('home.alternate') ? 'active' : '' }}">Home</a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('about') }}" class="menu-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('faq') }}" class="menu-link {{ request()->routeIs('faq') ? 'active' : '' }}">FAQ</a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('contact') }}" class="menu-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                </li>
                <li class="menu-item mbl">
                    <a href="#" class="menu-link">Favourite</a>
                </li>
                <li class="menu-item mbl">
                    <a href="{{ route('cart.index') }}" class="menu-link">Cart</a>
                </li>
            </ul>
        </div>

        {{-- Desktop Search with Live Results --}}
        <form class="d-flex search position-relative" action="{{ route('products.index') }}" method="GET" id="searchForm">
            <input class="form-control search-bar" type="text" name="search" id="searchInput" placeholder="Search products..." value="{{ request('search') }}" autocomplete="off">
            <button class="btn search-button" type="submit" id="searchBtn">Search</button>
            
            {{-- Live Search Dropdown --}}
            <div id="searchResults" class="search-dropdown" style="display: none;">
                <div id="searchLoading" class="search-loading" style="display: none;">
                    <span class="spinner-border spinner-border-sm"></span> Searching...
                </div>
                <div id="searchList"></div>
            </div>
        </form>

        <div class="menu-block">
            <a href="#">
                <img src="{{ asset('frontend/assets/images/icons/like.svg') }}" alt="favourites">
            </a>
   
            <a href="{{ route('cart.index') }}" class="position-relative">
                <img src="{{ asset('frontend/assets/images/icons/cart.svg') }}" alt="cart">
                @php
                    $cartCount = \Darryldecode\Cart\Facades\CartFacade::getContent()->count();
                @endphp
                @if($cartCount > 0)
                    <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle" style="font-size: 0.65rem; padding: 0.25em 0.5em;">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>
            <button type="button" class="burger" id="burger">
                <span class="burger-line"></span>
                <span class="burger-line"></span>
            </button>
        </div>
        <div class="search-inner">
            <form class="d-flex" action="{{ route('products.index') }}" method="GET">
                <input class="form-control search-bar" type="text" name="search" placeholder="Search">
                <button class="btn search-button" type="submit">Search</button>
            </form>
        </div>
    </div>
</nav>

{{-- Search Styles --}}
<style>
.search-dropdown {
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    right: 0;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 0 0 10px 10px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    max-height: 450px;
    overflow-y: auto;
    z-index: 99999;
}
.search-dropdown-item {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    border-bottom: 1px solid #f0f0f0;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    color: #333;
}
.search-dropdown-item:hover {
    background: #f0f4ff;
}
.search-dropdown-item img {
    width: 55px;
    height: 55px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 14px;
    flex-shrink: 0;
    border: 1px solid #e0e0e0;
    background: #f8f8f8;
}
.search-dropdown-item .product-info {
    flex: 1;
    min-width: 0;
}
.search-dropdown-item .product-name {
    font-size: 14px;
    font-weight: 600;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: #222;
}
.search-dropdown-item .product-price {
    font-size: 13px;
    color: #666;
    margin: 4px 0 0;
}
.search-dropdown-item .product-price .sale {
    color: #e74c3c;
    font-weight: 700;
    margin-left: 8px;
}
.search-dropdown-item .product-category {
    font-size: 11px;
    color: #888;
    margin-top: 2px;
}
.search-loading, .search-empty, .search-error {
    padding: 24px;
    text-align: center;
    font-size: 14px;
}
.search-loading { color: #666; }
.search-empty { color: #999; }
.search-error { color: #e74c3c; }
.search-view-all {
    display: block;
    padding: 14px;
    text-align: center;
    color: #4f6ef7;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    border-top: 1px solid #eee;
    background: #fafbfc;
}
.search-view-all:hover {
    background: #eef1ff;
}
</style>

{{-- Search Script — Inline, runs immediately after DOM ready --}}
<script>
(function() {
    'use strict';

    console.log('[Search] Script starting...');

    function initSearch() {
        var searchInput = document.getElementById('searchInput');
        var searchResults = document.getElementById('searchResults');
        var searchList = document.getElementById('searchList');
        var searchLoading = document.getElementById('searchLoading');
        var searchForm = document.getElementById('searchForm');
        var searchBtn = document.getElementById('searchBtn');

        console.log('[Search] Elements found:', {
            input: !!searchInput,
            results: !!searchResults,
            list: !!searchList,
            loading: !!searchLoading,
            form: !!searchForm,
            btn: !!searchBtn
        });

        if (!searchInput || !searchResults) {
            console.error('[Search] CRITICAL: searchInput or searchResults not found!');
            return;
        }

        var searchTimeout = null;
        var dropdownVisible = false;
        var abortController = null;

        var BASE_URL = '{{ url("/") }}'.replace(/\/+$/, '');
        var PLACEHOLDER_IMG = '{{ asset("frontend/assets/images/no-image.png") }}';
        var AJAX_URL = '{{ route("products.search.ajax") }}';

        console.log('[Search] Config:', { baseUrl: BASE_URL, ajaxUrl: AJAX_URL });

        function buildImageUrl(path) {
            if (!path) return PLACEHOLDER_IMG;
            if (path.match(/^https?:\/\//)) return path;
            return BASE_URL + '/' + path.replace(/^\/+/, '');
        }

        function showDropdown() {
            searchResults.style.display = 'block';
            dropdownVisible = true;
            console.log('[Search] Dropdown SHOWN');
        }

        function hideDropdown() {
            searchResults.style.display = 'none';
            dropdownVisible = false;
            if (abortController) {
                abortController.abort();
                abortController = null;
            }
            console.log('[Search] Dropdown HIDDEN');
        }

        // ===== LIVE SEARCH ON INPUT =====
        searchInput.addEventListener('input', function(e) {
            var query = this.value.trim();
            console.log('[Search] Input changed:', query);

            clearTimeout(searchTimeout);

            if (query.length < 2) {
                console.log('[Search] Query too short, hiding dropdown');
                hideDropdown();
                return;
            }

            searchTimeout = setTimeout(function() {
                console.log('[Search] Timeout fired, searching for:', query);
                performSearch(query);
            }, 300);
        });

        // Hide on outside click
        document.addEventListener('click', function(e) {
            if (!searchForm.contains(e.target)) {
                hideDropdown();
            }
        });

        // Search button behavior
        searchBtn.addEventListener('click', function(e) {
            console.log('[Search] Button clicked, dropdownVisible:', dropdownVisible);
            if (dropdownVisible) {
                e.preventDefault();
                hideDropdown();
                searchInput.value = '';
                window.location.href = '{{ route("home") }}';
            }
        });

        // Escape key closes dropdown
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                hideDropdown();
            }
        });

        // ===== PERFORM SEARCH =====
        function performSearch(query) {
            console.log('[Search] === performSearch START ===', query);

            if (abortController) {
                abortController.abort();
            }
            abortController = new AbortController();

            searchLoading.style.display = 'block';
            searchList.innerHTML = '';
            showDropdown();

            var url = AJAX_URL + '?q=' + encodeURIComponent(query);
            console.log('[Search] Fetching URL:', url);

            fetch(url, { signal: abortController.signal })
                .then(function(res) {
                    console.log('[Search] Response status:', res.status);
                    if (!res.ok) {
                        throw new Error('HTTP ' + res.status);
                    }
                    return res.json();
                })
                .then(function(data) {
                    console.log('[Search] Data received:', data);
                    searchLoading.style.display = 'none';

                    if (!data.products || data.products.length === 0) {
                        console.log('[Search] No products found');
                        searchList.innerHTML = '<div class="search-empty">No products found for "' + escapeHtml(query) + '"</div>';
                        return;
                    }

                    console.log('[Search] Found', data.products.length, 'products');

                    var html = '';
                    data.products.forEach(function(product, index) {
                        console.log('[Search] Product', index, ':', product.title, '| slug:', product.slug);

                        var imageUrl = buildImageUrl(product.featured_image);
                        var priceHtml = '$' + (product.price || '0.00');
                        
                        if (product.sale_price && (product.is_sale == 1 || product.is_sale === true)) {
                            priceHtml = '<span style="text-decoration: line-through; color: #999;">$' + product.price + '</span>' +
                                        '<span class="sale">$' + product.sale_price + '</span>';
                        }

                        var categoryName = (product.category && product.category.name) ? product.category.name : '';

                        html += '<a href="' + BASE_URL + '/product/' + encodeURIComponent(product.slug) + '" class="search-dropdown-item">' +
                                    '<img src="' + imageUrl + '" alt="' + escapeHtml(product.title) + '" loading="lazy" onerror="this.src=\'' + PLACEHOLDER_IMG + '\';this.onerror=null;">' +
                                    '<div class="product-info">' +
                                        '<p class="product-name">' + escapeHtml(product.title) + '</p>' +
                                        '<p class="product-price">' + priceHtml + '</p>' +
                                        (categoryName ? '<p class="product-category">' + escapeHtml(categoryName) + '</p>' : '') +
                                    '</div>' +
                                '</a>';
                    });

                    html += '<a href="' + BASE_URL + '/products?search=' + encodeURIComponent(query) + '" class="search-view-all">View all results →</a>';
                    searchList.innerHTML = html;
                    console.log('[Search] === Render complete ===');
                })
                .catch(function(err) {
                    if (err.name === 'AbortError') {
                        console.log('[Search] Request aborted');
                        return;
                    }
                    console.error('[Search] ERROR:', err);
                    searchLoading.style.display = 'none';
                    searchList.innerHTML = '<div class="search-error">Search failed: ' + escapeHtml(err.message) + '</div>';
                });
        }

        function escapeHtml(text) {
            if (!text) return '';
            var div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        console.log('[Search] === Initialization complete ===');
    }

    // Run immediately if DOM ready, otherwise wait
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSearch);
    } else {
        initSearch();
    }
})();
</script>