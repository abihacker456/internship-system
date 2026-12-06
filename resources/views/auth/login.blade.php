@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-5 col-md-7">
        <div class="card shadow-lg animate-fade-in">
            <div class="card-header bg-transparent border-0 pt-4 pb-0 text-center">
                <div class="avatar avatar-xl mx-auto mb-3" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);">
                    <i class="bi bi-mortarboard"></i>
                </div>
                <h2 class="fw-bold mb-1">{{ __('Welcome Back') }}</h2>
                <p class="text-muted mb-0">{{ __('Sign in to your account') }}</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="form-label">{{ __('Email Address') }}</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="you@example.com">
                        </div>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">{{ __('Password') }}</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password" placeholder="{{ __('Enter your password') }}">
                        </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4 d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">{{ __('Remember me') }}</label>
                        </div>
                        <span class="text-muted small" title="{{ __('Ask your internship coordinator') }}">{{ __('Forgot password? Contact admin') }}</span>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>{{ __('Sign In') }}
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted mb-0">{{ __("Don't have an account?") }} <a href="{{ route('register') }}" class="fw-semibold">{{ __('Create one') }}</a></p>
                </div>
            </div>
        </div>

        <div class="text-center mt-4 text-muted small">
            <p class="mb-1"><strong>{{ __('Demo Credentials:') }}</strong></p>
            <p class="mb-0">
                <code class="bg-light px-2 py-1 rounded">student1@test.com</code> / <code class="bg-light px-2 py-1 rounded">password</code>
            </p>
        </div>
    </div>
</div>
@endsection