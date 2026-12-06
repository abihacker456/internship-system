@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold mb-1">{{ __('Profile Settings') }}</h1>
            <p class="text-muted mb-0">{{ __('Manage your personal information and preferences') }}</p>
        </div>
        <a href="{{ route('student.dashboard') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>{{ __('Back to Dashboard') }}
        </a>
    </div>

    <div class="row g-4">
        <!-- Profile Form -->
        <div class="col-lg-8">
            <div class="card animate-fade-in stagger-1">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-person me-2"></i>{{ __('Personal Information') }}</h5>
                    @if($student->exists)
                        <span class="badge badge-success">{{ __('Profile Saved') }}</span>
                    @else
                        <span class="badge badge-warning">{{ __('New Profile') }}</span>
                    @endif
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('student.profile.update') }}" enctype="multipart/form-data" id="profileForm">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="student_no" class="form-label">{{ __('Student Number') }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-badge"></i></span>
                                    <input type="text" id="student_no" name="student_no" class="form-control @error('student_no') is-invalid @enderror" value="{{ $student->student_no ?? old('student_no') }}" required placeholder="{{ __('STU2024001') }}">
                                </div>
                                @error('student_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="department" class="form-label">{{ __('Department') }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-buildings"></i></span>
                                    <input type="text" id="department" name="department" class="form-control @error('department') is-invalid @enderror" value="{{ $student->department ?? old('department') }}" required placeholder="{{ __('Computer Science') }}">
                                </div>
                                @error('department')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="gpa" class="form-label">{{ __('GPA') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-award"></i></span>
                                    <input type="number" step="0.01" min="0" max="4" id="gpa" name="gpa" class="form-control @error('gpa') is-invalid @enderror" value="{{ $student->gpa ?? old('gpa') }}" placeholder="3.75">
                                </div>
                                @error('gpa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">{{ __('Scale: 0.00 - 4.00') }}</div>
                            </div>

                            <div class="col-md-4">
                                <label for="preferred_location" class="form-label">{{ __('Preferred Location') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                    <input type="text" id="preferred_location" name="preferred_location" class="form-control @error('preferred_location') is-invalid @enderror" value="{{ $student->preferred_location ?? old('preferred_location') }}" placeholder="{{ __('New York, NY') }}">
                                </div>
                                @error('preferred_location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="available_from" class="form-label">{{ __('Available From') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                                    <input type="date" id="available_from" name="available_from" class="form-control @error('available_from') is-invalid @enderror" value="{{ $student->available_from ? $student->available_from->format('Y-m-d') : old('available_from') }}">
                                </div>
                                @error('available_from')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="mb-4">
                            <label class="form-label">{{ __('Skills') }}</label>
                            <p class="form-text mt-0 mb-3">{{ __('Select the skills you have. These are used to calculate your match score against internship requirements.') }}</p>
                            @if($skills->isEmpty())
                                <div class="alert alert-info border-0 mb-0">
                                    <i class="bi bi-info-circle me-2"></i>{{ __('No skills are available yet. Please contact an administrator.') }}
                                </div>
                            @else
                                <div class="row g-2">
                                    @foreach($skills as $skill)
                                        <div class="col-md-4 col-6">
                                            <div class="form-check p-2 bg-light rounded">
                                                <input class="form-check-input" type="checkbox" name="skills[]"
                                                       id="skill-{{ $skill->id }}" value="{{ $skill->id }}"
                                                       @checked(in_array($skill->id, old('skills', $selectedSkills)))>
                                                <label class="form-check-label w-100" for="skill-{{ $skill->id }}">
                                                    {{ $skill->name }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @error('skills')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <div class="mb-4">
                            <label class="form-label">{{ __('CV / Resume') }} <span class="text-danger">*</span></label>
                            @if($student->cv_path)
                                <div class="d-flex align-items-center gap-3 p-3 bg-light rounded mb-3">
                                    <div class="avatar avatar-md" style="background: var(--primary-bg); color: var(--primary);"><i class="bi bi-file-earmark-pdf"></i></div>
                                    <div class="flex-grow-1">
                                        <div class="fw-medium">{{ basename($student->cv_path) }}</div>
                                        <small class="text-muted">{{ __('Currently uploaded') }}</small>
                                    </div>
                                    <a href="{{ route('student.cv.download') }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-download me-1"></i>{{ __('Download') }}
                                    </a>
                                </div>
                            @else
                                <div class="alert alert-info border-0">
                                    <i class="bi bi-info-circle me-2"></i>{{ __('No CV uploaded yet. Please upload your resume (PDF only, max 2MB).') }}
                                </div>
                            @endif
                            <input type="file" id="cv" name="cv" class="form-control @error('cv') is-invalid @enderror" accept=".pdf">
                            @error('cv')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">{{ __('Upload a new CV to replace the current one. PDF only, maximum 2MB.') }}</div>
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save me-2"></i>{{ __('Save Profile') }}
                            </button>
                            <a href="{{ route('student.dashboard') }}" class="btn btn-ghost btn-lg">{{ __('Cancel') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Skills Sidebar -->
        <div class="col-lg-4">
            <div class="card animate-fade-in stagger-2">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-tags me-2"></i>{{ __('Your Skills') }}</h5>
                    @if($student->skills->isNotEmpty())
                        <span class="badge badge-primary">{{ $student->skills->count() }} {{ __('Skills') }}</span>
                    @endif
                </div>
                <div class="card-body">
                    @if($student->skills->isEmpty())
                        <div class="empty-state py-4">
                            <i class="bi bi-tag"></i>
                            <h6>{{ __('No Skills Added') }}</h6>
                            <p class="small">{{ __("Ask an admin to add skills to the system, then they'll appear here for selection.") }}</p>
                        </div>
                    @else
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($student->skills as $skill)
                                <span class="badge badge-primary d-inline-flex align-items-center gap-1">
                                    {{ $skill->name }}
                                    <i class="bi bi-check-lg"></i>
                                </span>
                            @endforeach
                        </div>
                        <div class="mt-3 p-3 bg-light rounded">
                            <small class="text-muted">
                                <i class="bi bi-lightbulb me-1"></i>Use the Skills checkboxes in the form to add or remove skills, then save your profile.
                            </small>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Profile Completion Progress -->
            <div class="card mt-4 animate-fade-in stagger-3">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>{{ __('Profile Completion') }}</h5>
                </div>
                <div class="card-body">
                    @php
                        $fields = [
                            'student_no' => !empty($student->student_no),
                            'department' => !empty($student->department),
                            'gpa' => !empty($student->gpa),
                            'preferred_location' => !empty($student->preferred_location),
                            'available_from' => !empty($student->available_from),
                            'cv_path' => !empty($student->cv_path),
                        ];
                        $completed = array_sum(array_values($fields));
                        $total = count($fields);
                        $percentage = round(($completed / $total) * 100);
                    @endphp

                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-medium">{{ $percentage }}% {{ __('Complete') }}</span>
                            <span class="text-muted">{{ $completed }}/{{ $total }} {{ __('fields') }}</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-{{ $percentage === 100 ? 'success' : 'primary' }}" role="progressbar" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>

                    <div class="row g-2">
                        @foreach($fields as $field => $done)
                            <div class="col-6">
                                <div class="d-flex align-items-center gap-2 p-2 bg-light rounded">
                                    <i class="bi {{ $done ? 'bi-check-circle-fill text-success' : 'bi-x-circle text-danger' }}"></i>
                                    <small class="fw-medium">{{ ucfirst(str_replace('_', ' ', $field)) }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection