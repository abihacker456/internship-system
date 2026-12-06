@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ __('User Management') }}</h1>
            <p class="text-muted mb-0">{{ __('Manage all system users') }}</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>{{ __('Dashboard') }}
        </a>
    </div>

    <!-- Filters -->
    <div class="card mb-4 animate-fade-in stagger-1">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <select name="role" class="form-select" onchange="this.form.submit()">
                        <option value="">{{ __('All Roles') }}</option>
                        <option value="student" {{ request('role') === 'student' ? 'selected' : '' }}>{{ __('Student') }}</option>
                        <option value="company" {{ request('role') === 'company' ? 'selected' : '' }}>{{ __('Company') }}</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>{{ __('Admin') }}</option>
                        <option value="supervisor" {{ request('role') === 'supervisor' ? 'selected' : '' }}>{{ __('Supervisor') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">{{ __('All Statuses') }}</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>{{ __('Pending') }}</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                        <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>{{ __('Suspended') }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="{{ __('Search name or email...') }}">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    @if(request()->hasAny(['role', 'status', 'search']))
                        <a href="{{ route('admin.users') }}" class="btn btn-ghost w-100">{{ __('Clear') }}</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card animate-fade-in stagger-2">
        <div class="card-body p-0">
            @if($users->isEmpty())
                <div class="empty-state py-5">
                    <i class="bi bi-people"></i>
                    <h5>{{ __('No Users Found') }}</h5>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('User') }}</th>
                                <th>{{ __('Role') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Profile') }}</th>
                                <th>{{ __('Registered') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar avatar-sm">{{ Str::upper($user->name[0]) }}</div>
                                            <div>
                                                <div class="fw-medium">{{ $user->name }}</div>
                                                <small class="text-muted">{{ $user->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ match($user->role) {
                                            'admin' => 'danger',
                                            'company' => 'success',
                                            'supervisor' => 'info',
                                            default => 'primary',
                                        } }}">{{ __(ucfirst($user->role)) }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match($user->status) {
                                                'pending' => 'warning',
                                                'active' => 'success',
                                                'suspended' => 'danger',
                                                default => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge badge-{{ $statusClass }}">{{ __($user->status) }}</span>
                                    </td>
                                    <td>
                                        @if($user->role === 'student' && $user->student)
                                            <span class="badge badge-secondary">{{ $user->student->student_no }}</span>
                                            <span class="badge badge-info ms-1">{{ $user->student->department }}</span>
                                        @elseif($user->role === 'company' && $user->company)
                                            <span class="badge badge-secondary">{{ $user->company->company_name }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <div class="dropdown">
                                                <button class="btn btn-ghost dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                    <i class="bi bi-three-dots"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <form action="{{ route('admin.user.status', $user) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <input type="hidden" name="status" value="active">
                                                            <button type="submit" class="dropdown-item" onclick="return confirm('{{ __('Activate this user?') }}')">
                                                                <i class="bi bi-check-circle me-2"></i>{{ __('Activate') }}
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('admin.user.status', $user) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <input type="hidden" name="status" value="suspended">
                                                            <button type="submit" class="dropdown-item text-warning" onclick="return confirm('{{ __('Suspend this user?') }}')">
                                                                <i class="bi bi-pause-circle me-2"></i>{{ __('Suspend') }}
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('admin.user.status', $user) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <input type="hidden" name="status" value="pending">
                                                            <button type="submit" class="dropdown-item text-info" onclick="return confirm('{{ __('Set to pending?') }}')">
                                                                <i class="bi bi-hourglass me-2"></i>{{ __('Set Pending') }}
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    @if($user->id !== auth()->id())
                                                        <li>
                                                            <form action="{{ route('admin.user.delete', $user) }}" method="POST" class="d-inline">
                                                                @csrf @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('{{ __('Delete this user? This action cannot be undone.') }}')">
                                                                    <i class="bi bi-trash me-2"></i>{{ __('Delete') }}
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-center">
                        {{ $users->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection