@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Announcements') }}</h1>
            <p class="text-muted mb-0">{{ __('Updates from the internship coordinator') }}</p>
        </div>
        <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>{{ __('Dashboard') }}
        </a>
    </div>

    @if($announcements->isEmpty())
        <div class="card">
            <div class="card-body py-5">
                <div class="empty-state">
                    <i class="bi bi-megaphone"></i>
                    <h5>{{ __('No Announcements') }}</h5>
                    <p class="small mb-0">{{ __('There are no announcements at the moment.') }}</p>
                </div>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($announcements as $announcement)
                <div class="col-lg-8 mx-auto">
                    <div class="card animate-fade-in" style="animation-delay: {{ $loop->index * 0.05 }}s;">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="bi bi-megaphone me-2"></i>{{ $announcement->title }}</h5>
                            <small class="text-muted">{{ $announcement->created_at->format('M d, Y') }}</small>
                        </div>
                        <div class="card-body">
                            <p class="mb-3" style="white-space: pre-line;">{{ $announcement->body }}</p>
                            <small class="text-muted">
                                <i class="bi bi-person-circle me-1"></i>{{ __('Posted by') }} {{ $announcement->admin->name ?? __('Administrator') }}
                                &middot; {{ $announcement->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $announcements->links() }}
        </div>
    @endif
</div>
@endsection
