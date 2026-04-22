@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">Edit Job Post</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('job_post.index') }}" class="text-decoration-none">Job Posts</a></li>
                    <li class="breadcrumb-item active">Edit #{{ $jobPost->id }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('job_post.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to List
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 py-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle me-3">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <h5 class="card-title mb-0">Edit Position</h5>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('job_post.update', $jobPost->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="title" class="form-label small fw-semibold text-muted text-uppercase">Job Title *</label>
                            <input type="text" class="form-control form-control-lg border-0 bg-light" name="title" id="title"
                                   value="{{ old('title', $jobPost->title) }}" required>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="department" class="form-label small fw-semibold text-muted text-uppercase">Department</label>
                                <input type="text" class="form-control border-0 bg-light" name="department" id="department"
                                       value="{{ old('department', $jobPost->department) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="location" class="form-label small fw-semibold text-muted text-uppercase">Location *</label>
                                <input type="text" class="form-control border-0 bg-light" name="location" id="location"
                                       value="{{ old('location', $jobPost->location) }}" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <label for="type" class="form-label small fw-semibold text-muted text-uppercase">Type *</label>
                                <select name="type" id="type" class="form-select border-0 bg-light" required>
                                    @foreach(['full-time', 'part-time', 'remote', 'contract'] as $t)
                                        <option value="{{ $t }}" {{ old('type', $jobPost->type) == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="status" class="form-label small fw-semibold text-muted text-uppercase">Status *</label>
                                <select name="status" id="status" class="form-select border-0 bg-light" required>
                                    <option value="open" {{ old('status', $jobPost->status) == 'open' ? 'selected' : '' }}>Open</option>
                                    <option value="closed" {{ old('status', $jobPost->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="salary_range" class="form-label small fw-semibold text-muted text-uppercase">Salary</label>
                                <input type="text" class="form-control border-0 bg-light" name="salary_range" id="salary_range"
                                       value="{{ old('salary_range', $jobPost->salary_range) }}">
                            </div>
                            <div class="col-md-3">
                                <label for="deadline" class="form-label small fw-semibold text-muted text-uppercase">Deadline</label>
                                <input type="date" class="form-control border-0 bg-light" name="deadline" id="deadline"
                                       value="{{ old('deadline', $jobPost->deadline ? $jobPost->deadline->format('Y-m-d') : '') }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label small fw-semibold text-muted text-uppercase">Description *</label>
                            <textarea class="form-control border-0 bg-light" name="description" id="description" rows="6" required>{{ old('description', $jobPost->description) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="requirements" class="form-label small fw-semibold text-muted text-uppercase">Requirements *</label>
                            <textarea class="form-control border-0 bg-light" name="requirements" id="requirements" rows="5" required>{{ old('requirements', $jobPost->requirements) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between mt-5">
                            <a href="{{ route('job_post.index') }}" class="btn btn-outline-secondary btn-lg px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="bi bi-check-circle me-2"></i>Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.icon-circle {
    width: 40px; height: 40px;
    background-color: rgba(13, 110, 253, 0.1);
    color: #0d6efd; font-size: 1.25rem;
    display: flex; align-items: center; justify-content: center; border-radius: 50%;
}
</style>
@endsection
