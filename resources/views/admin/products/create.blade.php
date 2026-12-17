@extends('layouts.admin')

@section('title', 'Add New Product')
@section('page_title', 'Add New Automobile Product')
@section('page_subtitle', 'Upload photos & videos, write 3 card description points, and set price & available quantity')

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
                            <label class="form-label fw-bold small">Product Headline / Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="e.g. Volvo B9R Coolant Water Pump Assembly" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Part SKU / Code</label>
                            <input type="text" name="sku" value="{{ old('sku') }}" class="form-control" placeholder="e.g. DA-VLV-901">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Category *</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Select Category --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Price (₹ INR) *</label>
                            <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" class="form-control" placeholder="e.g. 14500" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Available Quantity *</label>
                            <input type="number" min="0" step="1" name="stock_quantity" value="{{ old('stock_quantity', 10) }}" class="form-control" placeholder="e.g. 15" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Vehicle Compatibility (Optional)</label>
                            <input type="text" name="vehicle_compatibility" value="{{ old('vehicle_compatibility') }}" class="form-control" placeholder="e.g. Volvo Bus B7R / B9R / B11R & All Multi-Brand Vehicles">
                        </div>

                        <!-- 3 DESCRIPTION POINTS FOR COMPACT PRODUCT CARD -->
                        <div class="col-12">
                            <div class="p-3 rounded-4 border bg-light">
                                <div class="fw-bold small text-primary mb-2">
                                    <i class="fa-solid fa-list-check text-danger me-1"></i>Card Description Points (3 Points Displayed Under Card Headline) *
                                </div>
                                <div class="row g-2">
                                    <div class="col-12">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text fw-bold bg-white">1</span>
                                            <input type="text" name="description_point_1" value="{{ old('description_point_1') }}" maxlength="160" class="form-control" placeholder="Point 1: e.g. Genuine OEM Volvo B9R / B11R fitment" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text fw-bold bg-white">2</span>
                                            <input type="text" name="description_point_2" value="{{ old('description_point_2') }}" maxlength="160" class="form-control" placeholder="Point 2: e.g. Heavy-duty corrosion-resistant impeller" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text fw-bold bg-white">3</span>
                                            <input type="text" name="description_point_3" value="{{ old('description_point_3') }}" maxlength="160" class="form-control" placeholder="Point 3: e.g. Retail & Wholesale ready with GST bill" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small">Short Summary (Optional — auto-created from 3 points if left blank)</label>
                            <textarea name="short_description" rows="2" class="form-control" placeholder="Optional summary for product detail page & search...">{{ old('short_description') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Full Product Details & Specifications *</label>
                            <textarea name="details" rows="5" class="form-control" placeholder="Enter complete specifications, technical features, warranty, and fitment notes..." required>{{ old('details') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- MULTI-IMAGE UPLOAD SECTION (MINIMUM 5 IMAGES) -->
                <div class="admin-card p-4 mb-4">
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

                <!-- PRODUCT VIDEOS UPLOAD SECTION (OPTIONAL) -->
                <div class="admin-card p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <div>
                            <h2 class="h6 text-primary mb-0">
                                <i class="fa-solid fa-video text-danger me-2"></i>Product Videos (Optional — Playable on Card & Detail Page)
                            </h2>
                            <div class="small text-muted">Upload 1 or more product/parts demonstration videos (MP4, WEBM, MOV, M4V — max 50 MB each).</div>
                        </div>
                        <span id="videoCountBadge" class="badge bg-secondary rounded-pill px-3 py-2">
                            0 Videos Selected
                        </span>
                    </div>

                    <div id="videoDropzone" class="upload-dropzone mb-3" style="border-color: #DC2626; background: linear-gradient(135deg, #FEF2F2, #F8FAFC);">
                        <i class="fa-solid fa-film fs-1 text-danger mb-2"></i>
                        <div class="fw-bold text-dark">Drag & drop product videos here, or click to browse</div>
                        <div class="small text-muted mt-1">Videos uploaded here will appear directly on the parts card and product detail page.</div>
                        <input type="file" id="productVideosInput" name="videos[]" accept="video/mp4,video/webm,video/quicktime,video/x-m4v,video/ogg" multiple class="d-none">
                        <button type="button" id="browseVideosBtn" class="btn btn-danger btn-sm rounded-pill px-4 mt-3 fw-semibold">
                            <i class="fa-solid fa-video me-1"></i>Choose Videos
                        </button>
                    </div>

                    <div id="videoPreviewGrid" class="row g-3"></div>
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
                        <strong>Card Preview:</strong> Each parts card shows the Image/Video, Headline, 3 Description Points, Available Quantity, and Price.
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
    // --- IMAGES UPLOADER ---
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

    // --- VIDEOS UPLOADER ---
    const videoInput = document.getElementById('productVideosInput');
    const videoDropzone = document.getElementById('videoDropzone');
    const browseVideosBtn = document.getElementById('browseVideosBtn');
    const videoPreviewGrid = document.getElementById('videoPreviewGrid');
    const videoCountBadge = document.getElementById('videoCountBadge');
    let selectedVideos = [];

    function syncVideoFiles() {
        const dt = new DataTransfer();
        selectedVideos.forEach(file => dt.items.add(file));
        videoInput.files = dt.files;
    }

    function renderVideoPreviews() {
        videoPreviewGrid.innerHTML = '';
        videoCountBadge.className = selectedVideos.length
            ? 'badge bg-success rounded-pill px-3 py-2'
            : 'badge bg-secondary rounded-pill px-3 py-2';
        videoCountBadge.textContent = `${selectedVideos.length} Video${selectedVideos.length === 1 ? '' : 's'} Selected`;

        selectedVideos.forEach((file, index) => {
            const col = document.createElement('div');
            col.className = 'col-md-6';
            const url = URL.createObjectURL(file);

            col.innerHTML = `
                <div class="border rounded-4 overflow-hidden bg-white shadow-sm p-2">
                    <video src="${url}" controls preload="metadata" class="w-100 rounded-3" style="height: 160px; object-fit: cover; background: #000;"></video>
                    <div class="d-flex justify-content-between align-items-center mt-2 px-1">
                        <span class="small fw-semibold text-truncate" style="max-width: 75%;">${file.name}</span>
                        <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 rounded-pill remove-vid-btn" data-idx="${index}">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>
            `;
            videoPreviewGrid.appendChild(col);
        });

        videoPreviewGrid.querySelectorAll('.remove-vid-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const idx = parseInt(btn.dataset.idx, 10);
                selectedVideos.splice(idx, 1);
                syncVideoFiles();
                renderVideoPreviews();
            });
        });
    }

    function addVideoFiles(fileList) {
        const allowedExt = ['mp4', 'webm', 'mov', 'm4v', 'ogg', 'ogv'];
        Array.from(fileList).forEach(file => {
            const ext = (file.name.split('.').pop() || '').toLowerCase();
            if (!allowedExt.includes(ext) && !file.type.startsWith('video/')) {
                alert(`"${file.name}" is not a supported video format (MP4, WEBM, MOV, M4V, OGG).`);
                return;
            }
            if (file.size > 50 * 1024 * 1024) {
                alert(`"${file.name}" exceeds the 50 MB video size limit.`);
                return;
            }
            selectedVideos.push(file);
        });
        syncVideoFiles();
        renderVideoPreviews();
    }

    browseVideosBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        videoInput.click();
    });
    videoDropzone.addEventListener('click', () => videoInput.click());
    videoInput.addEventListener('change', (e) => {
        if (e.target.files.length) addVideoFiles(e.target.files);
    });
    videoDropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        videoDropzone.classList.add('dragover');
    });
    videoDropzone.addEventListener('dragleave', () => videoDropzone.classList.remove('dragover'));
    videoDropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        videoDropzone.classList.remove('dragover');
        if (e.dataTransfer.files.length) addVideoFiles(e.dataTransfer.files);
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
