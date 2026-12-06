@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ $title }}</h1>
            <p class="text-muted mb-0">{{ __("Evaluate the student's internship performance") }}</p>
        </div>
        <a href="{{ $backRoute }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left me-1"></i>{{ __('Back') }}
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-clipboard-check me-2"></i>{{ __('Evaluation Form') }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ $formAction }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="score" class="form-label">{{ __('Score (0 - 100)') }} <span class="text-danger">*</span></label>
                            <input type="range" class="form-range" id="scoreRange" min="0" max="100" step="1"
                                   value="{{ old('score', $evaluation->score ?? 75) }}"
                                   oninput="document.getElementById('score').value = this.value; document.getElementById('scoreValue').textContent = this.value;">
                            <div class="d-flex align-items-center gap-3 mt-2">
                                <input type="number" id="score" name="score" min="0" max="100"
                                       class="form-control @error('score') is-invalid @enderror"
                                       style="max-width: 120px;"
                                       value="{{ old('score', $evaluation->score ?? 75) }}" required>
                                <span class="fs-4 fw-bold text-primary" id="scoreValue">{{ old('score', $evaluation->score ?? 75) }}</span>
                                <span class="text-muted">/ 100</span>
                            </div>
                            @error('score')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="comments" class="form-label">{{ __('Comments') }}</label>
                            <textarea id="comments" name="comments" rows="5"
                                      class="form-control @error('comments') is-invalid @enderror"
                                      placeholder="Describe the student's strengths, areas for improvement, and overall performance...">{{ old('comments', $evaluation->comments ?? '') }}</textarea>
                            @error('comments')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-1"></i>{{ $evaluation ? __('Update Evaluation') : __('Submit Evaluation') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person me-2"></i>{{ __('Student') }}</h5>
                </div>
                <div class="card-body">
                    <div class="fw-medium">{{ $placement->student->user->name ?? 'N/A' }}</div>
                    <div class="text-muted small mb-3">{{ $placement->student->student_no }} &middot; {{ $placement->student->department }}</div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">{{ __('Company') }}</span>
                        <span class="fw-medium">{{ $placement->internship->company->company_name ?? 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">{{ __('Internship') }}</span>
                        <span class="fw-medium">{{ $placement->internship->title ?? 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">{{ __('Start Date') }}</span>
                        <span>{{ $placement->start_date?->format('M d, Y') ?? 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">{{ __('Status') }}</span>
                        <span class="badge badge-{{ $placement->status === 'active' ? 'success' : 'secondary' }}">{{ __($placement->status) }}</span>
                    </div>
                </div>
            </div>

            @if($placement->evaluations->isNotEmpty())
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>{{ __('Existing Evaluations') }}</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @foreach($placement->evaluations as $item)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-medium">{{ __($item->evaluator_role) }}</div>
                                        <small class="text-muted">{{ $item->evaluator->name ?? 'N/A' }}</small>
                                    </div>
                                    <span class="badge badge-primary">{{ $item->score }}/100</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
