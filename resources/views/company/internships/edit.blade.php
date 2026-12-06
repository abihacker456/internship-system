@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('company.internships.index') }}" class="btn btn-ghost mb-2">
                <i class="bi bi-arrow-left me-1"></i>Back to Internships
            </a>
            <h1 class="fw-bold mb-1">{{ __('Edit Internship') }}</h1>
            <p class="text-muted mb-0">{{ __('Update internship details') }}</p>
        </div>
    </div>

    <div class="card animate-fade-in">
        <div class="card-body">
            <form method="POST" action="{{ route('company.internships.update', $internship) }}" id="internshipForm">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-12">
                        <label for="title" class="form-label">Internship Title <span class="text-danger">*</span></label>
                        <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $internship->title) }}" required placeholder="{{ __('e.g., Software Engineering Intern') }}">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea id="description" name="description" class="form-control" rows="5" required placeholder="{{ __('Describe the role, responsibilities, requirements, and benefits...') }}">{{ old('description', $internship->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="department" class="form-label">Department <span class="text-danger">*</span></label>
                        <input type="text" id="department" name="department" class="form-control" value="{{ old('department', $internship->department) }}" required placeholder="{{ __('e.g., Computer Science') }}">
                        @error('department')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="location" class="form-label">Location <span class="text-danger">*</span></label>
                        <input type="text" id="location" name="location" class="form-control" value="{{ old('location', $internship->location) }}" required placeholder="{{ __('e.g., New York, NY') }}">
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="slots" class="form-label">Number of Slots <span class="text-danger">*</span></label>
                        <input type="number" id="slots" name="slots" class="form-control" value="{{ old('slots', $internship->slots) }}" min="1" required>
                        @error('slots')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                        <input type="date" id="start_date" name="start_date" class="form-control" value="{{ old('start_date', $internship->start_date->format('Y-m-d')) }}" required min="{{ now()->format('Y-m-d') }}">
                        @error('start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="deadline" class="form-label">Application Deadline <span class="text-danger">*</span></label>
                        <input type="date" id="deadline" name="deadline" class="form-control" value="{{ old('deadline', $internship->deadline->format('Y-m-d')) }}" required min="{{ now()->format('Y-m-d') }}">
                        @error('deadline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">{{ __('Required Skills') }}</label>
                        <div class="row g-2" id="skillsContainer">
                            @foreach($skills as $skill)
                                <div class="col-md-4 col-sm-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="skills[]" value="{{ $skill->id }}" id="skill_{{ $skill->id }}" {{ in_array($skill->id, $selectedSkills) ? 'checked' : '' }}>
                                        <label class="form-check-label w-100 p-2 border rounded text-center h-100 cursor-pointer" for="skill_{{ $skill->id }}">
                                            {{ $skill->name }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="form-text">Select all skills required for this internship.</div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex gap-3 justify-content-between">
                    <div>
                        <a href="{{ route('company.internships.index') }}" class="btn btn-ghost btn-lg">{{ __('Cancel') }}</a>
                        <a href="{{ route('company.internships.applicants', $internship) }}" class="btn btn-info btn-lg">
                            <i class="bi bi-people me-2"></i>View Applicants
                        </a>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-save me-2"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const startDate = document.getElementById('start_date');
    const deadline = document.getElementById('deadline');

    function updateDeadlineMin() {
        if (startDate.value) {
            deadline.min = startDate.value;
            if (deadline.value && deadline.value < startDate.value) {
                deadline.value = '';
            }
        }
    }

    startDate.addEventListener('change', updateDeadlineMin);
    updateDeadlineMin();
});
</script>
@endpush