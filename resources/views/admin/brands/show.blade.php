<x-admin.layout>

<div class="card shadow border-0">

    <div class="card-header bg-info text-white">

        <h4 class="mb-0">
            Brand Details
        </h4>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-4">

                @if($brand->logo)

                    <img src="{{ asset($brand->logo) }}"
                         class="img-fluid rounded shadow">

                @endif

            </div>

            <div class="col-md-8">

                <table class="table">

                    <tr>
                        <th>Title</th>
                        <td>{{ $brand->title }}</td>
                    </tr>

                    <tr>
                        <th>Website</th>
                        <td>
                            @if($brand->website)
                                <a href="{{ $brand->website }}" target="_blank">{{ $brand->website }}</a>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Country</th>
                        <td>{{ $brand->country ?? 'N/A' }}</td>
                    </tr>

                    <tr>
                        <th>Founded</th>
                        <td>{{ $brand->founded_year ?? 'N/A' }}</td>
                    </tr>

                    <tr>
                        <th>Slug</th>
                        <td>{{ $brand->slug }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>

                            @if($brand->status)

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

                <a href="/admin/brands"
                   class="btn btn-secondary">

                    Back

                </a>

            </div>

        </div>

    </div>

</div>

</x-admin.layout>