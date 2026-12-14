@extends('layouts.admin')

@section('title', 'Add Hero Banner')
@section('page_title', 'Add Hero Banner Slide')
@section('page_subtitle', 'Upload a new widescreen banner image for the homepage slider')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="admin-card p-4">
                @if($errors->any())
                    <div class="alert alert-danger small rounded-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif
                <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    <div class="col-md-8">
                        <label class="form-label fw-bold small">Banner Heading *</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-control" placeholder="Discover Your Perfect Automobile" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Top Badge Text</label>
                        <input type="text" name="badge_text" value="{{ old('badge_text', 'GENUINE AUTO PARTS') }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Subtitle</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle') }}" class="form-control" placeholder="Explore Our Premium Automobile Collection">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Primary Button Label</label>
                        <input type="text" name="primary_button_text" value="{{ old('primary_button_text', 'Explore Products') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Primary Button URL</label>
                        <input type="text" name="primary_button_url" value="{{ old('primary_button_url', '/products') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Secondary Button Label</label>
                        <input type="text" name="secondary_button_text" value="{{ old('secondary_button_text', 'Contact Us') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Secondary Button URL</label>
                        <input type="text" name="secondary_button_url" value="{{ old('secondary_button_url', '/contact') }}" class="form-control">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-bold small">Banner Background Image (16:9 Recommended) *</label>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="form-control">
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="banActive" checked>
                            <label class="form-check-label small fw-semibold" for="banActive">Active on Homepage</label>
                        </div>
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary fw-bold px-4 rounded-3">Save Banner</button>
                        <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary rounded-3">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
