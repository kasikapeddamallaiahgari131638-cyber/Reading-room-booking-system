<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | {{ config('app.name') }}</title>

    {{-- Bootstrap 5 + Bootstrap Icons from a CDN (internet connection needed) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root { --rr-navy: #0b2a5b; --rr-navy-light: #163d7a; }
        body { background: #f4f6fb; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
        .navbar-rr { background: var(--rr-navy); }
        .sidebar .nav-link { color: #34495e; border-radius: .5rem; padding: .6rem .9rem; }
        .sidebar .nav-link:hover { background: #e4eaf6; }
        .sidebar .nav-link.active { background: var(--rr-navy); color: #fff; }
        .card { border: 0; box-shadow: 0 2px 10px rgba(11, 42, 91, .08); border-radius: .75rem; }
        .stat-icon { width: 52px; height: 52px; border-radius: 12px; display: flex; align-items: center;
                     justify-content: center; font-size: 1.5rem; color: #fff; }
        .table thead th { background: #eef2fa; color: var(--rr-navy); border-bottom: 0; white-space: nowrap; }
        .btn-primary { background: var(--rr-navy-light); border-color: var(--rr-navy-light); }
        .btn-primary:hover { background: var(--rr-navy); border-color: var(--rr-navy); }
    </style>
</head>
<body>

{{-- Dark blue top navigation bar --}}
<nav class="navbar navbar-dark navbar-rr px-3">
    <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">
        <i class="bi bi-book-half me-2"></i>{{ config('app.name') }}
    </a>
    <div class="d-flex align-items-center text-white">
        <span class="me-3 d-none d-sm-inline"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
        </form>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        {{-- Sidebar (becomes a horizontal menu on small screens) --}}
        <aside class="col-md-3 col-lg-2 py-3 sidebar">
            <nav class="nav flex-md-column flex-row flex-wrap gap-1">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="bi bi-people me-2"></i>Users</a>
                <a class="nav-link {{ request()->routeIs('seats.*') ? 'active' : '' }}" href="{{ route('seats.index') }}">
                    <i class="bi bi-grid-3x3-gap me-2"></i>Seats</a>
                <a class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}" href="{{ route('bookings.index') }}">
                    <i class="bi bi-calendar-check me-2"></i>Bookings</a>
            </nav>
        </aside>

        <main class="col-md-9 col-lg-10 py-3 px-md-4">
            {{-- Success / error messages stored in the session by the controllers --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Please fix the following:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Any form with a data-confirm attribute asks for confirmation before it is submitted.
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
</script>
</body>
</html>
