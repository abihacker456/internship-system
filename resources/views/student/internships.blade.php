@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Browse Internships') }}</h1>
            <p class="text-muted mb-0">{{ __('Find your perfect internship match') }}</p>
        </div>
        <a href="{{ route('student.dashboard') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>{{ __('Dashboard') }}
        </a>
    </div>

    <!-- Filters Card -->
    <div class="card mb-5 animate-fade-in stagger-1">
        <div class="card-body">
            <form method="GET" action="{{ route('student.internships') }}" class="row g-3" id="filterForm">
                <div class="col-md-4">
                    <label for="search" class="form-label visually-hidden">{{ __('Search') }}</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="{{ __('Search title, description, company...') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="department" class="form-label visually-hidden">{{ __('Department') }}</label>
                    <select id="department" name="department" class="form-select">
                        <option value="">{{ __('All Departments') }}</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}" {{ request('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="location" class="form-label visually-hidden">{{ __('Location') }}</label>
                    <select id="location" name="location" class="form-select">
                        <option value="">{{ __('All Locations') }}</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc }}" {{ request('location') === $loc ? 'selected' : '' }}>{{ $loc }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i>{{ __('Filter') }}
                    </button>
                    @if(request()->hasAny(['search', 'department', 'location']))
                        <a href="{{ route('student.internships') }}" class="btn btn-ghost">{{ __('Clear') }}</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Results -->
    @if($internships->isEmpty())
        <div class="card animate-fade-in">
            <div class="card-body py-5">
                <div class="empty-state">
                    <i class="bi bi-search"></i>
                    <h5>{{ __('No Internships Found') }}</h5>
                    <p>{{ __('Try adjusting your filters or search terms to find more opportunities.') }}</p>
                    <a href="{{ route('student.internships') }}" class="btn btn-primary">{{ __('Clear All Filters') }}</a>
                </div>
            </div>
        </div>
    @else
        <div class="row g-4 animate-fade-in stagger-2">
            @foreach($internships as $index => $internship)
                <div class="col-xl-6 col-lg-6" style="animation-delay: {{ ($index % 6) * 0.1 }}s;">
                    <div class="card h-100 shadow-hover">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar avatar-md" style="background: var(--primary-bg); color: var(--primary);">
                                        <i class="bi bi-briefcase"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-semibold mb-1">{{ $internship->title }}</h5>
                                        <p class="text-muted small mb-0">{{ $internship->company->company_name }}</p>
                                    </div>
                                </div>
                                <span class="badge badge-success">{{ $internship->match_score ?? 0 }}% {{ __('Match') }}</span>
                            </div>

                            <p class="text-muted small flex-grow-1">{{ Str::limit($internship->description, 120) }}</p>

                            <div class="pt-3 border-top">
                                <div class="row g-2 text-muted small mb-3">
                                    <div class="col-6">
                                        <i class="bi bi-buildings me-1"></i> {{ $internship->department }}
                                    </div>
                                    <div class="col-6">
                                        <i class="bi bi-geo-alt me-1"></i> {{ $internship->location }}
                                    </div>
                                    <div class="col-6">
                                        <i class="bi bi-people me-1"></i> {{ $internship->slots }} {{ __('slots') }}
                                    </div>
                                    <div class="col-6">
                                        <i class="bi bi-calendar me-1"></i> {{ $internship->start_date->format('M d, Y') }}
                                    </div>
                                </div>

                                @if($internship->skills->isNotEmpty())
                                    <div class="mb-3">
                                        @foreach($internship->skills->take(4) as $skill)
                                            <span class="badge badge-secondary me-1 mb-1">{{ $skill->name }}</span>
                                        @endforeach
                                        @if($internship->skills->count() > 4)
                                            <span class="text-muted small">+{{ $internship->skills->count() - 4 }} {{ __('more') }}</span>
                                        @endif
                                    </div>
                                @endif

                                <div class="d-flex gap-2">
                                    <span class="badge badge-info flex-grow-1 text-center">{{ __('Deadline') }}: {{ $internship->deadline->format('M d, Y') }}</span>
                                    <a href="{{ route('student.internship.detail', $internship) }}" class="btn btn-outline-primary btn-sm flex-grow-1">{{ __('View Details') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5 animate-fade-in">
            {{ $internships->links() }}
        </div>
    @endif
</div>
@endsection