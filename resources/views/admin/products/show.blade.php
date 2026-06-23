<x-admin.layout>

<div class="page-header">
    <div>
        <h1 class="page-title">Product Detail</h1>
        <p class="page-subtitle">Viewing product information</p>
    </div>
    <a href="{{ url('/admin/products') }}" class="btn btn-secondary">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Products
    </a>
</div>

<div class="card" style="margin-bottom:24px;">
    <div style="display:grid; grid-template-columns:280px 1fr; gap:32px; align-items:start;">

        {{-- Featured Image --}}
        <div>
            @if($product->featured_image)
                <img src="{{ asset($product->featured_image) }}"
                     style="width:100%; aspect-ratio:1; object-fit:cover; border-radius:var(--radius-md); border:1px solid var(--border);">
            @else
                <div style="width:100%; aspect-ratio:1; border-radius:var(--radius-md); border:1px dashed var(--border); background:var(--bg-base); display:flex; flex-direction:column; align-items:center; justify-content:center; gap:8px;">
                    <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24" style="color:var(--text-muted); opacity:0.4;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span style="font-size:13px; color:var(--text-muted);">No Image</span>
                </div>
            @endif
        </div>

        {{-- Product Info --}}
        <div>
            <h2 style="font-size:20px; font-weight:700; color:var(--text-primary); margin-bottom:20px;">{{ $product->title }}</h2>

            <div style="display:grid; gap:0;">
                @php
                $rows = [
                    ['Category',    $product->category->name ?? 'N/A'],
                    ['Subcategory', $product->subcategory->title ?? 'N/A'],
                    ['Brand',       $product->brand->title ?? 'N/A'],
                ];
                @endphp
                @foreach($rows as [$label, $value])
                <div style="display:grid; grid-template-columns:140px 1fr; padding:12px 0; border-bottom:1px solid var(--border);">
                    <span style="font-size:13px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em;">{{ $label }}</span>
                    <span style="font-size:14px; color:var(--text-secondary);">{{ $value }}</span>
                </div>
                @endforeach

                <div style="display:grid; grid-template-columns:140px 1fr; padding:12px 0; border-bottom:1px solid var(--border);">
                    <span style="font-size:13px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em;">Price</span>
                    <span style="font-size:16px; font-weight:700; color:var(--text-primary);">${{ number_format($product->price, 2) }}</span>
                </div>

                <div style="display:grid; grid-template-columns:140px 1fr; padding:12px 0; border-bottom:1px solid var(--border);">
                    <span style="font-size:13px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em;">On Sale</span>
                    <span style="display:flex; align-items:center; gap:10px;">
                        @if($product->is_sale)
                            <span class="badge badge-warning">
                                <svg width="7" height="7" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>
                                Yes
                            </span>
                            <span style="font-size:14px; font-weight:600; color:var(--accent-green);">
                                Sale Price: ${{ number_format($product->sale_price, 2) }}
                            </span>
                        @else
                            <span class="badge" style="background:#f5f6fa; color:var(--text-muted); border:1px solid var(--border);">No</span>
                        @endif
                    </span>
                </div>

                <div style="display:grid; grid-template-columns:140px 1fr; padding:12px 0; border-bottom:1px solid var(--border);">
                    <span style="font-size:13px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em;">Status</span>
                    <span>
                        @if($product->status)
                            <span class="badge badge-success">
                                <svg width="7" height="7" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>
                                Active
                            </span>
                        @else
                            <span class="badge badge-danger">
                                <svg width="7" height="7" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>
                                Inactive
                            </span>
                        @endif
                    </span>
                </div>

                @if($product->description)
                <div style="display:grid; grid-template-columns:140px 1fr; padding:12px 0;">
                    <span style="font-size:13px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em;">Description</span>
                    <span style="font-size:14px; color:var(--text-secondary); line-height:1.7;">{{ $product->description }}</span>
                </div>
                @endif
            </div>

            <div style="margin-top:24px;">
                <a href="{{ url('/admin/products/edit/' . $product->slug) }}" class="btn btn-primary">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Product
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Gallery --}}
<div class="card">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:18px;">
        <div>
            <h3 style="font-size:15px; font-weight:600; color:var(--text-primary); margin:0;">Gallery Images</h3>
            <p style="font-size:13px; color:var(--text-muted); margin:3px 0 0;">Additional product images</p>
        </div>
        @php $images = $product->images; @endphp
        <span style="font-size:13px; color:var(--text-muted);">{{ $images->count() }} image{{ $images->count() != 1 ? 's' : '' }}</span>
    </div>

    @if($images->isNotEmpty())
        <div style="display:flex; flex-wrap:wrap; gap:12px;">
            @foreach($images as $img)
                <img src="{{ asset($img->image) }}"
                     style="width:120px; height:120px; object-fit:cover; border-radius:10px; border:1px solid var(--border);"
                     onerror="this.style.display='none'"
                     alt="Gallery image">
            @endforeach
        </div>
    @else
        <div style="text-align:center; padding:40px 20px;">
            <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24" style="color:var(--text-muted); opacity:0.35; display:block; margin:0 auto 10px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span style="font-size:13px; color:var(--text-muted);">No gallery images found for this product.</span>
        </div>
    @endif
</div>

</x-admin.layout>