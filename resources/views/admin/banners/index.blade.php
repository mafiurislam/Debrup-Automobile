@extends('layouts.admin')

@section('title', 'Hero Banners')
@section('page_title', 'Homepage Hero Banners')
@section('page_subtitle', 'Manage full-width homepage slider banners and call-to-action buttons')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="h6 mb-0 text-primary"><i class="fa-solid fa-panorama text-warning me-2"></i>Hero Banner Slides</h2>
            <a href="{{ route('admin.banners.create') }}" class="btn btn-warning fw-bold rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-plus me-1"></i>Add Banner Slide
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th style="width:120px;">Preview</th>
                        <th>Title & Subtitle</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($banners as $banner)
                        <tr>
                            <td><img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="rounded-3 border" style="width:105px;height:60px;object-fit:cover;"></td>
                            <td>
                                <div class="fw-bold text-primary">{{ $banner->title }}</div>
                                <div class="text-muted">{{ Str::limit($banner->subtitle, 80) }}</div>
                            </td>
                            <td>{{ $banner->sort_order }}</td>
                            <td><span class="badge {{ $banner->is_active ? 'bg-success' : 'bg-secondary' }} rounded-pill">{{ $banner->is_active ? 'Active' : 'Hidden' }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fa-solid fa-pen"></i></a>
                                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this banner slide?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">No banners added yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
