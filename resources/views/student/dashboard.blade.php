@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Dashboard') }}</h1>
            <p class="text-muted mb-0">{{ __('Welcome back,') }} <strong>{{ auth()->user()->name }}</strong></p>
        </div>
        <div class="d-none d-md-flex">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 fs-6">{{ __(ucfirst(auth()->user()->role)) }}</span>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card primary animate-fade-in stagger-1">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Total Applications') }}</div>
                        <div class="value">{{ $applicationsCount ?? 0 }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-file-earmark-text"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card {{ $hasPlacement ? 'success' : 'warning' }} animate-fade-in stagger-2">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Active Placement') }}</div>
                        <div class="value">{{ $hasPlacement ? __('Yes') : __('No') }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-briefcase"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card info animate-fade-in stagger-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Logbook Entries') }}</div>
                        <div class="value">{{ $logbookCount ?? 0 }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-journal-text"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card {{ $profileComplete ? 'success' : 'danger' }} animate-fade-in stagger-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Profile Complete') }}</div>
                        <div class="value">{{ $profileComplete ? '100%' : __('Incomplete') }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-person-check"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recommended Internships -->
        <div class="col-lg-7">
            <div class="card h-100 animate-fade-in stagger-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-lightbulb me-2"></i>{{ __('Recommended for You') }}</h5>
                    <a href="{{ route('student.internships') }}" class="btn btn-sm btn-outline-primary">{{ __('View All') }}</a>
                </div>
                <div class="card-body p-0">
                    @if($recommended->isEmpty())
                        <div class="empty-state">
                            <i class="bi bi-graph-up"></i>
                            <h5>{{ __('No Recommendations Yet') }}</h5>
                            <p>{{ __('Complete your profile with skills, department, GPA, and preferred location to get personalized internship recommendations.') }}</p>
                            <a href="{{ route('student.profile') }}" class="btn btn-primary">{{ __('Complete Profile') }}</a>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($recommended as $index => $internship)
                                <a href="{{ route('student.internship.detail', $internship) }}" class="list-group-item list-group-item-action d-flex align-items-start gap-3 animate-fade-in stagger-{{ $index + 1 }}" style="animation-delay: {{ ($index * 0.1) + 0.3 }}s;">
                                    <div class="avatar avatar-sm flex-shrink-0" style="background: var(--primary-bg); color: var(--primary);">
                                        <i class="bi bi-briefcase"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1 fw-semibold">{{ $internship->title }}</h6>
                                                <p class="text-muted small mb-1">{{ $internship->company->company_name }} <i class="bi bi-geo-alt ms-2 me-1"></i>{{ $internship->location }}</p>
                                            </div>
                                            <span class="badge bg-success">{{ $internship->match_score }}% {{ __('Match') }}</span>
                                        </div>
                                        <div class="d-flex gap-3 text-muted small">
                                            <span><i class="bi bi-buildings me-1"></i>{{ $internship->department }}</span>
                                            <span><i class="bi bi-people me-1"></i>{{ $internship->slots }} slots</span>
                                            <span><i class="bi bi-calendar me-1"></i>{{ $internship->start_date->format('M d') }}</span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Applications -->
        <div class="col-lg-5">
            <div class="card h-100 animate-fade-in stagger-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>{{ __('Recent Applications') }}</h5>
                    <a href="{{ route('student.applications') }}" class="btn btn-sm btn-outline-primary">{{ __('View All') }}</a>
                </div>
                <div class="card-body p-0">
                    @if($recentApplications->isEmpty())
                        <div class="empty-state py-5">
                            <i class="bi bi-inbox"></i>
                            <h5>{{ __('No Applications Yet') }}</h5>
                            <p>{{ __('Start applying to internships to see your applications here.') }}</p>
                            <a href="{{ route('student.internships') }}" class="btn btn-primary">{{ __('Browse Internships') }}</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('Internship') }}</th>
                                        <th>{{ __('Company') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Date') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentApplications as $index => $app)
                                        <tr class="animate-fade-in stagger-{{ $index + 1 }}" style="animation-delay: {{ ($index * 0.1) + 0.4 }}s;">
                                            <td data-label="Internship">
                                                <div class="fw-medium">{{ $app->internship->title }}</div>
                                                <small class="text-muted">{{ $app->internship->department }}</small>
                                            </td>
                                            <td data-label="Company">{{ $app->internship->company->company_name }}</td>
                                            <td data-label="Status">
                                                @php
                                                    $badgeClass = match($app->status) {
                                                        'accepted' => 'success',
                                                        'rejected' => 'danger',
                                                        'shortlisted' => 'info',
                                                        'withdrawn' => 'secondary',
                                                        default => 'warning',
                                                    };
                                                @endphp
                                                <span class="badge badge-{{ $badgeClass }}">{{ __($app->status) }}</span>
                                            </td>
                                            <td data-label="Date">{{ $app->created_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    @if(!$profileComplete)
    <div class="row g-4 mt-5 animate-fade-in stagger-5">
        <div class="col-12">
            <div class="card border-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar avatar-md" style="background: #fef3c7; color: var(--warning);"><i class="bi bi-exclamation-triangle"></i></div>
                            <div>
                                <h5 class="mb-1">{{ __('Complete Your Profile') }}</h5>
                                <p class="text-muted mb-0">{{ __('Add your skills, department, GPA, and CV to unlock personalized recommendations and apply to internships.') }}</p>
                            </div>
                        </div>
                        <a href="{{ route('student.profile') }}" class="btn btn-warning">{{ __('Complete Now') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection