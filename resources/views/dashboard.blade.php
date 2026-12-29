@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="h3 mb-4">Dashboard</h1>

    {{-- Statistic cards --}}
    <div class="row g-3 mb-4">
        @foreach ([
            ['Total Users',    $stats['users'],        'bi-people',         'bg-primary', 'users.index'],
            ['Total Seats',    $stats['seats'],        'bi-grid-3x3-gap',   'bg-info',    'seats.index'],
            ['Active Seats',   $stats['active_seats'], 'bi-check-circle',   'bg-success', 'seats.index'],
            ['Total Bookings', $stats['bookings'],     'bi-calendar-check', 'bg-warning', 'bookings.index'],
        ] as [$label, $value, $icon, $color, $link])
            <div class="col-sm-6 col-xl-3">
                <a href="{{ route($link) }}" class="text-decoration-none text-dark">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon {{ $color }} me-3"><i class="bi {{ $icon }}"></i></div>
                            <div>
                                <div class="text-muted small">{{ $label }}</div>
                                <div class="fs-3 fw-semibold">{{ $value }}</div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- Recent bookings --}}
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">Recent Bookings</h2>
            <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-primary">View all</a>
        </div>
        <div class="card-body p-0">
            @if ($recentBookings->isEmpty())
                <x-empty-state title="No bookings yet" message="Create the first booking to see it here.">
                    <a href="{{ route('bookings.create') }}" class="btn btn-primary">New Booking</a>
                </x-empty-state>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr><th>User</th><th>Seat</th><th>Date</th><th>Time</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($recentBookings as $booking)
                                <tr>
                                    <td>{{ $booking->user->name }}</td>
                                    <td>{{ $booking->seat->seat_number }}</td>
                                    <td>{{ $booking->booking_date->format('d M Y') }}</td>
                                    <td>{{ $booking->time_range }}</td>
                                    <td><x-status-badge :status="$booking->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
