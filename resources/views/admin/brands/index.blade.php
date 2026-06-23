<x-admin.layout>

<div class="page-header">
    <div>
        <h1 class="page-title">Brands</h1>
        <p class="page-subtitle">Manage your product brands</p>
    </div>
    <a href="{{ url('/admin/brands/create') }}" class="btn btn-primary">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Add Brand
    </a>
</div>

<div class="table-card">
    <div class="table-header">
        <span class="table-title">All Brands</span>
        <span style="font-size:13px; color:var(--text-muted);">{{ count($brands) }} total</span>
    </div>
    <div style="overflow-x:auto;">
        <table id="brandTable" class="admin-table">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th style="width:100px;">Logo</th>
                    <th>Title</th>
                    <th style="width:100px;">Website</th>
                    <th style="width:120px;">Country</th>
                    <th style="width:100px;">Founded</th>
                    <th>Slug</th>
                    <th style="width:100px;">Status</th>
                    <th style="width:220px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($brands as $brand)
                <tr>
                    <td class="seq-number" style="color:var(--text-muted); font-size:13px;"></td>

                    {{-- Logo --}}
                    <td style="padding:8px 20px;">
                        @if($brand->logo)
                            <img src="{{ asset($brand->logo) }}"
                                 style="width:64px; height:64px; object-fit:cover; border-radius:10px; border:1px solid var(--border); display:block;"
                                 alt="{{ $brand->title }}">
                        @else
                            <div style="width:64px; height:64px; border-radius:10px; border:1px dashed var(--border); background:var(--bg-base); display:flex; align-items:center; justify-content:center;">
                                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="color:var(--text-muted); opacity:0.5;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                            </div>
                        @endif
                    </td>

                    {{-- Title --}}
                    <td>
                        <span style="font-weight:600; color:var(--text-primary); font-size:14px;">{{ $brand->title }}</span>
                    </td>

                    {{-- Website --}}
                    <td>
                        @if($brand->website)
                            <a href="{{ $brand->website }}" target="_blank"
                               style="display:inline-flex; align-items:center; gap:5px; font-size:12.5px; color:var(--primary); font-weight:500;">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                                Visit
                            </a>
                        @else
                            <span style="font-size:13px; color:var(--text-muted);">N/A</span>
                        @endif
                    </td>

                    {{-- Country --}}
                    <td>
                        <span style="display:inline-flex; align-items:center; gap:5px; font-size:13px; color:var(--text-secondary);">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color:var(--primary); flex-shrink:0;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $brand->country ?? 'N/A' }}
                        </span>
                    </td>

                    {{-- Founded --}}
                    <td>
                        @if($brand->founded_year)
                            <span style="display:inline-flex; align-items:center; gap:5px; font-size:13px; color:var(--text-secondary);">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color:var(--primary); flex-shrink:0;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $brand->founded_year }}
                            </span>
                        @else
                            <span style="font-size:13px; color:var(--text-muted);">N/A</span>
                        @endif
                    </td>

                    {{-- Slug --}}
                    <td>
                        <code style="font-size:12.5px; color:var(--text-muted); background:var(--bg-base); padding:3px 8px; border-radius:6px; border:1px solid var(--border);">{{ $brand->slug }}</code>
                    </td>

                    {{-- Status --}}
                    <td>
                        @if($brand->status)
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
                    </td>

                    {{-- Actions --}}
                    <td>
                        <div style="display:flex; gap:6px; flex-wrap:wrap; align-items:center;">
                            <a href="{{ url('/admin/brands/view/' . $brand->slug) }}" class="btn btn-secondary btn-sm">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                View
                            </a>
                            <a href="{{ url('/admin/brands/edit/' . $brand->slug) }}" class="btn btn-primary btn-sm">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Edit
                            </a>
                            <a href="{{ url('/admin/brands/delete/' . $brand->slug) }}" class="btn btn-danger btn-sm delete-btn">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Delete
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align:center; padding:60px 20px;">
                        <div style="display:flex; flex-direction:column; align-items:center; gap:10px;">
                            <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24" style="color:var(--text-muted); opacity:0.35;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            <span style="font-size:14px; color:var(--text-muted);">No brands found</span>
                            <a href="{{ url('/admin/brands/create') }}" class="btn btn-primary btn-sm" style="margin-top:4px;">Add your first brand</a>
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
    $('#brandTable').DataTable({
        responsive: true,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        order: [[0, 'desc']],
        columnDefs: [
            { orderable: false, targets: [0, 1, 7, 8] }
        ],
        drawCallback: function(settings) {
            var api = this.api();
            var start = api.page.info().start;
            api.column(0, {search:'applied', order:'applied'}).nodes().each(function(cell, i) {
                cell.innerHTML = start + i + 1;
            });
        },
        language: {
            search: '_INPUT_',
            searchPlaceholder: 'Search brands...',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ brands',
            infoEmpty: 'No brands found',
            paginate: { first: 'First', last: 'Last', next: '→', previous: '←' }
        }
    });
});
</script>
@endpush

</x-admin.layout>