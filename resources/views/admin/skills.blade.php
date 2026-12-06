@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Skills Management') }}</h1>
            <p class="text-muted mb-0">{{ __('Manage skills used for matching') }}</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>{{ __('Dashboard') }}
        </a>
    </div>

    <!-- Add Skill Form -->
    <div class="card mb-4 animate-fade-in stagger-1">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.skills.store') }}" class="row g-3">
                @csrf
                <div class="col-md-8">
                    <input type="text" name="name" class="form-control" placeholder="{{ __('Enter skill name (e.g., Laravel, React, Python)') }}" required>
                    @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-plus me-1"></i>{{ __('Add Skill') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Skills Table -->
    <div class="card animate-fade-in stagger-2">
        <div class="card-body p-0">
            @if($skills->isEmpty())
                <div class="empty-state py-5">
                    <i class="bi bi-tags"></i>
                    <h5>{{ __('No Skills Added') }}</h5>
                    <p class="small mb-0">{{ __('Add skills to enable student-internship matching.') }}</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('Skill Name') }}</th>
                                <th>{{ __('Students') }}</th>
                                <th>{{ __('Internships') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($skills as $index => $skill)
                                <tr>
                                    <td>{{ $skills->firstItem() + $index }}</td>
                                    <td>
                                        <span class="fw-medium">{{ $skill->name }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary">{{ $skill->students_count }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-success">{{ $skill->internships_count }}</span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-ghost edit-skill" data-id="{{ $skill->id }}" data-name="{{ $skill->name }}" data-bs-toggle="modal" data-bs-target="#editSkillModal">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form action="{{ route('admin.skills.delete', $skill) }}" method="POST" style="display:inline;" onsubmit="return confirm('{{ __('Delete this skill? It will be removed from all students and internships.') }}')">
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
                        {{ $skills->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Edit Skill Modal -->
<div class="modal fade" id="editSkillModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.skills.update', ':id') }}" id="editSkillForm">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>{{ __('Edit Skill') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="skill_id" id="edit_skill_id">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">{{ __('Skill Name') }} <span class="text-danger">*</span></label>
                        <input type="text" id="edit_name" name="name" class="form-control" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const editModal = document.getElementById('editSkillModal');
    if (editModal) {
        editModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');
            
            document.getElementById('edit_skill_id').value = id;
            document.getElementById('edit_name').value = name;
            
            const form = document.getElementById('editSkillForm');
            form.action = form.action.replace(':id', id);
        });
    }
});
</script>
@endpush