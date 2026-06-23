<x-admin.layout>

<div class="card shadow border-0">

    <div class="card-header bg-info text-white">

        <h4 class="mb-0">
            Subcategory Details
        </h4>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-4">

                @if($subcategory->image)

                    <img src="{{ asset($subcategory->image) }}"
                         class="img-fluid rounded shadow">

                @endif

            </div>

            <div class="col-md-8">

                <table class="table">

                    <tr>
                        <th>Title</th>
                        <td>{{ $subcategory->title }}</td>
                    </tr>

                    <tr>
                        <th>Category</th>
                        <td>{{ $subcategory->category->name ?? 'N/A' }}</td>
                    </tr>

                    <tr>
                        <th>Slug</th>
                        <td>{{ $subcategory->slug }}</td>
                    </tr>

                    <tr>
                        <th>Description</th>
                        <td>{{ $subcategory->description }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>

                            @if($subcategory->status)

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

                </table>

                <a href="/admin/subcategories"
                   class="btn btn-secondary">

                    Back

                </a>

            </div>

        </div>

    </div>

</div>

</x-admin.layout>