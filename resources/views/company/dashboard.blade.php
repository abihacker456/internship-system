@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold mb-1">Company Dashboard</h1>
            <p class="text-muted mb-0">Welcome, <strong>{{ auth()->user()->company->company_name }}</strong></p>
        </div>
        <a href="{{ route('company.internships.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Post New Internship
        </a>
    </div>

    <!-- Stats -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card primary animate-fade-in stagger-1">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">Active Internships</div>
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
                        <div class="label">Total Applications</div>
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
                        <div class="label">Pending Review</div>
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
                        <div class="label">Accepted</div>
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
            <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Your Internships</h5>
            <a href="{{ route('company.internships.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card-body p-0">
            @if($internships->isEmpty())
                <div class="empty-state py-5">
                    <i class="bi bi-briefcase"></i>
                    <h5>No Internships Posted</h5>
                    <p>Create your first internship to start receiving applications.</p>
                    <a href="{{ route('company.internships.create') }}" class="btn btn-primary">Post Internship</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Department</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Applications</th>
                                <th>Deadline</th>
                                <th>Actions</th>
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
                                        <span class="badge badge-{{ $statusClass }}">{{ ucfirst($internship->status) }}</span>
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ $internship->applications_count }}</span>
                                    </td>
                                    <td>{{ $internship->deadline->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('company.internships.edit', $internship) }}" class="btn btn-ghost" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="{{ route('company.internships.applicants', $internship) }}" class="btn btn-ghost" title="Applicants">
                                                <i class="bi bi-people"></i>
                                            </a>
                                            <form action="{{ route('company.internships.destroy', $internship) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this internship?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-ghost text-danger" title="Delete"><i class="bi bi-trash"></i></button>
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
            <h5 class="mb-0"><i class="bi bi-clipboard-check me-2"></i>Placements &amp; Evaluations</h5>
            <span class="badge badge-primary">{{ $placements->count() }} placements</span>
        </div>
        <div class="card-body p-0">
            @if($placements->isEmpty())
                <div class="empty-state py-5">
                    <i class="bi bi-people"></i>
                    <h5>No Placements Yet</h5>
                    <p class="small mb-0">Accept applicants to create placements, then evaluate their performance.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Internship</th>
                                <th>Start Date</th>
                                <th>Status</th>
                                <th>Evaluation</th>
                                <th class="text-end">Actions</th>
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
                                            {{ ucfirst($placement->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($myEvaluation)
                                            <span class="badge badge-success">{{ $myEvaluation->score }}/100</span>
                                        @else
                                            <span class="text-muted small">Not evaluated</span>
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