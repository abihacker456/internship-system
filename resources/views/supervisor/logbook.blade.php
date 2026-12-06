@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Logbook Review') }}</h1>
            <p class="text-muted mb-0">{{ $placement->student->user->name }} - {{ $placement->internship->title }}</p>
        </div>
        <a href="{{ route('supervisor.students') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>{{ __('Back to Students') }}
        </a>
    </div>

    <!-- Placement Info -->
    <div class="card mb-4 animate-fade-in stagger-1">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-muted d-block">{{ __('Student') }}</small>
                    <strong>{{ $placement->student->user->name }} ({{ $placement->student->student_no }})</strong>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">{{ __('Internship') }}</small>
                    <strong>{{ $placement->internship->title }}</strong>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">{{ __('Company') }}</small>
                    <strong>{{ $placement->internship->company->company_name }}</strong>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">{{ __('Start Date') }}</small>
                    <strong>{{ $placement->start_date->format('M d, Y') }}</strong>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">{{ __('End Date') }}</small>
                    <strong>{{ $placement->end_date?->format('M d, Y') ?? 'Ongoing' }}</strong>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">{{ __('Total Entries') }}</small>
                    <strong>{{ $entries->count() }}</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Logbook Entries -->
    <div class="card animate-fade-in stagger-2">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-journal-text me-2"></i>{{ __('Weekly Logbook Entries') }}</h5>
        </div>
        <div class="card-body p-0">
            @if($entries->isEmpty())
                <div class="empty-state py-5">
                    <i class="bi bi-journal-x"></i>
                    <h5>{{ __('No Logbook Entries') }}</h5>
                    <p class="small mb-0">{{ __("This student hasn't submitted any logbook entries yet.") }}</p>
                </div>
            @else
                <div class="list-group list-group-flush">
                    @foreach($entries as $entry)
                        <div class="list-group-item animate-fade-in" style="animation-delay: {{ $loop->index * 0.05 }}s;">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h6 class="fw-semibold mb-1">Week {{ $entry->week_no }}</h6>
                                    <small class="text-muted">Submitted: {{ $entry->created_at->format('M d, Y H:i') }}</small>
                                </div>
                                @if($entry->supervisor_comment)
                                    <span class="badge badge-success">{{ __('Reviewed') }}</span>
                                @else
                                    <span class="badge badge-warning">{{ __('Pending Review') }}</span>
                                @endif
                            </div>

                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">{{ __('Activities & Learning') }}</small>
                                <div class="p-3 bg-light rounded" style="white-space: pre-line;">{{ $entry->activities }}</div>
                            </div>

                            @if($entry->supervisor_comment)
                                <div class="mb-3 p-3 bg-success bg-opacity-10 rounded border border-success">
                                    <small class="text-success d-block mb-1"><i class="bi bi-person-check me-1"></i>{{ __('Your Comment') }}</small>
                                    <div style="white-space: pre-line;">{{ $entry->supervisor_comment }}</div>
                                </div>
                            @endif

                            @if(!$entry->supervisor_comment)
                                <form method="POST" action="{{ route('supervisor.logbook.comment', $entry) }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="comment" class="form-label">{{ __('Add Comment') }} <span class="text-danger">*</span></label>
                                        <textarea id="comment" name="comment" class="form-control" rows="3" required placeholder="{{ __("Enter your feedback for this week's activities...") }}"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-1"></i>{{ __('Save Comment') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection