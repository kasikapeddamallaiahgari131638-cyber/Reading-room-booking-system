@extends('layouts.app')

@section('title', 'Edit Seat')

@section('content')
    <h1 class="h3 mb-3">Edit Seat</h1>
    <div class="card"><div class="card-body">
        <form action="{{ route('seats.update', $seat) }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            @include('seats._form', ['seat' => $seat])
        </form>
    </div></div>
@endsection
