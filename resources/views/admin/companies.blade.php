@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Company Management</h1>
            <p class="text-muted mb-0">Approve, reject, and manage company accounts</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>Dashboard
        </a>
    </div>

    <!-- Filters -->
    <div class="card mb-4 animate-fade-in stagger-1">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Search company name or email...">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    @if(request()->hasAny(['status', 'search']))
                        <a href="{{ route('admin.companies') }}" class="btn btn-ghost">Clear Filters</a>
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
                    <i class="bi bi-building"></i>
                    <h5>No Companies Found</h5>
                    <p class="small mb-0">No companies match your current filters.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Contact</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Internships</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($companies as $company)
                                <tr>
                                    <td>
                                        <div class="fw-medium">{{ $company->company_name }}</div>
                                        <small class="text-muted">{{ Str::limit($company->description, 50) }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $company->user->name }}</div>
                                        <small class="text-muted">{{ $company->user->email }}</small>
                                    </td>
                                    <td>{{ $company->location }}</td>
                                    <td>
                                        @php
                                            $statusClass = match($company->user->status) {
                                                'pending' => 'warning',
                                                'active' => 'success',
                                                'suspended' => 'danger',
                                                default => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge badge-{{ $statusClass }}">{{ ucfirst($company->user->status) }}</span>
                                    </td>
                                    <td>{{ $company->internships->count() }}</td>
                                    <td>{{ $company->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            @if($company->user->status === 'pending')
                                                <form action="{{ route('admin.company.approve', $company) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success" title="Approve" onclick="return confirm('Approve this company?')">
                                                        <i class="bi bi-check"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.company.reject', $company) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger" title="Reject" onclick="return confirm('Reject this company?')">
                                                        <i class="bi bi-x"></i>
                                                    </button>
                                                </form>
                                            @elseif($company->user->status === 'active')
                                                <form action="{{ route('admin.user.status', $company->user) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <input type="hidden" name="status" value="suspended">
                                                    <button type="submit" class="btn btn-warning" title="Suspend" onclick="return confirm('Suspend this company?')">
                                                        <i class="bi bi-pause"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.user.status', $company->user) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <input type="hidden" name="status" value="active">
                                                    <button type="submit" class="btn btn-success" title="Activate" onclick="return confirm('Activate this company?')">
                                                        <i class="bi bi-play"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            <a href="{{ route('admin.placements') }}?company={{ $company->id }}" class="btn btn-info" title="View Placements">
                                                <i class="bi bi-people"></i>
                                            </a>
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