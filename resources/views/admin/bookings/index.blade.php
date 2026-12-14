@extends('layouts.admin')

@section('title', 'Booking Management')
@section('page_title', 'Bookings & Product Enquiries')
@section('page_subtitle', 'Track customer bookings, search by Booking ID/phone, and update booking status')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <form action="{{ route('admin.bookings.index') }}" method="GET" class="d-flex flex-wrap gap-2 align-items-center">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width:240px;" placeholder="Search ID, customer, phone, product...">
                <select name="status" class="form-select form-select-sm" style="width:155px;">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">Search</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Booking ID</th>
                        <th>Customer</th>
                        <th>Product & Qty</th>
                        <th>Preferred Date</th>
                        <th>Quick Status Update</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>
                                <div class="fw-bold text-primary">{{ $booking->booking_code }}</div>
                                <div class="text-muted" style="font-size:0.75rem;">{{ $booking->created_at->format('d M Y, h:i A') }}</div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $booking->customer_name }}</div>
                                <div class="text-muted">{{ $booking->phone }} • {{ $booking->email }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ Str::limit($booking->product_name, 38) }}</div>
                                <div class="text-muted" style="font-size:0.76rem;">
                                    Qty: {{ $booking->quantity }}
                                    @if($booking->product_price) • ₹{{ number_format((float)$booking->product_price, 0) }} @endif
                                </div>
                            </td>
                            <td>{{ $booking->booking_date ? $booking->booking_date->format('d M Y') : 'Flexible' }}</td>
                            <td>
                                <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="d-flex gap-1 align-items-center">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" style="width:128px;">
                                        @foreach($statuses as $st)
                                            <option value="{{ $st }}" {{ $booking->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="Save Status">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-outline-info rounded-pill" title="View Details">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete booking {{ $booking->booking_code }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">No bookings found matching your criteria.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">{{ $bookings->links() }}</div>
        @endif
    </div>
@endsection
