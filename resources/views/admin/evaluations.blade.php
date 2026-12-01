@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Evaluations</h1>
            <p class="text-muted mb-0">Internship performance evaluations submitted by supervisors and companies</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>Dashboard
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.evaluations') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Evaluator Role</label>
                    <select name="role" class="form-select">
                        <option value="">All Roles</option>
                        <option value="supervisor" @selected(request('role') === 'supervisor')>Supervisor</option>
                        <option value="company" @selected(request('role') === 'company')>Company</option>
                        <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if($evaluations->isEmpty())
                <div class="empty-state py-5">
                    <i class="bi bi-clipboard-x"></i>
                    <h5>No Evaluations Found</h5>
                    <p class="small mb-0">Evaluations appear here once supervisors or companies submit them.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Internship</th>
                                <th>Company</th>
                                <th>Evaluator</th>
                                <th>Role</th>
                                <th>Score</th>
                                <th>Average</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($evaluations as $evaluation)
                                @php($average = $averages->get($evaluation->placement_id))
                                <tr>
                                    <td>
                                        <div class="fw-medium">{{ $evaluation->placement->student->user->name ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ $evaluation->placement->student->student_no ?? '' }}</small>
                                    </td>
                                    <td>{{ $evaluation->placement->internship->title ?? 'N/A' }}</td>
                                    <td>{{ $evaluation->placement->internship->company->company_name ?? 'N/A' }}</td>
                                    <td>{{ $evaluation->evaluator->name ?? 'N/A' }}</td>
                                    <td><span class="badge badge-info">{{ ucfirst($evaluation->evaluator_role) }}</span></td>
                                    <td><span class="fw-bold">{{ $evaluation->score }}</span>/100</td>
                                    <td>
                                        @if($average)
                                            <span class="badge badge-primary">{{ number_format($average->avg_score, 1) }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td><small>{{ $evaluation->created_at->format('M d, Y') }}</small></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="mt-4">
        {{ $evaluations->links() }}
    </div>
</div>
@endsection
