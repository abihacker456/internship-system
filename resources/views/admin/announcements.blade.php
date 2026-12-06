@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Announcements') }}</h1>
            <p class="text-muted mb-0">{{ __('Post system-wide announcements to all users') }}</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>{{ __('Dashboard') }}
        </a>
    </div>

    <!-- Create Announcement -->
    <div class="card mb-4 animate-fade-in stagger-1">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>{{ __('Post New Announcement') }}</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.announcements.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">{{ __('Title') }} <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" class="form-control" required placeholder="{{ __('Announcement title...') }}">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="body" class="form-label">{{ __('Content') }} <span class="text-danger">*</span></label>
                    <textarea id="body" name="body" class="form-control" rows="5" required placeholder="{{ __('Write your announcement...') }}"></textarea>
                    @error('body')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">{{ __('This will be sent as a notification to all active users.') }}</div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send me-1"></i>{{ __('Post Announcement') }}
                </button>
            </form>
        </div>
    </div>

    <!-- Announcements List -->
    <div class="card animate-fade-in stagger-2">
        <div class="card-body p-0">
            @if($announcements->isEmpty())
                <div class="empty-state py-5">
                    <i class="bi bi-megaphone"></i>
                    <h5>{{ __('No Announcements') }}</h5>
                    <p class="small mb-0">{{ __('Post your first announcement above.') }}</p>
                </div>
            @else
                <div class="list-group list-group-flush">
                    @foreach($announcements as $announcement)
                        <div class="list-group-item animate-fade-in" style="animation-delay: {{ $loop->index * 0.05 }}s;">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="mb-1">{{ $announcement->title }}</h5>
                                <div class="btn-group btn-group-sm">
                                    <span class="badge badge-secondary">{{ $announcement->created_at->format('M d, Y H:i') }}</span>
                                    <form action="{{ route('admin.announcements.delete', $announcement) }}" method="POST" style="display:inline;" onsubmit="return confirm('{{ __('Delete this announcement?') }}')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-ghost text-danger" title="{{ __('Delete') }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="text-muted">{{ __('Posted by:') }} {{ $announcement->admin->name }}</small>
                            </div>
                            <div class="announcement-body" style="white-space: pre-line;">
                                {!! $announcement->body !!}
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-center">
                        {{ $announcements->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection