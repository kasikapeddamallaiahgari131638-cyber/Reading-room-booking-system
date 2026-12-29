@extends('layouts.app')

@section('title', 'Add Seat')

@section('content')
    <h1 class="h3 mb-3">Add Seat</h1>
    <div class="card"><div class="card-body">
        <form action="{{ route('seats.store') }}" method="POST" novalidate>
            @csrf
            @include('seats._form', ['seat' => null])
        </form>
    </div></div>
@endsection
