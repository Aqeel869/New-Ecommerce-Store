<x-admin.layout>

@php
    $isEdit = isset($category);
    $title = $isEdit ? 'Edit Category' : 'Create Category';
    $headerBg = $isEdit ? 'bg-warning' : 'bg-primary';
    $cardBorder = $isEdit ? 'border-warning' : 'border-primary';
    $discountHeaderBg = $isEdit ? 'bg-warning text-dark' : 'bg-primary text-white';
    $btnClass = $isEdit ? 'btn btn-primary' : 'btn btn-success';
    $btnText = $isEdit ? 'Update Category' : 'Create Category';
    $action = $isEdit ? "/admin/categories/update/{$category->slug}" : '/admin/categories/store';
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

                {{-- Category Name --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $category->name ?? '') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" {{ old('status', $category->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $category->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                {{-- Discount Section --}}
                <div class="col-md-12 mb-3">
                    <div class="card {{ $cardBorder }}">
                        <div class="card-header {{ $discountHeaderBg }}">
                            <h5 class="mb-0">Discount Settings</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                {{-- Discount Active --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Apply Discount?</label>
                                    <select name="is_discount_active" class="form-select" id="discountToggle">
                                        <option value="0" {{ old('is_discount_active', $category->is_discount_active ?? 0) == 0 ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ old('is_discount_active', $category->is_discount_active ?? 0) == 1 ? 'selected' : '' }}>Yes</option>
                                    </select>
                                </div>

                                {{-- Discount Value --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Discount Value</label>
                                    <input type="number"
                                           name="discount_value"
                                           value="{{ old('discount_value', $category->discount_value ?? '') }}"
                                           class="form-control @error('discount_value') is-invalid @enderror"
                                           placeholder="e.g. 20"
                                           min="0"
                                           step="0.01">
                                    @error('discount_value')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Discount Type --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Discount Type</label>
                                    <select name="discount_type" class="form-select">
                                        <option value="percentage" {{ old('discount_type', $category->discount_type ?? '') == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                        <option value="fixed" {{ old('discount_type', $category->discount_type ?? '') == 'fixed' ? 'selected' : '' }}>Fixed Amount ($)</option>
                                    </select>
                                </div>
                            </div>

                            @if($isEdit && $category->getDiscountLabel())
                                <small class="text-muted d-block mb-2">
                                    Current: {{ $category->getDiscountLabel() }}
                                </small>
                            @endif

                            <small class="text-muted">
                                Example: If price is $100 and discount is 20% → Final price: $80<br>
                                Example: If price is $100 and discount is $20 fixed → Final price: $80
                            </small>
                        </div>
                    </div>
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
                    @if($isEdit && $category->image)
                        <label class="form-label d-block">Current Image</label>
                        <img src="{{ asset($category->image) }}"
                             class="img-thumbnail mb-2"
                             width="120"
                             alt="Current category image">
                    @endif
                    <img id="preview"
                         class="img-thumbnail"
                         style="display:none; max-height:150px;"
                         alt="Image preview">
                </div>

                {{-- Description --}}
                <div class="col-md-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="short_description"
                              rows="4"
                              class="form-control">{{ old('short_description', $category->short_description ?? '') }}</textarea>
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