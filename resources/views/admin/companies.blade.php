@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Company Management') }}</h1>
            <p class="text-muted mb-0">{{ __('Approve, reject, and manage company accounts') }}</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>{{ __('Dashboard') }}
        </a>
    </div>

    <!-- Filters -->
    <div class="card mb-4 animate-fade-in stagger-1">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">{{ __('All Statuses') }}</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>{{ __('Pending') }}</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                        <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>{{ __('Suspended') }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="{{ __('Search company name or email...') }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    @if(request()->hasAny(['status', 'search']))
                        <a href="{{ route('admin.companies') }}" class="btn btn-ghost">{{ __('Clear Filters') }}</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Companies Table -->
    <div class="card animate-fade-in stagger-2">
        <div class="card-body p-0">
            @if($companies->isEmpty())
                <div class="empty-state py-5">
                    <i class="bi bi-buildings"></i>
                    <h5>{{ __('No Companies Found') }}</h5>
                    <p class="small mb-0">{{ __('No companies match your current filters.') }}</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('Company') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th class="text-center">{{ __('Internships') }}</th>
                                <th class="d-none d-lg-table-cell text-nowrap">{{ __('Registered') }}</th>
                                <th class="text-end">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($companies as $company)
                                <tr>
                                    <td>
                                        <div class="fw-medium">{{ $company->company_name }}</div>
                                        <small class="text-muted d-block">{{ $company->user->name }} &middot; {{ $company->user->email }}</small>
                                        <small class="text-muted"><i class="bi bi-geo-alt"></i> {{ $company->location }}</small>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match($company->user->status) {
                                                'pending' => 'warning',
                                                'active' => 'success',
                                                'suspended' => 'danger',
                                                default => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge badge-{{ $statusClass }}">{{ __($company->user->status) }}</span>
                                    </td>
                                    <td class="text-center">{{ $company->internships->count() }}</td>
                                    <td class="d-none d-lg-table-cell text-nowrap">{{ $company->created_at->format('M d, Y') }}</td>
                                    <td class="text-end">
                                        <div class="d-flex gap-1 justify-content-end">
                                            @if($company->user->status === 'pending')
                                                <form action="{{ route('admin.company.approve', $company) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" title="{{ __('Approve') }}" onclick="return confirm('{{ __('Approve this company?') }}')">
                                                        <i class="bi bi-check"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.company.reject', $company) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger" title="{{ __('Reject') }}" onclick="return confirm('{{ __('Reject this company?') }}')">
                                                        <i class="bi bi-x"></i>
                                                    </button>
                                                </form>
                                            @elseif($company->user->status === 'active')
                                                <form action="{{ route('admin.user.status', $company->user) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <input type="hidden" name="status" value="suspended">
                                                    <button type="submit" class="btn btn-sm btn-warning" title="{{ __('Suspend') }}" onclick="return confirm('{{ __('Suspend this company?') }}')">
                                                        <i class="bi bi-pause"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.user.status', $company->user) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <input type="hidden" name="status" value="active">
                                                    <button type="submit" class="btn btn-sm btn-success" title="{{ __('Activate') }}" onclick="return confirm('{{ __('Activate this company?') }}')">
                                                        <i class="bi bi-play"></i>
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
                <div class="card-footer">
                    <div class="d-flex justify-content-center">
                        {{ $companies->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection