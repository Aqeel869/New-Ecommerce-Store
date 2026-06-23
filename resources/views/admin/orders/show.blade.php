<x-admin.layout>

<div class="page-header">
    <div>
        <h1 class="page-title">Order #{{ $order->id }}</h1>
        <p class="page-subtitle">Order details and status management</p>
    </div>
    <a href="{{ url('/admin/orders') }}" class="btn btn-secondary">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Orders
    </a>
</div>

{{-- Top Info Grid --}}
<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px;">

    {{-- Customer & Address --}}
    <div class="card">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:18px;">
            <div style="width:36px; height:36px; border-radius:50%; background:var(--primary-light); color:var(--primary); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:14px; flex-shrink:0;">
                {{ strtoupper(substr($order->user->name ?? 'U', 0, 1)) }}
            </div>
            <div>
                <div style="font-weight:600; font-size:14px; color:var(--text-primary);">{{ $order->user->name ?? 'N/A' }}</div>
                @if($order->user)
                    <div style="font-size:12px; color:var(--text-muted);">{{ $order->user->email }}</div>
                @endif
            </div>
        </div>
        <div style="display:grid; gap:0;">
            @foreach([
                ['Phone',            $order->phone ?? 'N/A'],
                ['Shipping Address', $order->shipping_address ?? '—'],
                ['Billing Address',  $order->billing_address ?? '—'],
            ] as [$label, $value])
            <div style="display:grid; grid-template-columns:140px 1fr; padding:10px 0; border-top:1px solid var(--border);">
                <span style="font-size:12.5px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em;">{{ $label }}</span>
                <span style="font-size:13.5px; color:var(--text-secondary);">{{ $value }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Order Summary --}}
    <div class="card">
        <div style="font-size:13px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.07em; margin-bottom:14px;">Order Summary</div>
        <div style="display:grid; gap:0;">
            @foreach([
                ['Subtotal', '$' . number_format($order->subtotal, 2), false],
                ['Tax',      '$' . number_format($order->tax, 2),      false],
                ['Shipping', '$' . number_format($order->shipping, 2), false],
            ] as [$label, $value, $bold])
            <div style="display:flex; justify-content:space-between; padding:9px 0; border-bottom:1px solid var(--border);">
                <span style="font-size:13.5px; color:var(--text-secondary);">{{ $label }}</span>
                <span style="font-size:13.5px; color:var(--text-secondary);">{{ $value }}</span>
            </div>
            @endforeach
            <div style="display:flex; justify-content:space-between; padding:12px 0; margin-top:4px;">
                <span style="font-size:15px; font-weight:700; color:var(--text-primary);">Total</span>
                <span style="font-size:18px; font-weight:700; color:var(--primary);">${{ number_format($order->total, 2) }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Status Management --}}
<div class="card" style="margin-bottom:20px;">
    <div style="font-size:13px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.07em; margin-bottom:16px;">Update Status</div>

    <form action="{{ route('admin.orders.status.update', $order->id) }}" method="POST">
        @csrf
        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:20px; align-items:end;">

            {{-- Order Status --}}
            <div>
                <label class="form-label">Order Status</label>
                <select name="status" class="form-select">
                    <option value="pending"    {{ $order->status == 'pending'    ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="completed"  {{ $order->status == 'completed'  ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled"  {{ $order->status == 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            {{-- Payment Status --}}
            <div>
                <label class="form-label">Payment Status</label>
                <select name="payment_status" class="form-select">
                    <option value="unpaid"   {{ $order->payment_status == 'unpaid'   ? 'selected' : '' }}>Unpaid</option>
                    <option value="paid"     {{ $order->payment_status == 'paid'     ? 'selected' : '' }}>Paid</option>
                    <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>

            {{-- Current + Submit --}}
            <div style="display:flex; flex-direction:column; gap:10px;">
                <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                    <span style="font-size:12px; color:var(--text-muted);">Current:</span>
                    @if($order->status == 'completed')
                        <span class="badge badge-success">{{ ucfirst($order->status) }}</span>
                    @elseif($order->status == 'processing')
                        <span class="badge badge-info">{{ ucfirst($order->status) }}</span>
                    @elseif($order->status == 'cancelled')
                        <span class="badge badge-danger">{{ ucfirst($order->status) }}</span>
                    @else
                        <span class="badge" style="background:#f5f6fa; color:var(--text-muted); border:1px solid var(--border);">{{ ucfirst($order->status) }}</span>
                    @endif

                    @if($order->payment_status == 'paid')
                        <span class="badge badge-success">{{ ucfirst($order->payment_status) }}</span>
                    @elseif($order->payment_status == 'refunded')
                        <span class="badge badge-danger">{{ ucfirst($order->payment_status) }}</span>
                    @else
                        <span class="badge badge-warning">{{ ucfirst($order->payment_status) }}</span>
                    @endif
                </div>
                <button type="submit" class="btn btn-primary" style="align-self:flex-start;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Update Status
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Order Items --}}
<div class="table-card">
    <div class="table-header">
        <span class="table-title">Order Items</span>
        <span style="font-size:13px; color:var(--text-muted);">{{ $order->details->count() }} item{{ $order->details->count() != 1 ? 's' : '' }}</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:100px;">Image</th>
                    <th>Product</th>
                    <th style="width:110px;">Price</th>
                    <th style="width:110px;">Discount</th>
                    <th style="width:110px;">Sale</th>
                    <th style="width:90px;">Qty</th>
                    <th style="width:110px; text-align:right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($order->details as $detail)
                    @php
                        $product = $detail->product;
                        $hasCategoryDiscount = $product?->has_category_discount ?? false;
                        $isOnSale = $product?->has_sale_discount ?? false;
                    @endphp
                    <tr>
                        {{-- Image --}}
                        <td style="padding:8px 20px;">
                            @if($product && $product->featured_image)
                                <img src="{{ asset($product->featured_image) }}"
                                     style="width:70px; height:70px; object-fit:cover; border-radius:10px; border:1px solid var(--border); display:block;"
                                     alt="{{ $detail->product_name ?? $product->title ?? 'Product' }}">
                            @elseif($product && $product->images->first())
                                <img src="{{ asset($product->images->first()->image) }}"
                                     style="width:70px; height:70px; object-fit:cover; border-radius:10px; border:1px solid var(--border); display:block;"
                                     alt="{{ $detail->product_name ?? $product->title ?? 'Product' }}">
                            @else
                                <div style="width:70px; height:70px; border-radius:10px; border:1px dashed var(--border); background:var(--bg-base); display:flex; align-items:center; justify-content:center;">
                                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="color:var(--text-muted); opacity:0.5;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </td>

                        {{-- Product --}}
                        <td>
                            <div style="font-weight:600; color:var(--text-primary); font-size:14px;">
                                {{ $detail->product_name ?? $product?->title ?? 'N/A' }}
                            </div>
                            @if($product)
                                <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">ID: #{{ $product->id }}</div>
                            @endif
                        </td>

                        {{-- Price --}}
                        <td>
                            <span style="font-weight:700; color:var(--text-primary); font-size:14px;">${{ number_format($detail->price, 2) }}</span>
                        </td>

                        {{-- Category Discount --}}
                        <td>
                            @if($hasCategoryDiscount)
                                <span class="badge badge-info">Yes</span>
                                <div style="font-size:12px; color:var(--text-muted); margin-top:3px;">{{ $product->discount_label }}</div>
                            @else
                                <span class="badge" style="background:#f5f6fa; color:var(--text-muted); border:1px solid var(--border);">No</span>
                            @endif
                        </td>

                        {{-- Sale --}}
                        <td>
                            @if($isOnSale)
                                <span class="badge badge-success">Yes</span>
                                <div style="font-size:12px; color:var(--text-muted); margin-top:3px;">${{ number_format($product->sale_price, 2) }}</div>
                            @else
                                <span class="badge" style="background:#f5f6fa; color:var(--text-muted); border:1px solid var(--border);">No</span>
                            @endif
                        </td>

                        {{-- Quantity --}}
                        <td style="font-size:14px; font-weight:600; color:var(--text-primary);">{{ $detail->quantity }}</td>

                        {{-- Subtotal --}}
                        <td style="text-align:right; font-weight:700; font-size:14px; color:var(--text-primary);">
                            ${{ number_format($detail->price * $detail->quantity, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:40px; color:var(--text-muted);">No items found.</td>
                    </tr>
                @endforelse
            </tbody>
            @if($order->details->count() > 0)
            <tfoot>
                <tr style="background:#fafafa;">
                    <td colspan="6" style="text-align:right; padding:14px 20px; font-size:14px; font-weight:600; color:var(--text-secondary);">Order Total</td>
                    <td style="text-align:right; padding:14px 20px; font-size:16px; font-weight:700; color:var(--primary);">${{ number_format($order->total, 2) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>

@push('styles')
<style>
.form-label {
    display: block;
    font-size: 13px;
    font-weight: 500;
    color: var(--text-secondary);
    margin-bottom: 6px;
}
.form-select {
    width: 100%;
    background: var(--bg-input);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    color: var(--text-primary);
    font-family: var(--font-body);
    font-size: 14px;
    padding: 9px 12px;
    outline: none;
    transition: var(--transition);
    appearance: none;
}
.form-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(79,110,247,0.1);
}
</style>
@endpush

</x-admin.layout>