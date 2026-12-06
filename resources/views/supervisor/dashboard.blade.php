@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Supervisor Dashboard') }}</h1>
            <p class="text-muted mb-0">{{ __('Welcome,') }} <strong>{{ auth()->user()->name }}</strong></p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card primary animate-fade-in stagger-1">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Assigned Students') }}</div>
                        <div class="value">{{ $assignedStudents ?? 0 }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card success animate-fade-in stagger-2">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Pending Logbooks') }}</div>
                        <div class="value">{{ $pendingLogbooks ?? 0 }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-journal-text"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card warning animate-fade-in stagger-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Completed Reviews') }}</div>
                        <div class="value">{{ $completedReviews ?? 0 }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-check-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card info animate-fade-in stagger-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Overdue Logbooks') }}</div>
                        <div class="value">{{ $overdueLogbooks ?? 0 }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-exclamation-triangle"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Students Table -->
    <div class="card animate-fade-in stagger-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-people me-2"></i>{{ __('Your Assigned Students') }}</h5>
            <a href="{{ route('supervisor.students') }}" class="btn btn-sm btn-outline-primary">{{ __('View All') }}</a>
        </div>
        <div class="card-body p-0">
            @if($students->isEmpty())
                <div class="empty-state py-5">
                    <i class="bi bi-people"></i>
                    <h5>{{ __('No Assigned Students') }}</h5>
                    <p class="small mb-0">{{ __("You don't have any students assigned yet.") }}</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('Student') }}</th>
                                <th>{{ __('Internship') }}</th>
                                <th>{{ __('Company') }}</th>
                                <th>{{ __('Start Date') }}</th>
                                <th>{{ __('Logbook Entries') }}</th>
                                <th>{{ __('Last Entry') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                <tr>
                                    <td>
                                        <div class="fw-medium">{{ $student->user->name }}</div>
                                        <small class="text-muted">{{ $student->student_no }}</small>
                                    </td>
                                    <td>{{ $student->placement->internship->title ?? 'N/A' }}</td>
                                    <td>{{ $student->placement->internship->company->company_name ?? 'N/A' }}</td>
                                    <td>{{ $student->placement->start_date?->format('M d, Y') ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-primary">{{ $student->placement->logbookEntries->count() }}</span>
                                    </td>
                                    <td>
                                        @if($student->placement->logbookEntries->isNotEmpty())
                                            {{ $student->placement->logbookEntries->sortByDesc('week_no')->first()->created_at->format('M d, Y') }}
                                        @else
                                            <span class="text-muted">{{ __('No entries') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('supervisor.logbook', $student->placement) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-journal-text me-1"></i>{{ __('Review') }}
                                        </a>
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
@endsection