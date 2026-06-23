<x-admin.layout>

<div class="card shadow border-0">

    <div class="card-header bg-info text-white">

        <h4 class="mb-0">
            Category Details
        </h4>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-4">

                @if($category->image)

                    <img src="{{ asset($category->image) }}"
                         class="img-fluid rounded shadow">

                @endif

            </div>

            <div class="col-md-8">

                <table class="table">

                    <tr>
                        <th>Name</th>
                        <td>{{ $category->name }}</td>
                    </tr>

                    <tr>
                        <th>Slug</th>
                        <td>{{ $category->slug }}</td>
                    </tr>

                    <tr>
                        <th>Description</th>
                        <td>{{ $category->short_description }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>

                            @if($category->status)

                                <span class="badge bg-success">
                                    Active
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Inactive
                                </span>

                            @endif

                        </td>
                    </tr>
                    <tr>
    <th>Discount</th>
    <td>
        @if($category->is_discount_active && $category->discount_value)
            <span class="badge bg-info">{{ $category->getDiscountLabel() }}</span>
            <br>
            <small class="text-muted">
                Type: {{ ucfirst($category->discount_type) }} | 
                Value: {{ $category->discount_value }}{{ $category->discount_type == 'percentage' ? '%' : '$' }}
            </small>
        @else
            <span class="badge bg-secondary">No Discount Active</span>
        @endif
    </td>
</tr>

                </table>

                <a href="/admin/categories"
                   class="btn btn-secondary">

                    Back

                </a>

            </div>

        </div>

    </div>

</div>

</x-admin.layout>