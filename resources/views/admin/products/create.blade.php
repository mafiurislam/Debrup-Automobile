@extends('layouts.admin')

@section('title', 'Add New Product')
@section('page_title', 'Add New Automobile Product')
@section('page_subtitle', 'Upload minimum 5 high-quality product photos and select your main featured image')

@section('content')
    @if($errors->any())
        <div class="alert alert-danger rounded-4 border-0 shadow-sm">
            <div class="fw-bold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i>Please fix the following issues:</div>
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="createProductForm" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <!-- Left Column: Product Information -->
            <div class="col-lg-8">
                <div class="admin-card p-4 mb-4">
                    <h2 class="h6 text-primary mb-3 pb-2 border-bottom">
                        <i class="fa-solid fa-circle-info text-warning me-2"></i>Product Information
                    </h2>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold small">Product Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="e.g. Volvo B9R Coolant Water Pump Assembly" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Part SKU / Code</label>
                            <input type="text" name="sku" value="{{ old('sku') }}" class="form-control" placeholder="e.g. DA-VLV-901">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Category *</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Select Category --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Amount / Price (₹ INR) *</label>
                            <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" class="form-control" placeholder="e.g. 14500" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Vehicle Compatibility (Optional)</label>
                            <input type="text" name="vehicle_compatibility" value="{{ old('vehicle_compatibility') }}" class="form-control" placeholder="e.g. Volvo Bus B7R / B9R / B11R & All Multi-Brand Vehicles">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Short Description *</label>
                            <textarea name="short_description" rows="2" class="form-control" placeholder="Brief summary displayed on product cards..." required>{{ old('short_description') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Full Product Details & Specifications *</label>
                            <textarea name="details" rows="6" class="form-control" placeholder="Enter complete specifications, technical features, warranty, and fitment notes..." required>{{ old('details') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- MULTI-IMAGE UPLOAD SECTION (MINIMUM 5 IMAGES) -->
                <div class="admin-card p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <div>
                            <h2 class="h6 text-primary mb-0">
                                <i class="fa-solid fa-images text-warning me-2"></i>Product Images (Minimum 5 Required) *
                            </h2>
                            <div class="small text-muted">Upload 5 or more images (JPG, PNG, WEBP — max 5 MB each). Click any preview to set it as the Main Featured Image.</div>
                        </div>
                        <span id="imageCountBadge" class="badge bg-danger rounded-pill px-3 py-2">
                            0 / 5 Minimum Selected
                        </span>
                    </div>

                    <div id="uploadDropzone" class="upload-dropzone mb-3">
                        <i class="fa-solid fa-cloud-arrow-up fs-1 text-primary mb-2"></i>
                        <div class="fw-bold text-primary">Drag & drop 5+ automobile photos here, or click to browse</div>
                        <div class="small text-muted mt-1">You can select multiple files at once or add more images in batches before saving.</div>
                        <input type="file" id="productImagesInput" name="images[]" accept="image/jpeg,image/png,image/webp" multiple class="d-none">
                        <button type="button" id="browseImagesBtn" class="btn btn-primary btn-sm rounded-pill px-4 mt-3 fw-semibold">
                            <i class="fa-solid fa-folder-open me-1"></i>Choose Images
                        </button>
                    </div>

                    <input type="hidden" name="featured_index" id="featuredIndexInput" value="0">

                    <div id="imagePreviewGrid" class="row g-3"></div>
                </div>
            </div>

            <!-- Right Column: Status & Publishing -->
            <div class="col-lg-4">
                <div class="admin-card p-4 sticky-top" style="top: 90px;">
                    <h2 class="h6 text-primary mb-3 pb-2 border-bottom">
                        <i class="fa-solid fa-sliders text-info me-2"></i>Visibility & Flags
                    </h2>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Product Status *</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Visible on Website)</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive (Hidden Draft)</option>
                        </select>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeaturedCheck" {{ old('is_featured') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold small" for="isFeaturedCheck">
                            <i class="fa-solid fa-star text-warning me-1"></i>Show in Featured Products
                        </label>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="is_popular" value="1" id="isPopularCheck" {{ old('is_popular') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold small" for="isPopularCheck">
                            <i class="fa-solid fa-fire text-danger me-1"></i>Show in Popular Products
                        </label>
                    </div>

                    <div class="alert alert-info small rounded-3">
                        <i class="fa-solid fa-shield-check me-1"></i>
                        <strong>Requirement:</strong> Every new product requires at least <strong>5 photos</strong>. All photos are saved safely inside Laravel public storage and linked in SQLite.
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" id="submitProductBtn" class="btn btn-warning fw-bold py-2 rounded-3 shadow-sm">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Save Product
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-3">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('productImagesInput');
    const dropzone = document.getElementById('uploadDropzone');
    const browseBtn = document.getElementById('browseImagesBtn');
    const previewGrid = document.getElementById('imagePreviewGrid');
    const countBadge = document.getElementById('imageCountBadge');
    const featuredInput = document.getElementById('featuredIndexInput');
    const form = document.getElementById('createProductForm');

    let selectedFiles = [];
    let featuredIndex = 0;

    function syncInputFiles() {
        const dt = new DataTransfer();
        selectedFiles.forEach(file => dt.items.add(file));
        fileInput.files = dt.files;
    }

    function updateBadge() {
        const total = selectedFiles.length;
        if (total >= 5) {
            countBadge.className = 'badge bg-success rounded-pill px-3 py-2';
            countBadge.textContent = `${total} Images Selected (Ready!)`;
        } else {
            countBadge.className = 'badge bg-danger rounded-pill px-3 py-2';
            countBadge.textContent = `${total} / 5 Minimum Selected`;
        }
    }

    function renderPreviews() {
        previewGrid.innerHTML = '';
        if (featuredIndex >= selectedFiles.length) featuredIndex = 0;
        featuredInput.value = featuredIndex;

        selectedFiles.forEach((file, index) => {
            const col = document.createElement('div');
            col.className = 'col-md-4 col-sm-6';

            const url = URL.createObjectURL(file);
            const isFeat = index === featuredIndex;

            col.innerHTML = `
                <div class="preview-image-card ${isFeat ? 'is-featured' : ''}">
                    <img src="${url}" alt="Preview ${index + 1}">
                    <div class="p-2 d-flex justify-content-between align-items-center gap-1 bg-white">
                        <button type="button" class="btn btn-xs ${isFeat ? 'btn-warning text-dark fw-bold' : 'btn-outline-primary'} btn-sm py-0 px-2 rounded-pill set-featured-btn" data-idx="${index}">
                            <i class="fa-solid fa-star me-1"></i>${isFeat ? 'Main Image' : 'Set Main'}
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 rounded-pill remove-img-btn" data-idx="${index}" title="Remove">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>
            `;
            previewGrid.appendChild(col);
        });

        previewGrid.querySelectorAll('.set-featured-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                featuredIndex = parseInt(btn.dataset.idx, 10);
                renderPreviews();
            });
        });

        previewGrid.querySelectorAll('.remove-img-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const idx = parseInt(btn.dataset.idx, 10);
                selectedFiles.splice(idx, 1);
                if (featuredIndex === idx) featuredIndex = 0;
                else if (featuredIndex > idx) featuredIndex--;
                syncInputFiles();
                updateBadge();
                renderPreviews();
            });
        });
    }

    function addFiles(fileList) {
        const allowed = ['image/jpeg', 'image/png', 'image/webp'];
        Array.from(fileList).forEach(file => {
            if (!allowed.includes(file.type)) {
                alert(`"${file.name}" is not a valid JPG, PNG, or WEBP image.`);
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                alert(`"${file.name}" exceeds the 5 MB file size limit.`);
                return;
            }
            selectedFiles.push(file);
        });
        syncInputFiles();
        updateBadge();
        renderPreviews();
    }

    browseBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        fileInput.click();
    });

    dropzone.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length) {
            addFiles(e.target.files);
        }
    });

    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('dragover');
    });
    dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));
    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('dragover');
        if (e.dataTransfer.files.length) addFiles(e.dataTransfer.files);
    });

    form.addEventListener('submit', function (e) {
        if (selectedFiles.length < 5) {
            e.preventDefault();
            alert(`Please upload at least 5 product images. Currently selected: ${selectedFiles.length}.`);
        }
    });
});
</script>
@endpush
