<x-admin.layout>

@php
    $isEdit = isset($subcategory);
    $title = $isEdit ? 'Edit Subcategory' : 'Create Subcategory';
    $headerBg = $isEdit ? 'bg-warning' : 'bg-primary text-white';
    $btnClass = $isEdit ? 'btn btn-primary' : 'btn btn-success';
    $btnText = $isEdit ? 'Update Subcategory' : 'Create Subcategory';
    $action = $isEdit ? "/admin/subcategories/update/{$subcategory->slug}" : '/admin/subcategories/store';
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

                {{-- Category --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                            required>

                        <option value="">-- Choose Category --</option>

                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('category_id', $subcategory->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach

                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Title --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Subcategory Title</label>
                    <input type="text"
                           name="title"
                           value="{{ old('title', $subcategory->title ?? '') }}"
                           class="form-control @error('title') is-invalid @enderror"
                           required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Image Upload --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">{{ $isEdit ? 'New Image' : 'Image' }}</label>
                    <input type="file"
                           name="image"
                           class="form-control @error('image') is-invalid @enderror"
                           onchange="previewImage(event)">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Image Preview / Current Image --}}
                <div class="col-md-6 mb-3">
                    @if($isEdit && $subcategory->image)
                        <label class="form-label d-block">Current Image</label>
                        <img src="{{ asset($subcategory->image) }}"
                             class="img-thumbnail mb-2"
                             width="120"
                             alt="Current subcategory image">
                    @endif
                    <img id="preview"
                         class="img-thumbnail"
                         style="display:none; max-height:150px;"
                         alt="Image preview">
                </div>

                {{-- Status --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" {{ old('status', $subcategory->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $subcategory->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                {{-- Description --}}
                <div class="col-md-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              rows="4"
                              class="form-control">{{ old('description', $subcategory->description ?? '') }}</textarea>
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