@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ __('My Applications') }}</h1>
            <p class="text-muted mb-0">{{ __('Track your internship applications') }}</p>
        </div>
        <a href="{{ route('student.dashboard') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>{{ __('Dashboard') }}
        </a>
    </div>

    @if($applications->isEmpty())
        <div class="card animate-fade-in">
            <div class="card-body py-5">
                <div class="empty-state">
                    <i class="bi bi-file-earmark-text"></i>
                    <h5>{{ __('No Applications Yet') }}</h5>
                    <p>{{ __('Start applying to internships to see your applications here.') }}</p>
                    <a href="{{ route('student.internships') }}" class="btn btn-primary">{{ __('Browse Internships') }}</a>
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
                                <th>{{ __('Internship') }}</th>
                                <th>{{ __('Company') }}</th>
                                <th>{{ __('Department') }}</th>
                                <th>{{ __('Match') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Applied') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $index => $app)
                                <tr class="animate-fade-in" style="animation-delay: {{ ($index * 0.05) }}s;">
                                    <td data-label="Internship">
                                        <div class="fw-medium">{{ $app->internship->title }}</div>
                                        <small class="text-muted">{{ $app->internship->location }}</small>
                                    </td>
                                    <td data-label="Company">{{ $app->internship->company->company_name }}</td>
                                    <td data-label="Department">{{ $app->internship->department }}</td>
                                    <td data-label="Match">
                                        <span class="badge badge-success">{{ $app->match_score }}%</span>
                                    </td>
                                    <td data-label="Status">
                                        @php
                                            $badgeClass = match($app->status) {
                                                'accepted' => 'success',
                                                'rejected' => 'danger',
                                                'shortlisted' => 'info',
                                                'withdrawn' => 'secondary',
                                                default => 'warning',
                                            };
                                        @endphp
                                        <span class="badge badge-{{ $badgeClass }}">{{ __($app->status) }}</span>
                                    </td>
                                    <td data-label="Applied">{{ $app->created_at->format('M d, Y') }}</td>
                                    <td data-label="Actions">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('student.internship.detail', $app->internship) }}" class="btn btn-ghost" title="{{ __('View Details') }}">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            @if(in_array($app->status, ['pending', 'shortlisted']))
                                                <form action="{{ route('student.application.withdraw', $app) }}" method="POST" style="display:inline;" onsubmit="return confirm('{{ __('Are you sure you want to withdraw this application?') }}')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-ghost text-danger" title="{{ __('Withdraw') }}">
                                                        <i class="bi bi-x-circle"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-center">
                    {{ $applications->links() }}
                </div>
            </div>
        </div>
    @endif
</div>
@endsection