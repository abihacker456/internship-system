@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Reports & Export') }}</h1>
            <p class="text-muted mb-0">{{ __('Generate and download placement reports') }}</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>{{ __('Dashboard') }}
        </a>
    </div>

    <!-- Report Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-primary animate-fade-in stagger-1">
                <div class="card-body text-center p-5">
                    <div class="avatar avatar-xl mx-auto mb-4" style="background: var(--primary-bg); color: var(--primary);">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </div>
                    <h5 class="fw-semibold mb-2">{{ __('Placement Report (PDF)') }}</h5>
                    <p class="text-muted small mb-4">{{ __('Download all active placements as a formatted PDF report with student details, internship info, and supervisor assignments.') }}</p>
                    <a href="{{ route('admin.placements.export.pdf') }}" class="btn btn-primary">
                        <i class="bi bi-download me-1"></i>{{ __('Download PDF') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-success animate-fade-in stagger-2">
                <div class="card-body text-center p-5">
                    <div class="avatar avatar-xl mx-auto mb-4" style="background: var(--success-bg); color: var(--success);">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                    </div>
                    <h5 class="fw-semibold mb-2">{{ __('Placement Report (CSV)') }}</h5>
                    <p class="text-muted small mb-4">{{ __('Download all active placements as a CSV spreadsheet for further analysis and filtering in Excel or Google Sheets.') }}</p>
                    <a href="{{ route('admin.placements.export.excel') }}" class="btn btn-success">
                        <i class="bi bi-download me-1"></i>{{ __('Download CSV') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-info animate-fade-in stagger-3">
                <div class="card-body text-center p-5">
                    <div class="avatar avatar-xl mx-auto mb-4" style="background: var(--info-bg); color: var(--info);">
                        <i class="bi bi-bar-chart"></i>
                    </div>
                    <h5 class="fw-semibold mb-2">{{ __('Placement Statistics') }}</h5>
                    <p class="text-muted small mb-4">{{ __('View key placement metrics and analytics.') }}</p>
                    <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#statsModal">
                        <i class="bi bi-graph-up me-1"></i>{{ __('View Stats') }}
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-warning animate-fade-in stagger-4">
                <div class="card-body text-center p-5">
                    <div class="avatar avatar-xl mx-auto mb-4" style="background: var(--warning-bg); color: var(--warning);">
                        <i class="bi bi-person-check"></i>
                    </div>
                    <h5 class="fw-semibold mb-2">{{ __('Student Status') }}</h5>
                    <p class="text-muted small mb-4">{{ __('Overview of placed vs unplaced students.') }}</p>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#studentStatusModal">
                        <i class="bi bi-people me-1"></i>{{ __('View Details') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Summary -->
    <div class="row g-4 mb-5">
        <div class="col-lg-6">
            <div class="card animate-fade-in stagger-2">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>{{ __('Placement Overview') }}</h5>
                </div>
                <div class="card-body">
                    @php
                        $totalStudents = \App\Models\Student::count();
                        $placedStudents = \App\Models\Placement::where('status', 'active')->count();
                        $unplacedStudents = $totalStudents - $placedStudents;
                        $placementRate = $totalStudents > 0 ? round(($placedStudents / $totalStudents) * 100, 1) : 0;
                    @endphp
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="stat-card primary mb-0">
                                <div class="value">{{ $totalStudents }}</div>
                                <div class="label">{{ __('Total Students') }}</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-card success mb-0">
                                <div class="value">{{ $placedStudents }}</div>
                                <div class="label">{{ __('Placed') }}</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-card warning mb-0">
                                <div class="value">{{ $unplacedStudents }}</div>
                                <div class="label">{{ __('Unplaced') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-medium">{{ __('Placement Rate') }}</span>
                            <span class="fw-bold text-primary">{{ $placementRate }}%</span>
                        </div>
                        <div class="progress" style="height: 12px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $placementRate }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card animate-fade-in stagger-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-buildings me-2"></i>{{ __('Internships by Department') }}</h5>
                </div>
                <div class="card-body">
                    @php
                        $deptStats = \App\Models\Internship::select('department', \DB::raw('count(*) as count'))
                            ->groupBy('department')
                            ->orderByDesc('count')
                            ->get();
                        $maxDept = $deptStats->max('count') ?: 1;
                    @endphp
                    @if($deptStats->isEmpty())
                        <div class="empty-state py-4">
                            <i class="bi bi-buildings"></i>
                            <p class="small mb-0">{{ __('No internship data available') }}</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr><th>{{ __('Department') }}</th><th>{{ __('Internships') }}</th><th>{{ __('Visual') }}</th></tr>
                                </thead>
                                <tbody>
                                    @foreach($deptStats as $item)
                                        <tr>
                                            <td class="fw-medium">{{ $item->department }}</td>
                                            <td>{{ $item->count }}</td>
                                            <td>
                                                <div class="progress" style="height: 8px; width: 150px;">
                                                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ ($item->count / $maxDept) * 100 }}%"></div>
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

    <!-- Recent Placements -->
    <div class="card animate-fade-in stagger-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>{{ __('Latest Placements') }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.placements.export.pdf') }}" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf me-1"></i>{{ __('PDF') }}
                </a>
                <a href="{{ route('admin.placements.export.excel') }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i>{{ __('CSV') }}
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            @php
                $recentPlacements = \App\Models\Placement::with(['student.user', 'internship.company', 'supervisor'])
                    ->latest()
                    ->take(8)
                    ->get();
            @endphp

            @if($recentPlacements->isEmpty())
                <div class="empty-state py-5">
                    <i class="bi bi-briefcase"></i>
                    <h5>{{ __('No Placements Yet') }}</h5>
                    <p class="small mb-0">{{ __('Create a placement or run auto-placement to see it here.') }}</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('Student') }}</th>
                                <th>{{ __('Internship') }}</th>
                                <th>{{ __('Company') }}</th>
                                <th>{{ __('Supervisor') }}</th>
                                <th>{{ __('Start Date') }}</th>
                                <th>{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentPlacements as $placement)
                                <tr>
                                    <td>
                                        <div class="fw-medium">{{ $placement->student->user->name ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ $placement->student->student_no ?? '' }}</small>
                                    </td>
                                    <td>{{ $placement->internship->title ?? 'N/A' }}</td>
                                    <td>{{ $placement->internship->company->company_name ?? 'N/A' }}</td>
                                    <td>{{ $placement->supervisor->name ?? 'Unassigned' }}</td>
                                    <td>{{ $placement->start_date?->format('M d, Y') ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $placement->status === 'active' ? 'success' : ($placement->status === 'completed' ? 'info' : 'danger') }}">
                                            {{ __($placement->status) }}
                                        </span>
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

<!-- Statistics Modal -->
<div class="modal fade" id="statsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-bar-chart me-2"></i>{{ __('Detailed Placement Statistics') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4">
                    @php
                        $totalStudents = \App\Models\Student::count();
                        $totalCompanies = \App\Models\Company::count();
                        $totalInternships = \App\Models\Internship::count();
                        $totalApplications = \App\Models\Application::count();
                        $activePlacements = \App\Models\Placement::where('status', 'active')->count();
                        $completedPlacements = \App\Models\Placement::where('status', 'completed')->count();
                        $pendingApps = \App\Models\Application::where('status', 'pending')->count();
                        $acceptedApps = \App\Models\Application::where('status', 'accepted')->count();
                    @endphp

                    <div class="col-md-6">
                        <div class="stat-card primary h-100">
                            <div class="icon"><i class="bi bi-mortarboard"></i></div>
                            <div class="value">{{ $totalStudents }}</div>
                            <div class="label">{{ __('Total Students') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card success h-100">
                            <div class="icon"><i class="bi bi-buildings"></i></div>
                            <div class="value">{{ $totalCompanies }}</div>
                            <div class="label">{{ __('Total Companies') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card info h-100">
                            <div class="icon"><i class="bi bi-briefcase"></i></div>
                            <div class="value">{{ $totalInternships }}</div>
                            <div class="label">{{ __('Total Internships') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card warning h-100">
                            <div class="icon"><i class="bi bi-file-earmark-text"></i></div>
                            <div class="value">{{ $totalApplications }}</div>
                            <div class="label">{{ __('Total Applications') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card success h-100">
                            <div class="icon"><i class="bi bi-check-circle"></i></div>
                            <div class="value">{{ $activePlacements }}</div>
                            <div class="label">{{ __('Active Placements') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card info h-100">
                            <div class="icon"><i class="bi bi-archive"></i></div>
                            <div class="value">{{ $completedPlacements }}</div>
                            <div class="label">{{ __('Completed') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card warning h-100">
                            <div class="icon"><i class="bi bi-hourglass-split"></i></div>
                            <div class="value">{{ $pendingApps }}</div>
                            <div class="label">{{ __('Pending Applications') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card success h-100">
                            <div class="icon"><i class="bi bi-check-circle-fill"></i></div>
                            <div class="value">{{ $acceptedApps }}</div>
                            <div class="label">{{ __('Accepted') }}</div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <h6 class="fw-semibold mb-3">{{ __('Application Status Breakdown') }}</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr><th>{{ __('Status') }}</th><th>{{ __('Count') }}</th><th>{{ __('Percentage') }}</th></tr>
                        </thead>
                        <tbody>
                            @php
                                $statuses = \App\Models\Application::select('status', \DB::raw('count(*) as count'))
                                    ->groupBy('status')
                                    ->get()
                                    ->keyBy('status');
                                $total = $totalApplications;
                            @endphp
                            @foreach(['pending', 'shortlisted', 'accepted', 'rejected', 'withdrawn'] as $status)
                                @php
                                    $count = $statuses[$status]->count ?? 0;
                                    $pct = $total > 0 ? round(($count / $total) * 100, 1) : 0;
                                @endphp
                                <tr>
                                    <td><span class="badge badge-{{ match($status) { 'accepted' => 'success', 'rejected' => 'danger', 'shortlisted' => 'info', 'withdrawn' => 'secondary', default => 'warning' } }}">{{ __($status) }}</span></td>
                                    <td>{{ $count }}</td>
                                    <td>
                                        <div class="progress" style="height: 6px; width: 100px;">
                                            <div class="progress-bar" role="progressbar" style="width: {{ $pct }}%"></div>
                                        </div>
                                        {{ $pct }}%
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>

<!-- Student Status Modal -->
<div class="modal fade" id="studentStatusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-people me-2"></i>{{ __('Student Placement Status') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4 mb-4">
                    @php
                        $placed = \App\Models\Placement::where('status', 'active')->with('student.user', 'internship.company', 'supervisor')->get();
                        $unplaced = \App\Models\Student::whereDoesntHave('placement')->whereHas('user', fn($q) => $q->where('status', 'active'))->with('user')->get();
                    @endphp
                    <div class="col-md-6">
                        <div class="stat-card success h-100">
                            <div class="icon"><i class="bi bi-check-circle"></i></div>
                            <div class="value">{{ $placed->count() }}</div>
                            <div class="label">{{ __('Placed Students') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card warning h-100">
                            <div class="icon"><i class="bi bi-person-x"></i></div>
                            <div class="value">{{ $unplaced->count() }}</div>
                            <div class="label">{{ __('Unplaced Students') }}</div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <h6 class="fw-semibold mb-3"><i class="bi bi-check-circle text-success me-2"></i>{{ __('Placed Students') }} ({{ $placed->count() }})</h6>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="table-light sticky-top">
                                    <tr><th>{{ __('Student') }}</th><th>{{ __('Internship') }}</th><th>{{ __('Company') }}</th><th>{{ __('Start') }}</th></tr>
                                </thead>
                                <tbody>
                                    @foreach($placed as $p)
                                        <tr>
                                            <td>{{ $p->student->user->name }}</td>
                                            <td>{{ Str::limit($p->internship->title, 25) }}</td>
                                            <td>{{ Str::limit($p->internship->company->company_name, 20) }}</td>
                                            <td>{{ $p->start_date->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-semibold mb-3"><i class="bi bi-person-x text-warning me-2"></i>{{ __('Unplaced Students') }} ({{ $unplaced->count() }})</h6>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="table-light sticky-top">
                                    <tr><th>{{ __('Student') }}</th><th>{{ __('Department') }}</th><th>{{ __('GPA') }}</th><th>{{ __('Skills') }}</th></tr>
                                </thead>
                                <tbody>
                                    @foreach($unplaced as $s)
                                        <tr>
                                            <td>{{ $s->user->name }}</td>
                                            <td>{{ $s->department }}</td>
                                            <td>{{ $s->gpa ?? 'N/A' }}</td>
                                            <td>{{ $s->skills->count() }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">{{ __('Close') }}</button>
                <a href="{{ route('admin.placements.export.pdf') }}" class="btn btn-danger">{{ __('Export Placed (PDF)') }}</a>
            </div>
        </div>
    </div>
</div>
@endsection