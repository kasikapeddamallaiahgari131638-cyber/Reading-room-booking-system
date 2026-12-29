@extends('layouts.app')

@section('title', 'Users')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0">Users</h1>
        <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add User</a>
    </div>

    {{-- Search --}}
    <form action="{{ route('users.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-md-6 col-lg-4">
            <input type="text" name="q" value="{{ $search }}" class="form-control"
                   placeholder="Search by name, email or phone">
        </div>
        <div class="col-auto">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Search</button>
            @if ($search !== '')
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="card"><div class="card-body p-0">
        @if ($users->isEmpty())
            <x-empty-state title="No users found"
                :message="$search !== '' ? 'Try a different search term.' : 'Add your first user to get started.'" />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Bookings</th><th class="text-end">Actions</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $users->firstItem() + $loop->index }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?: '-' }}</td>
                                <td><x-status-badge :status="$user->role" /></td>
                                <td>{{ $user->bookings_count }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit</a>
                                    <x-delete-form :action="route('users.destroy', $user)"
                                        :message="'Delete user '.$user->name.'? This cannot be undone.'" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div></div>

    <div class="mt-3">{{ $users->links() }}</div>
@endsection
