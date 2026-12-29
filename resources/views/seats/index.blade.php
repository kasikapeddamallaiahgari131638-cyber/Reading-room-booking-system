@extends('layouts.app')

@section('title', 'Seats')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0">Seats</h1>
        <a href="{{ route('seats.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Seat</a>
    </div>

    <form action="{{ route('seats.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-md-6 col-lg-4">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search by seat number">
        </div>
        <div class="col-auto">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Search</button>
            @if ($search !== '')
                <a href="{{ route('seats.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="card"><div class="card-body p-0">
        @if ($seats->isEmpty())
            <x-empty-state title="No seats found"
                :message="$search !== '' ? 'Try a different seat number.' : 'Add your first seat to get started.'" />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr><th>#</th><th>Seat</th><th>Type</th><th>Status</th><th>Notes</th><th>Bookings</th><th class="text-end">Actions</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($seats as $seat)
                            <tr>
                                <td>{{ $seats->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $seat->seat_number }}</td>
                                <td>{{ $seat->type_label }}</td>
                                <td><x-status-badge :status="$seat->status" /></td>
                                <td>{{ \Illuminate\Support\Str::limit($seat->notes, 40) ?: '-' }}</td>
                                <td>{{ $seat->bookings_count }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('seats.edit', $seat) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit</a>
                                    <x-delete-form :action="route('seats.destroy', $seat)"
                                        :message="'Delete seat '.$seat->seat_number.'? This cannot be undone.'" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div></div>

    <div class="mt-3">{{ $seats->links() }}</div>
@endsection
