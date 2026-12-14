@extends('layouts.admin')

@section('title', 'Edit Product — ' . $product->name)
@section('page_title', 'Edit Automobile Product')
@section('page_subtitle', 'Update details, replace/remove photos, upload additional images, and choose the featured image')

@section('content')
    @if($errors->any())
        <div class="alert alert-danger rounded-4 border-0 shadow-sm">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="admin-card p-4 mb-4">
                    <h2 class="h6 text-primary mb-3 pb-2 border-bottom">
                        <i class="fa-solid fa-pen-to-square text-warning me-2"></i>Product Details
                    </h2>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold small">Product Name *</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Part SKU</label>
                            <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Category *</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Amount / Price (₹ INR) *</label>
                            <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Vehicle Compatibility</label>
                            <input type="text" name="vehicle_compatibility" value="{{ old('vehicle_compatibility', $product->vehicle_compatibility) }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Short Description *</label>
                            <textarea name="short_description" rows="2" class="form-control" required>{{ old('short_description', $product->short_description) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Full Product Details *</label>
                            <textarea name="details" rows="6" class="form-control" required>{{ old('details', $product->details) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- EXISTING IMAGES MANAGEMENT -->
                <div class="admin-card p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div>
                            <h2 class="h6 text-primary mb-0">
                                <i class="fa-solid fa-images text-warning me-2"></i>Existing Product Photos ({{ $product->images->count() }})
                            </h2>
                            <div class="small text-muted">Choose the Main Featured Image, replace individual images, or mark images for removal (min 5 total images required).</div>
                        </div>
                    </div>

                    <div class="row g-3">
                        @foreach($product->images as $img)
                            <div class="col-md-4 col-sm-6">
                                <div class="preview-image-card {{ $img->is_featured ? 'is-featured' : '' }} p-2">
                                    <img src="{{ $img->image_url }}" alt="Product photo" class="rounded-3 mb-2">
                                    <div class="form-check small mb-2">
                                        <input class="form-check-input" type="radio" name="featured_image_id" value="{{ $img->id }}" id="feat_{{ $img->id }}" {{ $img->is_featured ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold text-primary" for="feat_{{ $img->id }}">
                                            <i class="fa-solid fa-star text-warning me-1"></i>Main Image
                                        </label>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size:0.72rem;">Replace this image:</label>
                                        <input type="file" name="replace_images[{{ $img->id }}]" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm">
                                    </div>
                                    <div class="form-check small">
                                        <input class="form-check-input" type="checkbox" name="delete_images[]" value="{{ $img->id }}" id="del_{{ $img->id }}">
                                        <label class="form-check-label text-danger fw-semibold" for="del_{{ $img->id }}">
                                            <i class="fa-solid fa-trash me-1"></i>Remove Photo
                                        </label>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- ADD MORE IMAGES -->
                <div class="admin-card p-4">
                    <h2 class="h6 text-primary mb-2">
                        <i class="fa-solid fa-cloud-arrow-up text-info me-2"></i>Upload Additional Images (Optional)
                    </h2>
                    <p class="small text-muted mb-3">Select one or more new photos to append to this product's gallery.</p>
                    <input type="file" id="editNewImages" name="new_images[]" accept="image/jpeg,image/png,image/webp" multiple class="form-control mb-3">
                    <div id="editNewPreviewGrid" class="row g-2"></div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="admin-card p-4 sticky-top" style="top:90px;">
                    <h2 class="h6 text-primary mb-3 pb-2 border-bottom">Publishing Settings</h2>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="editFeat" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="editFeat">Featured Product</label>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="is_popular" value="1" id="editPop" {{ old('is_popular', $product->is_popular) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="editPop">Popular Product</label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary fw-bold py-2 rounded-3">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Update Product
                        </button>
                        <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="btn btn-outline-info rounded-3">
                            <i class="fa-solid fa-eye me-1"></i>Preview Live Page
                        </a>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-3">Back to Products</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
document.getElementById('editNewImages')?.addEventListener('change', function (e) {
    const grid = document.getElementById('editNewPreviewGrid');
    grid.innerHTML = '';
    Array.from(e.target.files).forEach(file => {
        const col = document.createElement('div');
        col.className = 'col-4 col-md-3';
        col.innerHTML = `<img src="${URL.createObjectURL(file)}" class="img-fluid rounded-3 border" style="height:90px;width:100%;object-fit:cover;">`;
        grid.appendChild(col);
    });
});
</script>
@endpush
