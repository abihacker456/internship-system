@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Company Dashboard') }}</h1>
            <p class="text-muted mb-0">{{ __('Welcome,') }} <strong>{{ auth()->user()->company->company_name }}</strong></p>
        </div>
        <a href="{{ route('company.internships.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>{{ __('Post New Internship') }}
        </a>
    </div>

    <!-- Stats -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card primary animate-fade-in stagger-1">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Active Internships') }}</div>
                        <div class="value">{{ $internships->where('status', 'open')->count() }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-briefcase"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card success animate-fade-in stagger-2">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Total Applications') }}</div>
                        <div class="value">{{ $totalApplications ?? 0 }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-file-earmark-text"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card info animate-fade-in stagger-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Pending Review') }}</div>
                        <div class="value">{{ $pendingApplications ?? 0 }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-hourglass-split"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card warning animate-fade-in stagger-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">{{ __('Accepted') }}</div>
                        <div class="value">{{ $acceptedApplications ?? 0 }}</div>
                    </div>
                    <div class="icon"><i class="bi bi-check-circle"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Internships -->
    <div class="card animate-fade-in stagger-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>{{ __('Your Internships') }}</h5>
            <a href="{{ route('company.internships.index') }}" class="btn btn-sm btn-outline-primary">{{ __('View All') }}</a>
        </div>
        <div class="card-body p-0">
            @if($internships->isEmpty())
                <div class="empty-state py-5">
                    <i class="bi bi-briefcase"></i>
                    <h5>{{ __('No Internships Posted') }}</h5>
                    <p>{{ __('Create your first internship to start receiving applications.') }}</p>
                    <a href="{{ route('company.internships.create') }}" class="btn btn-primary">{{ __('Post Internship') }}</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('Title') }}</th>
                                <th>{{ __('Department') }}</th>
                                <th>{{ __('Location') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Applications') }}</th>
                                <th>{{ __('Deadline') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($internships as $internship)
                                <tr>
                                    <td>
                                        <div class="fw-medium">{{ $internship->title }}</td>
                                    </td>
                                    <td>{{ $internship->department }}</td>
                                    <td>{{ $internship->location }}</td>
                                    <td>
                                        @php
                                            $statusClass = match($internship->status) {
                                                'open' => 'success',
                                                'closed' => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge badge-{{ $statusClass }}">{{ __($internship->status) }}</span>
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ $internship->applications_count }}</span>
                                    </td>
                                    <td>{{ $internship->deadline->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('company.internships.edit', $internship) }}" class="btn btn-ghost" title="{{ __('Edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="{{ route('company.internships.applicants', $internship) }}" class="btn btn-ghost" title="{{ __('Applicants') }}">
                                                <i class="bi bi-people"></i>
                                            </a>
                                            <form action="{{ route('company.internships.destroy', $internship) }}" method="POST" style="display:inline;" onsubmit="return confirm('{{ __('Delete this internship?') }}')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-ghost text-danger" title="{{ __('Delete') }}"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    <!-- Placements & Evaluations -->
    <div class="card mt-4 animate-fade-in stagger-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-clipboard-check me-2"></i>{{ __('Placements & Evaluations') }}</h5>
            <span class="badge badge-primary">{{ $placements->count() }} placements</span>
        </div>
        <div class="card-body p-0">
            @if($placements->isEmpty())
                <div class="empty-state py-5">
                    <i class="bi bi-people"></i>
                    <h5>{{ __('No Placements Yet') }}</h5>
                    <p class="small mb-0">{{ __('Accept applicants to create placements, then evaluate their performance.') }}</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('Student') }}</th>
                                <th>{{ __('Internship') }}</th>
                                <th>{{ __('Start Date') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Evaluation') }}</th>
                                <th class="text-end">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($placements as $placement)
                                @php($myEvaluation = $placement->evaluations->firstWhere('evaluator_id', auth()->id()))
                                <tr>
                                    <td>
                                        <div class="fw-medium">{{ $placement->student->user->name ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ $placement->student->student_no }}</small>
                                    </td>
                                    <td>{{ $placement->internship->title }}</td>
                                    <td>{{ $placement->start_date?->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge badge-{{ $placement->status === 'active' ? 'success' : 'secondary' }}">
                                            {{ __($placement->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($myEvaluation)
                                            <span class="badge badge-success">{{ $myEvaluation->score }}/100</span>
                                        @else
                                            <span class="text-muted small">{{ __('Not evaluated') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('company.placements.evaluate', $placement) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-clipboard-check me-1"></i>{{ $myEvaluation ? 'Edit Evaluation' : 'Evaluate' }}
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