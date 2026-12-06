@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Applicants') }}</h1>
            <p class="text-muted mb-0">
                {{ $internship->title }} &middot; {{ $internship->company->company_name ?? auth()->user()->company->company_name }}
            </p>
        </div>
        <a href="{{ route('company.internships.index') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>{{ __('Back to Internships') }}
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card primary">
                <div class="label">{{ __('Total Applicants') }}</div>
                <div class="value">{{ $applications->count() }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card success">
                <div class="label">{{ __('Accepted') }}</div>
                <div class="value">{{ $acceptedCount }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card warning">
                <div class="label">{{ __('Remaining Slots') }}</div>
                <div class="value">{{ $remainingSlots }} / {{ $internship->slots }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card info">
                <div class="label">{{ __('Deadline') }}</div>
                <div class="value fs-5">{{ $internship->deadline->format('M d, Y') }}</div>
            </div>
        </div>
    </div>

    @if($applications->isEmpty())
        <div class="card">
            <div class="card-body py-5">
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h5>{{ __('No Applications Yet') }}</h5>
                    <p class="small mb-0">{{ __('Applications will appear here as students apply to this internship.') }}</p>
                </div>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('Student') }}</th>
                                <th>{{ __('Match') }}</th>
                                <th>{{ __('Skills') }}</th>
                                <th>{{ __('CV') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th class="text-end">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $application)
                                @php($student = $application->student)
                                <tr>
                                    <td>
                                        <div class="fw-medium">{{ $student->user->name ?? 'N/A' }}</div>
                                        <small class="text-muted d-block">{{ $student->student_no }} &middot; {{ $student->department }}</small>
                                        <small class="text-muted">{{ $student->user->email ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge {{ $application->match_score >= 70 ? 'badge-success' : ($application->match_score >= 50 ? 'badge-warning' : 'badge-secondary') }}">
                                            {{ number_format($application->match_score, 1) }}%
                                        </span>
                                    </td>
                                    <td style="max-width: 180px;">
                                        @forelse($student->skills->take(3) as $skill)
                                            <span class="badge badge-primary mb-1">{{ $skill->name }}</span>
                                        @empty
                                            <span class="text-muted small">{{ __('None listed') }}</span>
                                        @endforelse
                                        @if($student->skills->count() > 3)
                                            <span class="badge badge-secondary mb-1">+{{ $student->skills->count() - 3 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($student->cv_path)
                                            <a href="{{ route('company.applications.cv', $application) }}"
                                               class="btn btn-sm btn-ghost"
                                               title="{{ __('Download CV') }}"
                                               aria-label="Download CV for {{ $student->user->name ?? 'applicant' }}">
                                                <i class="bi bi-file-earmark-pdf text-danger"></i>
                                            </a>
                                        @else
                                            <span class="text-muted small">{{ __('No CV') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $application->badge_class }}">{{ __($application->status) }}</span>
                                    </td>
                                    <td class="text-end">
                                        @if(in_array($application->status, ['pending', 'shortlisted']))
                                            <div class="d-flex flex-column gap-1 align-items-end">
                                                @if($application->status !== 'shortlisted')
                                                    <form action="{{ route('company.applications.status', $application) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="shortlisted">
                                                        <button type="submit" class="btn btn-sm btn-outline-info" title="{{ __('Shortlist') }}">
                                                            <i class="bi bi-star"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('company.applications.status', $application) }}" method="POST" onsubmit="return confirm('{{ __('Accept this student? A placement will be created and their other applications rejected.') }}')">
                                                    @csrf
                                                    <input type="hidden" name="status" value="accepted">
                                                    <button type="submit" class="btn btn-sm btn-outline-success" title="{{ __('Accept') }}" @disabled($remainingSlots < 1)>
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('company.applications.status', $application) }}" method="POST" onsubmit="return confirm('{{ __('Reject this application?') }}')">
                                                    @csrf
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('Reject') }}">
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-muted small">{{ __('No actions') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
