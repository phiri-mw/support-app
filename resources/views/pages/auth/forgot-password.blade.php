<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password - {{ config('app.name', 'Support Desk') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <a href="{{ route('home') }}" class="text-decoration-none text-dark h4 fw-bold">
                        <i class="bi bi-headset text-primary me-1"></i> Support Desk
                    </a>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h5 mb-2 text-center">Forgot Password</h2>
                        <p class="text-muted small text-center mb-3">
                            Enter your email address and we will send you a password reset link.
                        </p>

                        @if(session('status'))
                            <div class="alert alert-success small">{{ session('status') }}</div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" id="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Send Reset Link</button>
                            </div>
                        </form>
                    </div>
                </div>

                <p class="text-center small text-muted mt-3">
                    Remembered your password? <a href="{{ route('login') }}">Back to Log In</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
