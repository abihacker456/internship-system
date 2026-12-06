@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('student.internships') }}" class="btn btn-ghost mb-2">
                <i class="bi bi-arrow-left me-1"></i>{{ __('Back to Internships') }}
            </a>
            <h1 class="fw-bold mb-1">{{ $internship->title }}</h1>
        </div>
        <div class="d-flex gap-2">
            <span class="badge badge-success align-self-center">{{ $matchScore }}% {{ __('Match') }}</span>
            @if($internship->isOpen())
                <span class="badge badge-success align-self-center">{{ __('Open') }}</span>
            @else
                <span class="badge badge-danger align-self-center">{{ __('Closed') }}</span>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="card animate-fade-in stagger-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="avatar avatar-lg" style="background: var(--primary-bg); color: var(--primary);"><i class="bi bi-buildings"></i></div>
                        <div>
                            <h4 class="mb-1">{{ $internship->company->company_name }}</h4>
                            <p class="text-muted mb-0">
                                <i class="bi bi-geo-alt me-1"></i>{{ $internship->location }} •
                                <i class="bi bi-buildings ms-3 me-1"></i>{{ $internship->department }} •
                                <i class="bi bi-people ms-3 me-1"></i>{{ $internship->slots }} {{ __('slots') }}
                            </p>
                        </div>
                    </div>

                    <hr>

                    <h5 class="fw-semibold mb-3"><i class="bi bi-card-text me-2"></i>{{ __('Description') }}</h5>
                    <div class="prose text-muted" style="white-space: pre-line;">{{ $internship->description }}</div>

                    <hr>

                    <h5 class="fw-semibold mb-3"><i class="bi bi-tags me-2"></i>{{ __('Required Skills') }}</h5>
                    @if($internship->skills->isEmpty())
                        <p class="text-muted">{{ __('No specific skills required.') }}</p>
                    @else
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($internship->skills as $skill)
                                <span class="badge badge-primary d-inline-flex align-items-center gap-1">
                                    {{ $skill->name }}
                                    @if($internship->skills->contains('id', $skill->id) && auth()->user()->student->skills->contains('id', $skill->id))
                                        <i class="bi bi-check-circle-fill"></i>
                                    @endif
                                </span>
                            @endforeach
                        </div>
                    @endif

                    <hr>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block"><i class="bi bi-calendar me-1"></i>{{ __('Start Date') }}</small>
                                <strong>{{ $internship->start_date->format('F d, Y') }}</strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block"><i class="bi bi-clock me-1"></i>{{ __('Application Deadline') }}</small>
                                <strong class="{{ $internship->deadline->isPast() ? 'text-danger' : '' }}">{{ $internship->deadline->format('F d, Y') }}</strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block"><i class="bi bi-geo-alt me-1"></i>{{ __('Location') }}</small>
                                <strong>{{ $internship->location }}</strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block"><i class="bi bi-buildings me-1"></i>{{ __('Department') }}</small>
                                <strong>{{ $internship->department }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Match Score Card -->
            <div class="card animate-fade-in stagger-2 mb-4">
                <div class="card-body text-center py-5">
                    <div class="mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);">
                            <span class="text-white fw-bold" style="font-size: 1.75rem; letter-spacing: -0.02em;">{{ $matchScore }}%</span>
                        </div>
                    </div>
                    <h5 class="mb-1">{{ __('Match Score') }}</h5>
                    <p class="text-muted mb-0">{{ __('Based on your profile') }}</p>

                    <div class="mt-4 pt-4 border-top">
                        <div class="row g-3 text-center">
                            <div class="col-6">
                                <div class="p-2 bg-light rounded">
                                    <div class="fw-bold text-primary">{{ round(($internship->skills->isEmpty() ? 1 : ($internship->skills->intersect(auth()->user()->student->skills)->count() / $internship->skills->count())) * 100) }}%</div>
                                    <small class="text-muted">{{ __('Skills Match') }}</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 bg-light rounded">
                                    <div class="fw-bold text-{{ strcasecmp(auth()->user()->student->department ?? '', $internship->department) === 0 ? 'success' : 'danger' }}">{{ strcasecmp(auth()->user()->student->department ?? '', $internship->department) === 0 ? '100' : '0' }}%</div>
                                    <small class="text-muted">{{ __('Dept Match') }}</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 bg-light rounded">
                                    <div class="fw-bold text-{{ auth()->user()->student->gpa ? 'success' : 'danger' }}">{{ auth()->user()->student->gpa ? round((auth()->user()->student->gpa / 4.0) * 100) : '0' }}%</div>
                                    <small class="text-muted">{{ __('GPA Score') }}</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 bg-light rounded">
                                    <div class="fw-bold text-{{ strcasecmp(auth()->user()->student->preferred_location ?? '', $internship->location) === 0 ? 'success' : 'danger' }}">{{ strcasecmp(auth()->user()->student->preferred_location ?? '', $internship->location) === 0 ? '100' : '0' }}%</div>
                                    <small class="text-muted">{{ __('Location') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Card -->
            <div class="card animate-fade-in stagger-3">
                <div class="card-body">
                    @if($hasApplied)
                        <div class="alert alert-info border-0 mb-3">
                            <i class="bi bi-check-circle me-2"></i>{{ __('You have already applied to this internship.') }}
                        </div>
                        <button class="btn btn-secondary w-100" disabled>
                            <i class="bi bi-check me-2"></i>{{ __('Already Applied') }}
                        </button>
                    @elseif(!$internship->isOpen())
                        <div class="alert alert-warning border-0 mb-3">
                            <i class="bi bi-exclamation-triangle me-2"></i>{{ __('This internship is no longer accepting applications.') }}
                        </div>
                        <button class="btn btn-secondary w-100" disabled>
                            <i class="bi bi-x-circle me-2"></i>{{ __('Applications Closed') }}
                        </button>
                    @else
                        <h5 class="mb-3">{{ __('Ready to Apply?') }}</h5>
                        <p class="text-muted mb-4">{{ __('Your profile will be sent to the company for review. You can withdraw your application anytime before a decision is made.') }}</p>
                        <form method="POST" action="{{ route('student.internship.apply', $internship) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-send me-2"></i>{{ __('Apply Now') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection