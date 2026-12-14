@extends('layouts.admin')

@section('title', 'Upload Gallery Photo')
@section('page_title', 'Add Gallery Photo')
@section('page_subtitle', 'Publish a new photo to the homepage and gallery showcase')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="admin-card p-4">
                @if($errors->any())
                    <div class="alert alert-danger small rounded-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif
                <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    <div class="col-md-8">
                        <label class="form-label fw-bold small">Photo Title *</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Category Tag</label>
                        <input type="text" name="category_label" value="{{ old('category_label', 'Volvo Parts') }}" class="form-control" placeholder="e.g. Workshop, Volvo Fleet">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-bold small">Upload Photo *</label>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Caption</label>
                        <textarea name="caption" rows="3" class="form-control">{{ old('caption') }}</textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="galActive" checked>
                            <label class="form-check-label small fw-semibold" for="galActive">Active (Show in Public Gallery)</label>
                        </div>
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary fw-bold px-4 rounded-3">Upload Photo</button>
                        <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary rounded-3">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
