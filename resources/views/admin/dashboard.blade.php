<x-admin.layout title="Dashboard">

    {{-- Breadcrumb --}}
    <nav class="breadcrumb">
        <a href="{{ url('/admin/dashboard') }}">Home</a>
        <span class="breadcrumb-sep">›</span>
        <span class="breadcrumb-current">Dashboard</span>
    </nav>

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Welcome back! Here's what's happening today.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ url('/admin/products/create') }}" class="btn btn-primary">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Add Product
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="stats-grid">
        {{-- Categories --}}
        <a href="{{ url('/admin/categories') }}" class="stat-card text-decoration-none">
            <div class="stat-icon gold">📁</div>
            <div class="stat-info">
                <div class="stat-label">Categories</div>
                <div class="stat-value">{{ $totalCategories ?? 0 }}</div>
                <div class="stat-change up">Manage Categories →</div>
            </div>
        </a>

        {{-- Subcategories --}}
        <a href="{{ url('/admin/subcategories') }}" class="stat-card text-decoration-none">
            <div class="stat-icon blue">📂</div>
            <div class="stat-info">
                <div class="stat-label">Subcategories</div>
                <div class="stat-value">{{ $totalSubcategories ?? 0 }}</div>
                <div class="stat-change up">Manage Subcategories →</div>
            </div>
        </a>

        {{-- Brands --}}
        <a href="{{ url('/admin/brands') }}" class="stat-card text-decoration-none">
            <div class="stat-icon green">🏷️</div>
            <div class="stat-info">
                <div class="stat-label">Brands</div>
                <div class="stat-value">{{ $totalBrands ?? 0 }}</div>
                <div class="stat-change up">Manage Brands →</div>
            </div>
        </a>

        {{-- Products --}}
        <a href="{{ url('/admin/products') }}" class="stat-card text-decoration-none">
            <div class="stat-icon red">📦</div>
            <div class="stat-info">
                <div class="stat-label">Products</div>
                <div class="stat-value">{{ $totalProducts ?? 0 }}</div>
                <div class="stat-change up">Manage Products →</div>
            </div>
        </a>

        {{-- CMS --}}
        {{-- <a href="{{ url('/admin/cms') }}" class="stat-card text-decoration-none">
            <div class="stat-icon purple">📝</div>
            <div class="stat-info">
                <div class="stat-label">CMS Pages</div>
                <div class="stat-value">4</div>
                <div class="stat-change up">Manage CMS →</div>
            </div>
        </a> --}}
    </div>

</x-admin.layout>