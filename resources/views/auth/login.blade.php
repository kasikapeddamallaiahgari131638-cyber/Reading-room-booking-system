<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; align-items: center;
               background: linear-gradient(135deg, #0b2a5b, #1f5fbf); }
        .login-card { max-width: 420px; width: 100%; border: 0; border-radius: 1rem; }
        .btn-primary { background: #163d7a; border-color: #163d7a; }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center">
    <div class="card login-card shadow-lg">
        <div class="card-body p-4 p-md-5">
            <h1 class="h4 text-center mb-1" style="color:#0b2a5b">{{ config('app.name') }}</h1>
            <p class="text-center text-muted mb-4">Administrator login</p>

            @if (session('success'))
                <div class="alert alert-success py-2">{{ session('success') }}</div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" novalidate>
                @csrf
                <x-input name="email" label="Email" type="email" :value="old('email')" required autofocus />
                <x-input name="password" label="Password" type="password" required />

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>

                <button type="submit" class="btn btn-primary w-100">Sign in</button>
            </form>

            @if (app()->environment('local'))
                <p class="small text-muted text-center mt-4 mb-0">
                    Demo: <code>admin@readingroom.test</code> / <code>Admin@12345</code>
                </p>
            @endif
        </div>
    </div>
</div>
</body>
</html>
