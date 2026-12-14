@extends('layouts.admin')

@section('title', 'Photo Gallery Manager')
@section('page_title', 'Photo Gallery Management')
@section('page_subtitle', 'Upload and organize automobile, showroom, and spare parts showcase photos')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="h6 mb-0 text-primary"><i class="fa-solid fa-images text-warning me-2"></i>Gallery Photos</h2>
            <a href="{{ route('admin.galleries.create') }}" class="btn btn-warning fw-bold rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-plus me-1"></i>Upload Gallery Photo
            </a>
        </div>
        <div class="p-4">
            <div class="row g-3">
                @forelse($galleries as $item)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="border rounded-4 overflow-hidden bg-white shadow-sm h-100 d-flex flex-column">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" style="height:170px;width:100%;object-fit:cover;">
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge bg-info-subtle text-info rounded-pill">{{ $item->category_label ?: 'Showcase' }}</span>
                                    <span class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }} rounded-pill">{{ $item->is_active ? 'Active' : 'Hidden' }}</span>
                                </div>
                                <div class="fw-bold small text-primary mb-1">{{ $item->title }}</div>
                                <p class="text-muted mb-3" style="font-size:0.76rem;">{{ Str::limit($item->caption, 65) }}</p>
                                <div class="mt-auto d-flex gap-2">
                                    <a href="{{ route('admin.galleries.edit', $item) }}" class="btn btn-sm btn-outline-primary rounded-pill flex-fill">Edit</a>
                                    <form action="{{ route('admin.galleries.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this photo?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5 text-muted">No gallery photos uploaded yet.</div>
                @endforelse
            </div>
            @if($galleries->hasPages())
                <div class="mt-4 d-flex justify-content-center">{{ $galleries->links() }}</div>
            @endif
        </div>
    </div>
@endsection
