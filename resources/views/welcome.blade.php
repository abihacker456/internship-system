@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <!-- Hero Section -->
        <div class="text-center py-5 mb-5 animate-fade-in">
            <div class="avatar avatar-xl mx-auto mb-4" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);">
                <i class="bi bi-mortarboard"></i>
            </div>
            <h1 class="display-4 fw-bold mb-3">{{ __('Internship Matching System') }}</h1>
            <p class="lead text-muted mb-4 max-w-2xl mx-auto">
                Connecting students with companies through intelligent matching. 
                Find your perfect internship or discover talented candidates.
            </p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">
                    <i class="bi bi-person-plus me-2"></i>{{ __('Get Started Free') }}
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-4">
                    <i class="bi bi-box-arrow-in-right me-2"></i>{{ __('Sign In') }}
                </a>
            </div>
        </div>

        <!-- Features -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm animate-fade-in stagger-1">
                    <div class="card-body text-center p-4">
                        <div class="avatar avatar-lg mx-auto mb-3" style="background: var(--primary-bg); color: var(--primary);">
                            <i class="bi bi-lightbulb"></i>
                        </div>
                        <h5 class="fw-semibold">{{ __('Smart Matching') }}</h5>
                        <p class="text-muted small">{{ __('A transparent weighted-scoring algorithm matches students to internships based on skills, department, GPA, location, and availability.') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm animate-fade-in stagger-2">
                    <div class="card-body text-center p-4">
                        <div class="avatar avatar-lg mx-auto mb-3" style="background: var(--success-bg); color: var(--success);">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h5 class="fw-semibold">{{ __('Real-time Analytics') }}</h5>
                        <p class="text-muted small">{{ __('Comprehensive dashboards for admins, companies, and supervisors with placement rates, application trends, and exportable reports.') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm animate-fade-in stagger-3">
                    <div class="card-body text-center p-4">
                        <div class="avatar avatar-lg mx-auto mb-3" style="background: var(--info-bg); color: var(--info);">
                            <i class="bi bi-journal-text"></i>
                        </div>
                        <h5 class="fw-semibold">{{ __('Complete Workflow') }}</h5>
                        <p class="text-muted small">{{ __('From application to placement, logbook tracking, evaluations, and reporting - all in one platform.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Role Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card h-100 border-primary animate-fade-in stagger-1">
                    <div class="card-body text-center p-4">
                        <div class="avatar avatar-lg mx-auto mb-3" style="background: var(--primary-bg); color: var(--primary);">
                            <i class="bi bi-mortarboard"></i>
                        </div>
                        <h5 class="fw-semibold">{{ __('Students') }}</h5>
                        <p class="text-muted small mb-3">{{ __('Browse internships, get personalized recommendations, apply with one click, track applications, and maintain weekly logbooks.') }}</p>
                        <ul class="list-unstyled small text-muted">
                            <li><i class="bi bi-check text-success me-1"></i>{{ __('Smart recommendations') }}</li>
                            <li><i class="bi bi-check text-success me-1"></i>{{ __('Application tracking') }}</li>
                            <li><i class="bi bi-check text-success me-1"></i>{{ __('Weekly logbook') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 border-success animate-fade-in stagger-2">
                    <div class="card-body text-center p-4">
                        <div class="avatar avatar-lg mx-auto mb-3" style="background: var(--success-bg); color: var(--success);">
                            <i class="bi bi-buildings"></i>
                        </div>
                        <h5 class="fw-semibold">{{ __('Companies') }}</h5>
                        <p class="text-muted small mb-3">{{ __('Post internships, review ranked applicants, manage multiple positions, and evaluate interns.') }}</p>
                        <ul class="list-unstyled small text-muted">
                            <li><i class="bi bi-check text-success me-1"></i>{{ __('Post & manage internships') }}</li>
                            <li><i class="bi bi-check text-success me-1"></i>{{ __('Ranked applicants') }}</li>
                            <li><i class="bi bi-check text-success me-1"></i>{{ __('Evaluation tools') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 border-danger animate-fade-in stagger-3">
                    <div class="card-body text-center p-4">
                        <div class="avatar avatar-lg mx-auto mb-3" style="background: var(--danger-bg); color: var(--danger);">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5 class="fw-semibold">{{ __('Admins') }}</h5>
                        <p class="text-muted small mb-3">{{ __('Approve companies, manage users, create placements, run auto-matching, generate reports.') }}</p>
                        <ul class="list-unstyled small text-muted">
                            <li><i class="bi bi-check text-success me-1"></i>{{ __('Company approval') }}</li>
                            <li><i class="bi bi-check text-success me-1"></i>{{ __('Auto placement') }}</li>
                            <li><i class="bi bi-check text-success me-1"></i>{{ __('PDF/CSV export') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 border-info animate-fade-in stagger-4">
                    <div class="card-body text-center p-4">
                        <div class="avatar avatar-lg mx-auto mb-3" style="background: var(--info-bg); color: var(--info);">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <h5 class="fw-semibold">{{ __('Supervisors') }}</h5>
                        <p class="text-muted small mb-3">{{ __('Review student logbooks, provide feedback, grade evaluations, track progress.') }}</p>
                        <ul class="list-unstyled small text-muted">
                            <li><i class="bi bi-check text-success me-1"></i>{{ __('Logbook review') }}</li>
                            <li><i class="bi bi-check text-success me-1"></i>{{ __('Evaluations') }}</li>
                            <li><i class="bi bi-check text-success me-1"></i>{{ __('Progress tracking') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Demo Credentials -->
        <div class="card border-0 bg-light animate-fade-in stagger-5">
            <div class="card-body p-4">
                <h5 class="fw-semibold mb-3"><i class="bi bi-key me-2"></i>{{ __('Demo Credentials') }}</h5>
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="p-3 bg-white rounded border">
                            <strong class="d-block text-primary">{{ __('Admin') }}</strong>
                            <code class="small">admin@test.com</code>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-white rounded border">
                            <strong class="d-block text-success">{{ __('Student') }}</strong>
                            <code class="small">student1@test.com</code>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-white rounded border">
                            <strong class="d-block text-info">{{ __('Company') }}</strong>
                            <code class="small">company1@test.com</code>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-white rounded border">
                            <strong class="d-block text-warning">{{ __('Supervisor') }}</strong>
                            <code class="small">supervisor1@test.com</code>
                        </div>
                    </div>
                </div>
                <p class="text-muted small mt-3 mb-0"><i class="bi bi-info-circle me-1"></i>{{ __('All demo passwords are:') }} <code>password</code></p>
            </div>
        </div>
    </div>
</div>
@endsection