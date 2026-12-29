{{-- Shared by bookings/create and bookings/edit. $booking is null when creating. --}}
@php
    // Build "Name (email)" labels for the dropdowns.
    $userOptions = $users->mapWithKeys(fn ($u) => [$u->id => $u->name.' ('.$u->email.')'])->all();
    $seatOptions = $seats->mapWithKeys(fn ($s) => [$s->id => $s->seat_number.' - '.$s->type_label.($s->status === 'inactive' ? ' (inactive)' : '')])->all();
@endphp

<div class="row">
    <div class="col-md-6">
        <x-select name="user_id" label="User" :options="$userOptions" :selected="$booking?->user_id"
                  placeholder="-- Select user --" required />
    </div>
    <div class="col-md-6">
        <x-select name="seat_id" label="Seat" :options="$seatOptions" :selected="$booking?->seat_id"
                  placeholder="-- Select seat --" required />
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <x-input name="booking_date" label="Booking date" type="date"
                 :value="$booking?->booking_date->format('Y-m-d')" required />
    </div>
    <div class="col-md-4">
        <x-input name="start_time" label="Start time" type="time" :value="$booking?->start_input" required />
    </div>
    <div class="col-md-4">
        <x-input name="end_time" label="End time" type="time" :value="$booking?->end_input" required />
    </div>
</div>

<x-select name="status" label="Status" :options="\App\Models\Booking::STATUSES"
          :selected="$booking?->status ?? 'pending'" required />

<x-input name="purpose" label="Purpose" :value="$booking?->purpose" maxlength="255"
         placeholder="e.g. Exam revision (optional)" />

<button type="submit" class="btn btn-primary">{{ $booking ? 'Update Booking' : 'Create Booking' }}</button>
<a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary">Cancel</a>
