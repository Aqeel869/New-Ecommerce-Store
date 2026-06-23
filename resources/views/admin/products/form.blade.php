<x-admin.layout>

@php
    $isEdit = isset($product);
    $title = $isEdit ? 'Edit Product' : 'Create Product';
    $subtitle = $isEdit ? 'Update product information' : 'Add a new product to your store';
    $btnText = $isEdit ? 'Update Product' : 'Save Product';
    $action = $isEdit ? url('/admin/products/update/' . $product->slug) : url('/admin/products/store');
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title">{{ $title }}</h1>
        <p class="page-subtitle">{{ $subtitle }}</p>
    </div>
    <a href="{{ url('/admin/products') }}" class="btn btn-secondary">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back
    </a>
</div>

<div class="card">
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" id="product-form">
        @csrf

        {{-- Section: Basic Info --}}
        <div style="margin-bottom:28px;">
            <h3 style="font-size:14px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.07em; margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--border);">Basic Information</h3>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                <div>
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $product->title ?? '') }}" placeholder="Product title" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="form-label">Featured Image</label>
                    @if($isEdit && $product->featured_image)
                        <img id="featuredPreview"
                             src="{{ asset($product->featured_image) }}"
                             style="width:100px; height:100px; object-fit:cover; border-radius:10px; border:1px solid var(--border); display:block; margin-bottom:10px;">
                    @else
                        <img id="featuredPreview" style="width:100px; height:100px; object-fit:cover; border-radius:10px; border:1px solid var(--border); display:none; margin-bottom:10px;">
                    @endif
                    <input type="file" name="featured_image" class="form-control @error('featured_image') is-invalid @enderror" accept="image/*" onchange="previewFeatured(event)">
                    @error('featured_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Section: Classification --}}
        <div style="margin-bottom:28px;">
            <h3 style="font-size:14px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.07em; margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--border);">Classification</h3>
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:20px;">
                <div>
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="form-label">Subcategory</label>
                    <select name="subcategory_id" class="form-select">
                        <option value="">Select Subcategory</option>
                        @foreach($subcategories as $sub)
                            <option value="{{ $sub->id }}" {{ old('subcategory_id', $product->subcategory_id ?? '') == $sub->id ? 'selected' : '' }}>{{ $sub->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Brand</label>
                    <select name="brand_id" class="form-select">
                        <option value="">Select Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id ?? '') == $brand->id ? 'selected' : '' }}>{{ $brand->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Section: Pricing --}}
        <div style="margin-bottom:28px;">
            <h3 style="font-size:14px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.07em; margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--border);">Pricing</h3>
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:20px;">
                <div>
                    <label class="form-label">Price</label>
                    <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price ?? '') }}" placeholder="0.00" step="0.01" required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="form-label">On Sale?</label>
                    <select name="is_sale" class="form-select">
                        <option value="0" {{ old('is_sale', $product->is_sale ?? 0) == 0 ? 'selected' : '' }}>No</option>
                        <option value="1" {{ old('is_sale', $product->is_sale ?? 0) == 1 ? 'selected' : '' }}>Yes</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Sale Price</label>
                    <input type="number" name="sale_price" class="form-control @error('sale_price') is-invalid @enderror" value="{{ old('sale_price', $product->sale_price ?? '') }}" placeholder="0.00" step="0.01">
                    @error('sale_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Section: Details --}}
        <div style="margin-bottom:28px;">
            <h3 style="font-size:14px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.07em; margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--border);">Details</h3>
            <div style="display:grid; grid-template-columns:1fr 200px; gap:20px; align-items:start;">
                <div>
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Product description...">{{ old('description', $product->description ?? '') }}</textarea>
                </div>
                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" {{ old('status', $product->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $product->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Section: Existing Gallery (Edit Only) --}}
        @if($isEdit)
        <div style="margin-bottom:28px;">
            <h3 style="font-size:14px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.07em; margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--border);">Existing Gallery Images</h3>
            <div id="existing-images" style="display:flex; flex-wrap:wrap; gap:12px;">
                @forelse($product->images as $img)
                    <div id="img-wrap-{{ $img->id }}" style="position:relative; display:inline-block;">
                        <img src="{{ asset($img->image) }}"
                             style="width:100px; height:100px; object-fit:cover; border-radius:10px; border:1px solid var(--border);"
                             onerror="this.style.display='none'">
                        <span onclick="deleteImage({{ $img->id }})"
                              style="position:absolute; top:-6px; right:-6px; width:22px; height:22px; background:var(--accent-red); color:#fff; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; font-size:14px; line-height:1; border:2px solid #fff; box-shadow:0 2px 6px rgba(0,0,0,0.15);">&times;</span>
                    </div>
                @empty
                    <p id="no-images-msg" style="font-size:13px; color:var(--text-muted);">No gallery images yet.</p>
                @endforelse
            </div>
        </div>
        @endif

        {{-- Section: Gallery / Add New Gallery --}}
        <div style="margin-bottom:28px;">
            <h3 style="font-size:14px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.07em; margin-bottom:6px; padding-bottom:10px; border-bottom:1px solid var(--border);">
                {{ $isEdit ? 'Add New Gallery Images' : 'Gallery Images' }}
            </h3>
            @if($isEdit)
                <p style="font-size:13px; color:var(--text-muted); margin-bottom:14px;">Only drop images you want to add. Existing images above are already saved.</p>
            @endif
            <input type="hidden" name="uploaded_images" id="uploaded_images" value="">
            <div id="dropzone-product" class="dropzone-box"></div>
        </div>

        {{-- Actions --}}
        <div style="display:flex; gap:10px; padding-top:8px;">
            <button type="submit" class="btn btn-primary">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                {{ $btnText }}
            </button>
            <a href="{{ url('/admin/products') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css">
<style>
.form-label {
    display: block;
    font-size: 13px;
    font-weight: 500;
    color: var(--text-secondary);
    margin-bottom: 6px;
}
.form-control, .form-select {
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
.form-control:focus, .form-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(79,110,247,0.1);
}
.form-control::placeholder { color: var(--text-muted); }
.dropzone-box {
    border: 2px dashed var(--border);
    border-radius: var(--radius-md);
    padding: 40px;
    text-align: center;
    background: var(--bg-base);
    color: var(--text-muted);
    min-height: 120px;
    transition: var(--transition);
}
.dropzone-box:hover {
    border-color: var(--primary-border);
    background: var(--primary-light);
}
.dropzone-box .dz-message { margin: 0; font-size: 14px; }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
<script>
function previewFeatured(event) {
    let reader = new FileReader();
    reader.onload = function () {
        let preview = document.getElementById('featuredPreview');
        preview.src = reader.result;
        preview.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}

Dropzone.autoDiscover = false;
let uploadedImages = [];

new Dropzone('#dropzone-product', {
    url: '{{ url("/admin/products/upload-image-temp") }}',
    paramName: 'file',
    addRemoveLinks: true,
    dictDefaultMessage: '{{ $isEdit ? "Drop new images here or click to upload" : "Drop gallery images here or click to upload" }}',
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    success: function (file, response) {
        if (response.path) {
            file.serverPath = response.path;
            uploadedImages.push(response.path);
            document.getElementById('uploaded_images').value = JSON.stringify(uploadedImages);
        }
    },
    removedfile: function (file) {
        if (file.serverPath) {
            uploadedImages = uploadedImages.filter(p => p !== file.serverPath);
            document.getElementById('uploaded_images').value = JSON.stringify(uploadedImages);
        }
        if (file.previewElement) file.previewElement.remove();
    },
    error: function (file, message) { console.error('Upload error:', message); }
});

@if($isEdit)
function deleteImage(id) {
    if (!confirm('Delete this image? This cannot be undone.')) return;

    fetch('{{ url("/admin/products/delete-image") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ id: id })
    })
    .then(res => {
        if (!res.ok) return res.text().then(t => { throw new Error('Server error ' + res.status + ': ' + t); });
        return res.json();
    })
    .then(data => {
        if (data.status) {
            let el = document.getElementById('img-wrap-' + id);
            if (el) el.remove();
            let container = document.getElementById('existing-images');
            let remaining = container.querySelectorAll('[id^="img-wrap-"]');
            let noMsg = document.getElementById('no-images-msg');
            if (remaining.length === 0 && !noMsg) {
                let p = document.createElement('p');
                p.id = 'no-images-msg';
                p.style.cssText = 'font-size:13px; color:var(--text-muted);';
                p.textContent = 'No gallery images yet.';
                container.appendChild(p);
            }
        } else {
            alert('Could not delete. Image may already be removed.');
        }
    })
    .catch(err => {
        console.error('deleteImage() failed:', err.message);
        alert('Delete failed: ' + err.message);
    });
}
@endif
</script>
@endpush

</x-admin.layout>