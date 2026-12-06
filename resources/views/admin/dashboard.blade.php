@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Admin Dashboard') }}</h1>
            <p class="text-muted mb-0">{{ __('System overview and analytics') }}</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card primary animate-fade-in stagger-1">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Total Students') }}</div>
                        <div class="value">{{ $stats['total_students'] }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-mortarboard"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card success animate-fade-in stagger-2">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Total Companies') }}</div>
                        <div class="value">{{ $stats['total_companies'] }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-buildings"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card warning animate-fade-in stagger-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Pending Approval') }}</div>
                        <div class="value">{{ $stats['pending_companies'] }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-hourglass-split"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card info animate-fade-in stagger-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Active Internships') }}</div>
                        <div class="value">{{ $stats['active_internships'] }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-briefcase"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card secondary animate-fade-in stagger-1">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Total Applications') }}</div>
                        <div class="value">{{ $stats['total_applications'] }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-file-earmark-text"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card success animate-fade-in stagger-2">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Placed Students') }}</div>
                        <div class="value">{{ $stats['placed_students'] }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-check-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card warning animate-fade-in stagger-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Unplaced Students') }}</div>
                        <div class="value">{{ $stats['unplaced_students'] }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-person-x"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card info animate-fade-in stagger-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Placement Rate') }}</div>
                        <div class="value">
                            @php
                                $rate = $stats['total_students'] > 0 ? round(($stats['placed_students'] / $stats['total_students']) * 100, 1) : 0;
                                echo $rate . '%';
                            @endphp
                        </div>
                    </div>
                    <div class="icon"><i class="bi bi-graph-up"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row g-4 mb-5">
        <div class="col-lg-6">
            <div class="card animate-fade-in stagger-2">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>{{ __('Applications per Company (Top 10)') }}</h5>
                </div>
                <div class="card-body">
                    @if($applicationsPerCompany->isEmpty())
                        <div class="empty-state py-4">
                            <i class="bi bi-bar-chart"></i>
                            <p class="small mb-0">{{ __('No data available') }}</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr><th>{{ __('Company') }}</th><th>{{ __('Applications') }}</th><th>{{ __('Visual') }}</th></tr>
                                </thead>
                                <tbody>
                                    @php($maxApps = $applicationsPerCompany->max('applications') ?: 1)
                                    @foreach($applicationsPerCompany as $item)
                                        <tr>
                                            <td class="fw-medium">{{ Str::limit($item['name'], 30) }}</td>
                                            <td>{{ $item['applications'] }}</td>
                                            <td>
                                                <div class="progress" style="height: 8px; width: 150px;">
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ ($item['applications'] / $maxApps) * 100 }}%"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card animate-fade-in stagger-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>{{ __('Internships per Department') }}</h5>
                </div>
                <div class="card-body">
                    @if($internshipsPerDept->isEmpty())
                        <div class="empty-state py-4">
                            <i class="bi bi-pie-chart"></i>
                            <p class="small mb-0">{{ __('No data available') }}</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr><th>{{ __('Department') }}</th><th>{{ __('Count') }}</th><th>{{ __('Visual') }}</th></tr>
                                </thead>
                                <tbody>
                                    @php($maxDept = $internshipsPerDept->max('count') ?: 1)
                                    @foreach($internshipsPerDept as $item)
                                        <tr>
                                            <td class="fw-medium">{{ $item->department }}</td>
                                            <td>{{ $item->count }}</td>
                                            <td>
                                                <div class="progress" style="height: 8px; width: 150px;">
                                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ ($item->count / $maxDept) * 100 }}%"></div>
                                                </div>
                                            </td>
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

    <!-- Recent Activity -->
    <div class="card animate-fade-in stagger-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>{{ __('Recent Application Activity') }}</h5>
        </div>
        <div class="card-body p-0">
            @if($recentActivity->isEmpty())
                <div class="empty-state py-4">
                    <i class="bi bi-clock-history"></i>
                    <p class="small mb-0">{{ __('No recent activity') }}</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('Student') }}</th>
                                <th>{{ __('Internship') }}</th>
                                <th>{{ __('Company') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Match') }}</th>
                                <th>{{ __('Date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentActivity as $app)
                                <tr>
                                    <td>
                                        <div class="fw-medium">{{ $app->student->user->name }}</div>
                                        <small class="text-muted">{{ $app->student->student_no }}</small>
                                    </td>
                                    <td>{{ $app->internship->title }}</td>
                                    <td>{{ $app->internship->company->company_name }}</td>
                                    <td>
                                        <span class="badge badge-{{ $app->badge_class }}">{{ __($app->status) }}</span>
                                    </td>
                                    <td><span class="badge badge-success">{{ $app->match_score }}%</span></td>
                                    <td>{{ $app->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mt-5 animate-fade-in stagger-5">
        <div class="col-md-3">
            <div class="card border-primary h-100">
                <div class="card-body text-center p-4">
                    <div class="avatar avatar-lg mx-auto mb-3" style="background: var(--primary-bg); color: var(--primary);"><i class="bi bi-person-plus"></i></div>
                    <h6 class="fw-semibold">{{ __('Manage Companies') }}</h6>
                    <p class="text-muted small mb-3">{{ __('Approve/reject company registrations') }}</p>
                    <a href="{{ route('admin.companies') }}" class="btn btn-primary btn-sm">{{ __('Go') }}</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-success h-100">
                <div class="card-body text-center p-4">
                    <div class="avatar avatar-lg mx-auto mb-3" style="background: var(--success-bg); color: var(--success);"><i class="bi bi-briefcase"></i></div>
                    <h6 class="fw-semibold">{{ __('Manage Placements') }}</h6>
                    <p class="text-muted small mb-3">{{ __('Create manual or auto placements') }}</p>
                    <a href="{{ route('admin.placements') }}" class="btn btn-success btn-sm">{{ __('Go') }}</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-info h-100">
                <div class="card-body text-center p-4">
                    <div class="avatar avatar-lg mx-auto mb-3" style="background: var(--info-bg); color: var(--info);"><i class="bi bi-megaphone"></i></div>
                    <h6 class="fw-semibold">{{ __('Announcements') }}</h6>
                    <p class="text-muted small mb-3">{{ __('Post system-wide announcements') }}</p>
                    <a href="{{ route('admin.announcements') }}" class="btn btn-info btn-sm">{{ __('Go') }}</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-warning h-100">
                <div class="card-body text-center p-4">
                    <div class="avatar avatar-lg mx-auto mb-3" style="background: var(--warning-bg); color: var(--warning);"><i class="bi bi-file-earmark-bar-graph"></i></div>
                    <h6 class="fw-semibold">{{ __('Reports & Export') }}</h6>
                    <p class="text-muted small mb-3">{{ __('Download placement reports') }}</p>
                    <a href="{{ route('admin.reports') }}" class="btn btn-warning btn-sm">{{ __('Go') }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection