@extends('layouts.app')

@section('title', 'New Booking')

@section('content')
    <h1 class="h3 mb-3">New Booking</h1>
    <div class="card"><div class="card-body">
        <form action="{{ route('bookings.store') }}" method="POST" novalidate>
            @csrf
            @include('bookings._form', ['booking' => null])
        </form>
    </div></div>
@endsection
