<x-admin.layout>

<div class="page-header">
    <div>
        <h1 class="page-title">Subcategories</h1>
        <p class="page-subtitle">Manage your product subcategories</p>
    </div>
    <a href="{{ url('/admin/subcategories/create') }}" class="btn btn-primary">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Add Subcategory
    </a>
</div>

<div class="table-card">
    <div class="table-header">
        <span class="table-title">All Subcategories</span>
        <span style="font-size:13px; color:var(--text-muted);">{{ count($subcategories) }} total</span>
    </div>
    <div style="overflow-x:auto;">
        <table id="subcategoryTable" class="admin-table">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th style="width:100px;">Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Slug</th>
                    <th style="width:100px;">Status</th>
                    <th style="width:220px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subcategories as $sub)
                <tr>
                    <td class="seq-number" style="color:var(--text-muted); font-size:13px;"></td>

                    {{-- Image --}}
                    <td style="padding:8px 20px;">
                        @if($sub->image)
                            <img src="{{ asset($sub->image) }}"
                                 style="width:64px; height:64px; object-fit:cover; border-radius:10px; border:1px solid var(--border); display:block;"
                                 alt="{{ $sub->title }}">
                        @else
                            <div style="width:64px; height:64px; border-radius:10px; border:1px dashed var(--border); background:var(--bg-base); display:flex; align-items:center; justify-content:center;">
                                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="color:var(--text-muted); opacity:0.5;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                    </td>

                    {{-- Title --}}
                    <td>
                        <span style="font-weight:600; color:var(--text-primary); font-size:14px;">{{ $sub->title }}</span>
                    </td>

                    {{-- Category --}}
                    <td>
                        <span style="display:inline-flex; align-items:center; gap:5px; font-size:13px; color:var(--text-secondary);">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color:var(--primary); flex-shrink:0;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            {{ $sub->category->name ?? 'N/A' }}
                        </span>
                    </td>

                    {{-- Slug --}}
                    <td>
                        <code style="font-size:12.5px; color:var(--text-muted); background:var(--bg-base); padding:3px 8px; border-radius:6px; border:1px solid var(--border);">{{ $sub->slug }}</code>
                    </td>

                    {{-- Status --}}
                    <td>
                        @if($sub->status)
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
                            <a href="{{ url('/admin/subcategories/view/' . $sub->slug) }}" class="btn btn-secondary btn-sm">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                View
                            </a>
                            <a href="{{ url('/admin/subcategories/edit/' . $sub->slug) }}" class="btn btn-primary btn-sm">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Edit
                            </a>
                            <a href="{{ url('/admin/subcategories/delete/' . $sub->slug) }}" class="btn btn-danger btn-sm delete-btn">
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
                    <td colspan="7" style="text-align:center; padding:60px 20px;">
                        <div style="display:flex; flex-direction:column; align-items:center; gap:10px;">
                            <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24" style="color:var(--text-muted); opacity:0.35;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h10M4 18h6"/>
                            </svg>
                            <span style="font-size:14px; color:var(--text-muted);">No subcategories found</span>
                            <a href="{{ url('/admin/subcategories/create') }}" class="btn btn-primary btn-sm" style="margin-top:4px;">Add your first subcategory</a>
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
    $('#subcategoryTable').DataTable({
        responsive: true,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        order: [[0, 'asc']],
        columnDefs: [
            { orderable: false, targets: [0, 1, 5, 6] }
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
            searchPlaceholder: 'Search subcategories...',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ subcategories',
            infoEmpty: 'No subcategories found',
            paginate: { first: 'First', last: 'Last', next: '→', previous: '←' }
        }
    });
});
</script>
@endpush

</x-admin.layout>