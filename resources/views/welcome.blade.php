<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Support Desk') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="bi bi-headset me-1"></i> Support Desk
            </a>
            <div class="ms-auto d-flex gap-2">
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Log in</a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
                @endif
            </div>
        </div>
    </nav>

    <main class="container my-auto py-5">
        <div class="row justify-content-center text-center">
            <div class="col-lg-7">
                <h1 class="display-5 fw-bold mb-3">Need Assistance? We’re Here to Help.</h1>
                <p class="lead text-muted mb-4">
                    Submit a support ticket to the right department, attach screenshots or documents, and track real-time updates until your issue is resolved.
                </p>

                <div class="d-flex justify-content-center gap-3">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">Create an Account</a>
                    @endif
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg px-4">Sign In to Track Tickets</a>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white border-top py-3 text-center text-muted small">
        <div class="container">
            &copy; {{ date('Y') }} {{ config('app.name', 'Support Desk') }}. All rights reserved.
        </div>
    </footer>
</body>
</html>
