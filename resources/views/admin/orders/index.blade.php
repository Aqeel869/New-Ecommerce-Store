<x-admin.layout>

<div class="page-header">
    <div>
        <h1 class="page-title">Orders</h1>
        <p class="page-subtitle">Manage and track customer orders</p>
    </div>
</div>

<div class="table-card">
    <div class="table-header">
        <span class="table-title">All Orders</span>
        <span style="font-size:13px; color:var(--text-muted);">{{ $orders->total() }} total</span>
    </div>
    <div style="overflow-x:auto;">
        <table id="orderTable" class="admin-table">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th style="width:80px;">Order ID</th>
                    <th>Customer</th>
                    <th style="width:110px;">Total</th>
                    <th style="width:110px;">Payment</th>
                    <th style="width:120px;">Status</th>
                    <th style="width:130px;">Phone</th>
                    <th style="width:100px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $index => $order)
                <tr>
                    {{-- # --}}
                    <td style="color:var(--text-muted); font-size:13px;">{{ $orders->firstItem() + $index }}</td>

                    {{-- Order ID --}}
                    <td>
                        <span style="font-weight:700; color:var(--primary); font-size:13.5px;">#{{ $order->id }}</span>
                    </td>

                    {{-- Customer --}}
                    <td>
                        <div style="font-weight:600; color:var(--text-primary); font-size:14px;">{{ $order->user->name ?? 'N/A' }}</div>
                        @if($order->user)
                            <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">{{ $order->user->email }}</div>
                        @endif
                    </td>

                    {{-- Total --}}
                    <td>
                        <span style="font-weight:700; color:var(--text-primary); font-size:14px;">${{ number_format($order->total, 2) }}</span>
                    </td>

                    {{-- Payment --}}
                    <td>
                        @if($order->payment_status == 'paid')
                            <span class="badge badge-success">
                                <svg width="7" height="7" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>
                                Paid
                            </span>
                        @elseif($order->payment_status == 'refunded')
                            <span class="badge badge-danger">
                                <svg width="7" height="7" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>
                                Refunded
                            </span>
                        @else
                            <span class="badge badge-warning">
                                <svg width="7" height="7" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>
                                Unpaid
                            </span>
                        @endif
                    </td>

                    {{-- Order Status --}}
                    <td>
                        @if($order->status == 'completed')
                            <span class="badge badge-success">
                                <svg width="7" height="7" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>
                                Completed
                            </span>
                        @elseif($order->status == 'processing')
                            <span class="badge badge-info">
                                <svg width="7" height="7" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>
                                Processing
                            </span>
                        @elseif($order->status == 'cancelled')
                            <span class="badge badge-danger">
                                <svg width="7" height="7" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>
                                Cancelled
                            </span>
                        @else
                            <span class="badge" style="background:#f5f6fa; color:var(--text-muted); border:1px solid var(--border);">
                                <svg width="7" height="7" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>
                                Pending
                            </span>
                        @endif
                    </td>

                    {{-- Phone --}}
                    <td style="font-size:13px; color:var(--text-secondary);">{{ $order->phone ?? 'N/A' }}</td>

                    {{-- Actions --}}
                    <td>
                        <a href="{{ url('/admin/orders/show/' . $order->id) }}" class="btn btn-secondary btn-sm">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            View
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding:60px 20px;">
                        <div style="display:flex; flex-direction:column; align-items:center; gap:10px;">
                            <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24" style="color:var(--text-muted); opacity:0.35;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <span style="font-size:14px; color:var(--text-muted);">No orders found</span>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#orderTable').DataTable({
        responsive: true,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        order: [[1, 'desc']],
        columnDefs: [
            { orderable: false, targets: [0, 7] }
        ],
        language: {
            search: '_INPUT_',
            searchPlaceholder: 'Search orders...',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ orders',
            infoEmpty: 'No orders found',
            paginate: { first: 'First', last: 'Last', next: '→', previous: '←' }
        }
    });
});
</script>
@endpush

</x-admin.layout>