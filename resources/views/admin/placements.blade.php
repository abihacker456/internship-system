@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Placements Management') }}</h1>
            <p class="text-muted mb-0">{{ __('Create, manage, and export placements') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">
                <i class="bi bi-arrow-left me-1"></i>{{ __('Dashboard') }}
            </a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPlacementModal">
                <i class="bi bi-plus-circle me-1"></i>{{ __('Create Placement') }}
            </a>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#autoPlacementModal">
                <i class="bi bi-magic me-1"></i>{{ __('Auto Placement') }}
            </button>
            <div class="btn-group">
                <a href="{{ route('admin.placements.export.pdf') }}" class="btn btn-danger">
                    <i class="bi bi-file-earmark-pdf me-1"></i>{{ __('PDF') }}
                </a>
                <a href="{{ route('admin.placements.export.excel') }}" class="btn btn-success">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i>{{ __('CSV') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4 animate-fade-in stagger-1">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">{{ __('All Statuses') }}</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>{{ __('Completed') }}</option>
                        <option value="terminated" {{ request('status') === 'terminated' ? 'selected' : '' }}>{{ __('Terminated') }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="{{ __('Search student or internship...') }}">
                </div>
                <div class="col-md-5 d-flex gap-2">
                    @if(request()->hasAny(['status', 'search']))
                        <a href="{{ route('admin.placements') }}" class="btn btn-ghost">{{ __('Clear') }}</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Placements Table -->
    <div class="card animate-fade-in stagger-2">
        <div class="card-body p-0">
            @if($placements->isEmpty())
                <div class="empty-state py-5">
                    <i class="bi bi-briefcase"></i>
                    <h5>{{ __('No Placements') }}</h5>
                    <p class="small mb-3">{{ __('Create manual placements or run auto-placement.') }}</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPlacementModal">{{ __('Create Placement') }}</button>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('Student') }}</th>
                                <th>{{ __('Internship') }}</th>
                                <th>{{ __('Company') }}</th>
                                <th>{{ __('Supervisor') }}</th>
                                <th>{{ __('Start Date') }}</th>
                                <th>{{ __('End Date') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($placements as $placement)
                                <tr>
                                    <td>
                                        <div class="fw-medium">{{ $placement->student->user->name }}</div>
                                        <small class="text-muted">{{ $placement->student->student_no }} • {{ $placement->student->department }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $placement->internship->title }}</div>
                                        <small class="text-muted">{{ $placement->internship->department }}</small>
                                    </td>
                                    <td>{{ $placement->internship->company->company_name }}</td>
                                    <td>
                                        @if($placement->supervisor)
                                            <div class="fw-medium">{{ $placement->supervisor->name }}</div>
                                            <small class="text-muted">{{ $placement->supervisor->email }}</small>
                                        @else
                                            <span class="text-muted">{{ __('Not assigned') }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $placement->start_date->format('M d, Y') }}</td>
                                    <td>{{ $placement->end_date?->format('M d, Y') ?? 'Ongoing' }}</td>
                                    <td>
                                        @php
                                            $statusClass = match($placement->status) {
                                                'active' => 'success',
                                                'completed' => 'info',
                                                'terminated' => 'danger',
                                                default => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge badge-{{ $statusClass }}">{{ __($placement->status) }}</span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-ghost edit-placement" 
                                                data-id="{{ $placement->id }}"
                                                data-student="{{ $placement->student_id }}"
                                                data-internship="{{ $placement->internship_id }}"
                                                data-supervisor="{{ $placement->supervisor_id ?? '' }}"
                                                data-start="{{ $placement->start_date->format('Y-m-d') }}"
                                                data-end="{{ $placement->end_date?->format('Y-m-d') ?? '' }}"
                                                data-status="{{ $placement->status }}"
                                                data-bs-toggle="modal" data-bs-target="#editPlacementModal">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form action="{{ route('admin.placements.delete', $placement) }}" method="POST" style="display:inline;" onsubmit="return confirm('{{ __("Delete this placement?") }}')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-ghost text-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-center">
                        {{ $placements->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Create Placement Modal -->
<div class="modal fade" id="createPlacementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.placements.store') }}" id="createPlacementForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>{{ __('Create Manual Placement') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="student_id" class="form-label">{{ __('Student') }} <span class="text-danger">*</span></label>
                            <select name="student_id" id="student_id" class="form-select" required>
                                <option value="">{{ __('Select Student') }}</option>
                                @foreach(\App\Models\Student::whereDoesntHave('placement')->whereHas('user', fn($q) => $q->where('status', 'active'))->with('user')->get() as $student)
                                    <option value="{{ $student->id }}">{{ $student->user->name }} ({{ $student->student_no }}) - {{ $student->department }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="internship_id" class="form-label">{{ __('Internship') }} <span class="text-danger">*</span></label>
                            <select name="internship_id" id="internship_id" class="form-select" required>
                                <option value="">{{ __('Select Internship') }}</option>
                                @foreach(\App\Models\Internship::where('status', 'open')->whereHas('company.user', fn($q) => $q->where('status', 'active'))->with('company')->get() as $internship)
                                    <option value="{{ $internship->id }}">{{ $internship->title }} - {{ $internship->company->company_name }} ({{ $internship->slots }} {{ __('slots') }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="supervisor_id" class="form-label">{{ __('Supervisor') }}</label>
                            <select name="supervisor_id" id="supervisor_id" class="form-select">
                                <option value="">{{ __('No Supervisor') }}</option>
                                @foreach($supervisors as $supervisor)
                                    <option value="{{ $supervisor->id }}">{{ $supervisor->name }} ({{ $supervisor->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="start_date" class="form-label">{{ __('Start Date') }} <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" id="start_date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="end_date" class="form-label">{{ __('End Date') }}</label>
                            <input type="date" name="end_date" id="end_date" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>{{ __('Create Placement') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Placement Modal -->
<div class="modal fade" id="editPlacementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.placements.update', ':id') }}" id="editPlacementForm">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>{{ __('Edit Placement') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="placement_id" id="edit_placement_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="edit_supervisor_id" class="form-label">{{ __('Supervisor') }}</label>
                            <select name="supervisor_id" id="edit_supervisor_id" class="form-select">
                                <option value="">{{ __('No Supervisor') }}</option>
                                @foreach($supervisors as $supervisor)
                                    <option value="{{ $supervisor->id }}">{{ $supervisor->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_start_date" class="form-label">{{ __('Start Date') }} <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" id="edit_start_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_end_date" class="form-label">{{ __('End Date') }}</label>
                            <input type="date" name="end_date" id="edit_end_date" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label for="edit_status" class="form-label">{{ __('Status') }} <span class="text-danger">*</span></label>
                            <select name="status" id="edit_status" class="form-select" required>
                                <option value="active">{{ __('Active') }}</option>
                                <option value="completed">{{ __('Completed') }}</option>
                                <option value="terminated">{{ __('Terminated') }}</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('Save Changes') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Auto Placement Modal -->
<div class="modal fade" id="autoPlacementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-magic me-2"></i>{{ __('Auto Placement') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>{{ __('How it works:') }}</strong> The system will match unplaced students to open internships based on the matching algorithm (skills, department, GPA, location, availability). Minimum 50% match required.
                </div>
                <p>{{ __('This will:') }}</p>
                <ul>
                    <li>{{ __('Find all unplaced active students') }}</li>
                    <li>{{ __('Find all open internships with available slots') }}</li>
                    <li>{{ __('Calculate match scores for each combination') }}</li>
                    <li>{{ __('Place students at their best match (if ≥ 50%)') }}</li>
                    <li>{{ __('Update application statuses accordingly') }}</li>
                    <li>{{ __('Send notifications to placed students') }}</li>
                </ul>
                <hr>
                <p class="text-muted small"><strong>{{ __('Note:') }}</strong> {{ __('Students with existing active placements will be skipped.') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                <form action="{{ route('admin.placements.auto') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success" onclick="return confirm('{{ __('Run auto-placement algorithm?') }}')">
                        <i class="bi bi-magic me-1"></i>{{ __('Run Auto Placement') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit placement modal
    const editModal = document.getElementById('editPlacementModal');
    if (editModal) {
        editModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            document.getElementById('edit_placement_id').value = button.getAttribute('data-id');
            document.getElementById('edit_supervisor_id').value = button.getAttribute('data-supervisor') || '';
            document.getElementById('edit_start_date').value = button.getAttribute('data-start');
            document.getElementById('edit_end_date').value = button.getAttribute('data-end') || '';
            document.getElementById('edit_status').value = button.getAttribute('data-status');
            
            const form = document.getElementById('editPlacementForm');
            form.action = form.action.replace(':id', button.getAttribute('data-id'));
        });
    }

    // Date validation
    const startDateInputs = document.querySelectorAll('input[name="start_date"]');
    startDateInputs.forEach(input => {
        input.addEventListener('change', function() {
            const endInput = this.closest('.modal-body').querySelector('input[name="end_date"]');
            if (endInput && endInput.value && endInput.value < this.value) {
                endInput.value = '';
            }
            endInput.min = this.value;
        });
    });
});
</script>
@endpush