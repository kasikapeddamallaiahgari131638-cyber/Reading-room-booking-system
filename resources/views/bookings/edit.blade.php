@extends('layouts.app')

@section('title', 'Edit Booking')

@section('content')
    <h1 class="h3 mb-3">Edit Booking</h1>
    <div class="card"><div class="card-body">
        <form action="{{ route('bookings.update', $booking) }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            @include('bookings._form', ['booking' => $booking])
        </form>
    </div></div>
@endsection
