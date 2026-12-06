@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-lg animate-fade-in">
            <div class="card-header bg-transparent border-0 pt-4 pb-0 text-center">
                <div class="avatar avatar-xl mx-auto mb-3" style="background: linear-gradient(135deg, var(--success) 0%, #059669 100%);">
                    <i class="bi bi-person-plus"></i>
                </div>
                <h2 class="fw-bold mb-1">{{ __('Create Account') }}</h2>
                <p class="text-muted mb-0">{{ __('Join the internship matching platform') }}</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('register') }}" id="registerForm">
                    @csrf

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label">{{ __('Full Name') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="{{ __('John Doe') }}">
                            </div>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">{{ __('Email Address') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autocomplete="email" placeholder="you@university.edu">
                            </div>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password" placeholder="{{ __('Min. 8 characters') }}">
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required autocomplete="new-password" placeholder="{{ __('Confirm password') }}">
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="role" class="form-label">{{ __('I want to register as') }}</label>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="role" id="role_student" value="student" {{ old('role') === 'student' ? 'checked' : '' }} required>
                                    <label class="form-check-label w-100 p-3 border rounded text-center h-100 cursor-pointer d-flex flex-column align-items-center justify-content-center" for="role_student">
                                        <i class="bi bi-mortarboard display-6 text-primary"></i>
                                        <span class="fw-medium mt-2">{{ __('Student') }}</span>
                                        <small class="text-muted">{{ __('Looking for internships') }}</small>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="role" id="role_company" value="company" {{ old('role') === 'company' ? 'checked' : '' }}>
                                    <label class="form-check-label w-100 p-3 border rounded text-center h-100 cursor-pointer d-flex flex-column align-items-center justify-content-center" for="role_company">
                                        <i class="bi bi-buildings display-6 text-success"></i>
                                        <span class="fw-medium mt-2">{{ __('Company') }}</span>
                                        <small class="text-muted">{{ __('Offering internships') }}</small>
                                    </label>
                                </div>
                            </div>
                        </div>
                        @error('role')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> {{ __('Company accounts require admin approval before access.') }}</div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 btn-lg">
                        <i class="bi bi-check-circle me-2"></i>{{ __('Create Account') }}
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted mb-0">{{ __('Already have an account?') }} <a href="{{ route('login') }}" class="fw-semibold">{{ __('Sign in') }}</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.form-check-input[type="radio"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.form-check-label').forEach(label => {
            label.classList.remove('border-primary', 'bg-primary-bg');
        });
        if (this.checked) {
            this.nextElementSibling.classList.add('border-primary', 'bg-primary-bg');
        }
    });
});
</script>
@endpush