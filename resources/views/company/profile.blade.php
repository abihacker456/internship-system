@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Company Profile') }}</h1>
            <p class="text-muted mb-0">{{ __('Manage your company information') }}</p>
        </div>
        <a href="{{ route('company.dashboard') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>{{ __('Dashboard') }}
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card animate-fade-in stagger-1">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-buildings me-2"></i>{{ __('Company Information') }}</h5>
                    @php
                        $statusClass = match(auth()->user()->status) {
                            'active' => 'success',
                            'pending' => 'warning',
                            'suspended' => 'danger',
                            default => 'secondary',
                        };
                    @endphp
                    <span class="badge badge-{{ $statusClass }}">{{ __(auth()->user()->status) }}</span>
                </div>
                <div class="card-body">
                    @if(auth()->user()->status === 'pending')
                        <div class="alert alert-warning border-0 mb-4">
                            <i class="bi bi-hourglass-split me-2"></i>
                            <strong>{{ __('Account Pending Approval') }}</strong> - Your company account is awaiting admin approval. You can update your profile, but cannot post internships until approved.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('company.profile.update') }}" id="companyProfileForm">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="company_name" class="form-label">{{ __('Company Name') }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-buildings"></i></span>
                                    <input type="text" id="company_name" name="company_name" class="form-control" value="{{ auth()->user()->company->company_name ?? old('company_name') }}" required placeholder="{{ __('Acme Corporation') }}">
                                </div>
                                @error('company_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="location" class="form-label">{{ __('Location') }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                    <input type="text" id="location" name="location" class="form-control" value="{{ auth()->user()->company->location ?? old('location') }}" required placeholder="{{ __('San Francisco, CA') }}">
                                </div>
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="description" class="form-label">{{ __('Company Description') }}</label>
                                <textarea id="description" name="description" class="form-control" rows="4" placeholder="{{ __('Tell students about your company, culture, and what makes you a great place to intern...') }}">{{ auth()->user()->company->description ?? old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex gap-3 justify-content-end">
                            <a href="{{ route('company.dashboard') }}" class="btn btn-ghost btn-lg">{{ __('Cancel') }}</a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save me-2"></i>{{ __('Save Changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card animate-fade-in stagger-2">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-shield-check me-2"></i>{{ __('Account Status') }}</h5>
                </div>
                <div class="card-body text-center">
                    @php
                        $status = auth()->user()->status;
                        $statusConfig = [
                            'active' => ['icon' => 'bi-check-circle-fill', 'color' => 'success', 'title' => 'Active', 'desc' => 'Your account is fully approved and active.'],
                            'pending' => ['icon' => 'bi-hourglass-split', 'color' => 'warning', 'title' => 'Pending Approval', 'desc' => 'An admin will review your account soon.'],
                            'suspended' => ['icon' => 'bi-x-circle-fill', 'color' => 'danger', 'title' => 'Suspended', 'desc' => 'Contact support for assistance.'],
                        ];
                        $config = $statusConfig[$status] ?? $statusConfig['pending'];
                    @endphp

                    <div class="avatar avatar-xl mx-auto mb-3" style="background: var(--{{ $config['color'] }}-bg); color: var(--{{ $config['color'] }});">
                        <i class="bi {{ $config['icon'] }}"></i>
                    </div>

                    <h5 class="fw-semibold">{{ $config['title'] }}</h5>
                    <p class="text-muted small mb-0">{{ $config['desc'] }}</p>
                </div>
            </div>

            <div class="card mt-4 animate-fade-in stagger-3">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>{{ __('Quick Stats') }}</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <span class="text-muted">{{ __('Internships Posted') }}</span>
                        <strong>{{ auth()->user()->company->internships->count() }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <span class="text-muted">{{ __('Active Internships') }}</span>
                        <strong>{{ auth()->user()->company->internships->where('status', 'open')->count() }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <span class="text-muted">{{ __('Total Applications') }}</span>
                        <strong>{{ auth()->user()->company->internships->sum('applications_count') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">{{ __('Account Created') }}</span>
                        <strong>{{ auth()->user()->created_at->format('M d, Y') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection