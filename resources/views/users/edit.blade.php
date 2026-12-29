@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <h1 class="h3 mb-3">Edit User</h1>
    <div class="card"><div class="card-body">
        <form action="{{ route('users.update', $user) }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            @include('users._form', ['user' => $user])
        </form>
    </div></div>
@endsection
