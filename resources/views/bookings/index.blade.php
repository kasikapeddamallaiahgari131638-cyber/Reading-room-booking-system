@extends('layouts.app')

@section('title', 'Bookings')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0">Bookings</h1>
        <a href="{{ route('bookings.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Booking</a>
    </div>

    {{-- Search + filters --}}
    <form action="{{ route('bookings.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ $search }}" class="form-control"
                   placeholder="Search by user name or seat number">
        </div>
        <div class="col-md-3 col-lg-2">
            <input type="date" name="date" value="{{ $date }}" class="form-control" aria-label="Filter by date">
        </div>
        <div class="col-md-3 col-lg-2">
            <select name="status" class="form-select" aria-label="Filter by status">
                <option value="">All statuses</option>
                @foreach (\App\Models\Booking::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel"></i> Filter</button>
            @if ($search !== '' || $date || $status)
                <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="card"><div class="card-body p-0">
        @if ($bookings->isEmpty())
            <x-empty-state title="No bookings found"
                :message="($search !== '' || $date || $status) ? 'Try changing or resetting the filters.' : 'Create the first booking to get started.'" />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr><th>#</th><th>User</th><th>Seat</th><th>Date</th><th>Time</th><th>Status</th><th>Purpose</th><th class="text-end">Actions</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td>{{ $bookings->firstItem() + $loop->index }}</td>
                                <td>{{ $booking->user->name }}</td>
                                <td>{{ $booking->seat->seat_number }}</td>
                                <td>{{ $booking->booking_date->format('d M Y') }}</td>
                                <td class="text-nowrap">{{ $booking->time_range }}</td>
                                <td><x-status-badge :status="$booking->status" /></td>
                                <td>{{ \Illuminate\Support\Str::limit($booking->purpose, 30) ?: '-' }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('bookings.edit', $booking) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit</a>

                                    @if ($booking->isCancellable())
                                        <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="d-inline"
                                              data-confirm="Cancel this booking? The seat will become free for that time.">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-warning">
                                                <i class="bi bi-x-circle"></i> Cancel</button>
                                        </form>
                                    @endif

                                    <x-delete-form :action="route('bookings.destroy', $booking)"
                                        message="Permanently delete this booking? This cannot be undone." />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div></div>

    <div class="mt-3">{{ $bookings->links() }}</div>
@endsection
