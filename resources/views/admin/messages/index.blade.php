@extends('layouts.admin')

@section('title', 'Contact Enquiries')
@section('page_title', 'Contact Form Enquiries')
@section('page_subtitle', 'Messages submitted via the homepage and Contact Us page')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="h6 mb-0 text-primary"><i class="fa-solid fa-envelope-open-text text-info me-2"></i>Customer Messages</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Status</th>
                        <th>Sender</th>
                        <th>Subject & Message</th>
                        <th>Received</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $msg)
                        <tr class="{{ !$msg->is_read ? 'table-primary bg-opacity-10' : '' }}">
                            <td>
                                <span class="badge {{ $msg->is_read ? 'bg-secondary' : 'bg-primary' }} rounded-pill">
                                    {{ $msg->is_read ? 'Read' : 'New' }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $msg->name }}</div>
                                <div class="text-muted">{{ $msg->phone }} • {{ $msg->email }}</div>
                            </td>
                            <td style="max-width:420px;">
                                <div class="fw-semibold text-primary">{{ $msg->subject }}</div>
                                <div class="text-muted">{{ $msg->message }}</div>
                            </td>
                            <td>{{ $msg->created_at->format('d M Y, h:i A') }}</td>
                            <td class="text-end text-nowrap">
                                @if(!$msg->is_read)
                                    <form action="{{ route('admin.messages.read', $msg) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success rounded-pill" title="Mark as Read">
                                            <i class="fa-solid fa-check"></i>
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this message?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-5 text-muted">No contact messages received yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($messages->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">{{ $messages->links() }}</div>
        @endif
    </div>
@endsection
