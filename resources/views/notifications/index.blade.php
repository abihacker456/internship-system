@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Notifications') }}</h1>
            <p class="text-muted mb-0">
                {{ $unreadCount }} {{ __('unread of') }} {{ $notifications->total() }} {{ __('total') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            @if($unreadCount > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-check2-all me-1"></i>{{ __('Mark All Read') }}
                    </button>
                </form>
            @endif
            <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="btn btn-ghost">
                <i class="bi bi-arrow-left me-1"></i>{{ __('Dashboard') }}
            </a>
        </div>
    </div>

    @if($notifications->isEmpty())
        <div class="card">
            <div class="card-body py-5">
                <div class="empty-state">
                    <i class="bi bi-bell-slash"></i>
                    <h5>{{ __('No Notifications') }}</h5>
                    <p class="small mb-0">{{ __("You're all caught up.") }}</p>
                </div>
            </div>
        </div>
    @else
        <div class="card">
            <div class="list-group list-group-flush">
                @foreach($notifications as $notification)
                    <div class="list-group-item d-flex align-items-start gap-3 {{ $notification->is_read ? '' : 'bg-light' }}">
                        <div class="avatar avatar-sm flex-shrink-0 mt-1" style="background: var(--primary-bg); color: var(--primary);">
                            <i class="bi bi-bell"></i>
                        </div>
                        <div class="flex-grow-1">
                            <p class="mb-1 {{ $notification->is_read ? 'text-muted' : 'fw-medium' }}">
                                {{ $notification->message }}
                            </p>
                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                        @if(!$notification->is_read)
                            <form action="{{ route('notifications.read', $notification) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-ghost" title="{{ __('Mark as read') }}">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                        @else
                            <span class="badge badge-secondary">{{ __('Read') }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-4">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
