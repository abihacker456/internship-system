@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Weekly Logbook') }}</h1>
            <p class="text-muted mb-0">{{ __('Track your internship progress') }}</p>
        </div>
        <a href="{{ route('student.dashboard') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>{{ __('Dashboard') }}
        </a>
    </div>

    @if(!$placement)
        <div class="card animate-fade-in">
            <div class="card-body py-5">
                <div class="empty-state">
                    <i class="bi bi-journal-x"></i>
                    <h5>{{ __('No Active Placement') }}</h5>
                    <p>{{ __('You need an active internship placement to access the logbook.') }}</p>
                    <a href="{{ route('student.internships') }}" class="btn btn-primary">{{ __('Browse Internships') }}</a>
                </div>
            </div>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card animate-fade-in stagger-1 h-100">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-briefcase me-2"></i>{{ __('Placement Info') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="avatar avatar-lg" style="background: var(--success-bg); color: var(--success);"><i class="bi bi-check-circle"></i></div>
                            <div>
                                <h5 class="mb-1">{{ $placement->internship->title }}</h5>
                                <p class="text-muted small mb-0">{{ $placement->internship->company->company_name }}</p>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <small class="text-muted d-block">{{ __('Status') }}</small>
                                <strong><span class="badge badge-success">{{ __('Active') }}</span></strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">{{ __('Start Date') }}</small>
                                <strong>{{ $placement->start_date->format('M d, Y') }}</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">{{ __('Supervisor') }}</small>
                                <strong>{{ $placement->supervisor->name ?? 'Not assigned' }}</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">{{ __('Entries') }}</small>
                                <strong>{{ $entries->count() }}</strong>
                            </div>
                        </div>

                        @if($entries->isNotEmpty())
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ min(($entries->count() / 12) * 100, 100) }}%"></div>
                            </div>
                            <small class="text-muted d-block mt-2 text-center">{{ __('Progress:') }} {{ $entries->count() }}/12 {{ __('weeks') }}</small>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card animate-fade-in stagger-2">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-journal-text me-2"></i>{{ __('Logbook Entries') }}</h5>
                        @if($placement->status === 'active')
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addEntryModal">
                                <i class="bi bi-plus me-1"></i>{{ __('Add Entry') }}
                            </button>
                        @endif
                    </div>
                    <div class="card-body p-0">
                        @if($entries->isEmpty())
                            <div class="empty-state py-5">
                                <i class="bi bi-journal"></i>
                                <h5>{{ __('No Entries Yet') }}</h5>
                                <p>{{ __('Start documenting your weekly activities and learning.') }}</p>
                                @if($placement->status === 'active')
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEntryModal">{{ __('Add First Entry') }}</button>
                                @endif
                            </div>
                        @else
                            <div class="list-group list-group-flush">
                                @foreach($entries as $entry)
                                    <div class="list-group-item animate-fade-in" style="animation-delay: {{ ($loop->index * 0.05) }}s;">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-1 fw-semibold">Week {{ $entry->week_no }}</h6>
                                                <small class="text-muted">{{ $entry->created_at->format('M d, Y') }}</small>
                                            </div>
                                            @if($entry->supervisor_comment)
                                                <span class="badge badge-info">{{ __('Reviewed') }}</span>
                                            @endif
                                        </div>
                                        <div class="mb-3">
                                            <small class="text-muted d-block mb-1">{{ __('Activities') }}</small>
                                            <p class="mb-0" style="white-space: pre-line;">{{ $entry->activities }}</p>
                                        </div>
                                        @if($entry->supervisor_comment)
                                            <div class="p-3 bg-light rounded">
                                                <small class="text-muted d-block mb-1"><i class="bi bi-person-check me-1"></i>{{ __('Supervisor Comment') }}</small>
                                                <p class="mb-0" style="white-space: pre-line;">{{ $entry->supervisor_comment }}</p>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Evaluations -->
        <div class="card mt-4 animate-fade-in stagger-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clipboard-check me-2"></i>{{ __('Performance Evaluations') }}</h5>
                @if($evaluations->isNotEmpty())
                    <span class="badge badge-primary">
                        Average: {{ number_format($evaluations->avg('score'), 1) }}/100
                    </span>
                @endif
            </div>
            <div class="card-body">
                @if($evaluations->isEmpty())
                    <div class="empty-state py-4">
                        <i class="bi bi-clipboard"></i>
                        <h6>{{ __('No Evaluations Yet') }}</h6>
                        <p class="small mb-0">{{ __('Your supervisor or company will submit an evaluation during your placement.') }}</p>
                    </div>
                @else
                    <div class="row g-3">
                        @foreach($evaluations as $evaluation)
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded h-100">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <span class="badge badge-info">{{ __($evaluation->evaluator_role) }}</span>
                                            <div class="small text-muted mt-1">{{ $evaluation->evaluator->name ?? 'Evaluator' }}</div>
                                        </div>
                                        <span class="fs-4 fw-bold text-primary">{{ $evaluation->score }}<small class="text-muted fs-6">/100</small></span>
                                    </div>
                                    @if($evaluation->comments)
                                        <p class="mb-0 small" style="white-space: pre-line;">{{ $evaluation->comments }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>

<!-- Add Entry Modal -->
@if($placement && $placement->status === 'active')
<div class="modal fade" id="addEntryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('student.logbook.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>{{ __('Add Logbook Entry') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="placement_id" value="{{ $placement->id }}">

                    <div class="mb-3">
                        <label for="week_no" class="form-label">{{ __('Week Number') }} <span class="text-danger">*</span></label>
                        <input type="number" id="week_no" name="week_no" class="form-control" min="1" max="52" required>
                    </div>

                    <div class="mb-3">
                        <label for="activities" class="form-label">{{ __('Activities & Learning') }} <span class="text-danger">*</span></label>
                        <textarea id="activities" name="activities" class="form-control" rows="5" required placeholder="Describe what you worked on, learned, challenges faced, and accomplishments this week..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>{{ __('Save Entry') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection