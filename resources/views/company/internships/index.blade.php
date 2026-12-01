@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">My Internships</h1>
            <p class="text-muted mb-0">Manage your posted internships</p>
        </div>
        <a href="{{ route('company.internships.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Post New Internship
        </a>
    </div>

    @if($internships->isEmpty())
        <div class="card animate-fade-in">
            <div class="card-body py-5">
                <div class="empty-state">
                    <i class="bi bi-briefcase"></i>
                    <h5>No Internships Posted Yet</h5>
                    <p>Create your first internship to start receiving applications from students.</p>
                    <a href="{{ route('company.internships.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Post Your First Internship
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="row g-4 animate-fade-in">
            @foreach($internships as $index => $internship)
                <div class="col-xl-6" style="animation-delay: {{ ($index % 4) * 0.1 }}s;">
                    <div class="card h-100 shadow-hover">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-semibold mb-1">{{ $internship->title }}</h5>
                                    <p class="text-muted small mb-0">{{ $internship->department }} • {{ $internship->location }}</p>
                                </div>
                                @php
                                    $statusClass = match($internship->status) {
                                        'open' => 'success',
                                        'closed' => 'secondary',
                                    };
                                @endphp
                                <span class="badge badge-{{ $statusClass }}">{{ ucfirst($internship->status) }}</span>
                            </div>

                            <div class="row g-3 text-muted small mb-3">
                                <div class="col-6">
                                    <i class="bi bi-calendar me-1"></i> {{ $internship->start_date->format('M d, Y') }}
                                </div>
                                <div class="col-6">
                                    <i class="bi bi-clock me-1"></i> Deadline: {{ $internship->deadline->format('M d, Y') }}
                                </div>
                                <div class="col-6">
                                    <i class="bi bi-people me-1"></i> {{ $internship->slots }} slot{{ $internship->slots > 1 ? 's' : '' }}
                                </div>
                                <div class="col-6">
                                    <i class="bi bi-file-text me-1"></i> {{ $internship->applications_count }} application{{ $internship->applications_count !== 1 ? 's' : '' }}
                                </div>
                            </div>

                            @if($internship->skills->isNotEmpty())
                                <div class="mb-3">
                                    @foreach($internship->skills->take(5) as $skill)
                                        <span class="badge badge-secondary me-1">{{ $skill->name }}</span>
                                    @endforeach
                                    @if($internship->skills->count() > 5)
                                        <span class="text-muted small">+{{ $internship->skills->count() - 5 }} more</span>
                                    @endif
                                </div>
                            @endif

                            <div class="d-flex gap-2">
                                <a href="{{ route('company.internships.edit', $internship) }}" class="btn btn-outline-primary btn-sm flex-grow-1">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </a>
                                <a href="{{ route('company.internships.applicants', $internship) }}" class="btn btn-info btn-sm flex-grow-1">
                                    <i class="bi bi-people me-1"></i>Applicants
                                </a>
                                <form action="{{ route('company.internships.destroy', $internship) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this internship?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm flex-grow-1">
                                        <i class="bi bi-trash me-1"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-5 animate-fade-in">
            {{ $internships->links() }}
        </div>
    @endif
</div>
@endsection