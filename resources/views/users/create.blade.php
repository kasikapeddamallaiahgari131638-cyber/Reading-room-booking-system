@extends('layouts.app')

@section('title', 'Add User')

@section('content')
    <h1 class="h3 mb-3">Add User</h1>
    <div class="card"><div class="card-body">
        <form action="{{ route('users.store') }}" method="POST" novalidate>
            @csrf
            @include('users._form', ['user' => null])
        </form>
    </div></div>
@endsection
