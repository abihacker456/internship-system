@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold mb-1">{{ __('All Assigned Students') }}</h1>
        <a href="{{ route('supervisor.dashboard') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>{{ __('Dashboard') }}
        </a>
    </div>

    @if($students->isEmpty())
        <div class="card animate-fade-in">
            <div class="card-body py-5">
                <div class="empty-state">
                    <i class="bi bi-people"></i>
                    <h5>{{ __('No Assigned Students') }}</h5>
                    <p class="small mb-0">{{ __("You don't have any students assigned yet.") }}</p>
                </div>
            </div>
        </div>
    @else
        <div class="card animate-fade-in">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('Student') }}</th>
                                <th>{{ __('Internship') }}</th>
                                <th class="text-center">{{ __('Entries') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th class="text-end">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                <tr>
                                    <td>
                                        <div class="fw-medium">{{ $student->user->name }}</div>
                                        <small class="text-muted d-block">{{ $student->student_no }} &middot; {{ $student->department }}</small>
                                        <small class="text-muted">{{ $student->user->email }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $student->placement->internship->title ?? 'N/A' }}</div>
                                        <small class="text-muted d-block">{{ $student->placement->internship->company->company_name ?? 'N/A' }}</small>
                                        <small class="text-muted">{{ __('Starts') }} {{ $student->placement->start_date?->format('M d, Y') ?? 'N/A' }}</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-primary">{{ $student->placement->logbookEntries->count() }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match($student->placement->status) {
                                                'active' => 'success',
                                                'completed' => 'info',
                                                'terminated' => 'danger',
                                                default => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge badge-{{ $statusClass }}">{{ __($student->placement->status) }}</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex flex-column gap-1 align-items-end">
                                            <a href="{{ route('supervisor.logbook', $student->placement) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               title="{{ __('Review logbook') }}"
                                               aria-label="Review logbook for {{ $student->user->name }}">
                                                <i class="bi bi-journal-text"></i>
                                            </a>
                                            <a href="{{ route('supervisor.placements.evaluate', $student->placement) }}"
                                               class="btn btn-sm btn-outline-success"
                                               title="{{ __('Evaluate placement') }}"
                                               aria-label="Evaluate placement for {{ $student->user->name }}">
                                                <i class="bi bi-clipboard-check"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection