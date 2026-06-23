<x-admin.layout>

@php
    $isEdit = isset($brand);
    $title = $isEdit ? 'Edit Brand' : 'Create Brand';
    $headerBg = $isEdit ? 'bg-warning' : 'bg-primary text-white';
    $btnClass = $isEdit ? 'btn btn-primary' : 'btn btn-success';
    $btnText = $isEdit ? 'Update Brand' : 'Create Brand';
    $action = $isEdit ? "/admin/brands/update/{$brand->slug}" : '/admin/brands/store';
@endphp

<div class="card shadow border-0">
    <div class="card-header {{ $headerBg }}">
        <h4 class="mb-0">{{ $title }}</h4>
    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ $action }}"
              enctype="multipart/form-data">

            @csrf

            <div class="row">

                {{-- Title --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Brand Title</label>
                    <input type="text"
                           name="title"
                           value="{{ old('title', $brand->title ?? '') }}"
                           class="form-control @error('title') is-invalid @enderror"
                           required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Website --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Website</label>
                    <input type="text"
                           name="website"
                           value="{{ old('website', $brand->website ?? '') }}"
                           class="form-control @error('website') is-invalid @enderror"
                           placeholder="https://example.com">
                    @error('website')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="row">

                {{-- Country --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Country</label>
                    <input type="text"
                           name="country"
                           value="{{ old('country', $brand->country ?? '') }}"
                           class="form-control @error('country') is-invalid @enderror"
                           placeholder="Country">
                    @error('country')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Founded Year --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Founded Year</label>
                    <input type="text"
                           name="founded_year"
                           value="{{ old('founded_year', $brand->founded_year ?? '') }}"
                           class="form-control @error('founded_year') is-invalid @enderror"
                           placeholder="e.g. 1990">
                    @error('founded_year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="row">

                {{-- Logo Upload --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">{{ $isEdit ? 'New Logo' : 'Logo' }}</label>
                    <input type="file"
                           name="logo"
                           class="form-control @error('logo') is-invalid @enderror"
                           onchange="previewImage(event)">
                    @error('logo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Logo Preview / Current Logo --}}
                <div class="col-md-6 mb-3">
                    @if($isEdit && $brand->logo)
                        <label class="form-label d-block">Current Logo</label>
                        <img src="{{ asset($brand->logo) }}"
                             class="img-thumbnail mb-2"
                             width="120"
                             alt="Current brand logo">
                    @endif
                    <img id="preview"
                         class="img-thumbnail"
                         style="display:none; max-height:150px;"
                         alt="Logo preview">
                </div>

                {{-- Status --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" {{ old('status', $brand->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $brand->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

            </div>

            <button class="{{ $btnClass }}">
                {{ $btnText }}
            </button>

        </form>

    </div>
</div>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function() {
        const img = document.getElementById('preview');
        img.src = reader.result;
        img.style.display = 'block';
    };
    reader.readAsDataURL(file);
}
</script>

</x-admin.layout>