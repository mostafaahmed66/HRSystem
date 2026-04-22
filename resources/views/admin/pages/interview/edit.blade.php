@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-2 text-gray-800">Edit Interview</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('interview.index') }}" class="text-decoration-none">Interviews</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Interview #{{ $interview->id }}</li>
                    </ol>
                </nav>
            </div>
            <a href="{{ route('interview.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to Interviews
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                            <h5 class="card-title mb-0">Interview Details</h5>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <!-- Candidate info (read-only) -->
                        @if($interview->cvReview && $interview->cvReview->applicant)
                        <div class="mb-4 p-3 bg-light rounded">
                            <h6 class="text-muted small text-uppercase mb-2">Candidate</h6>
                            <p class="mb-0 fw-semibold">{{ $interview->cvReview->applicant->user->name ?? 'N/A' }}</p>
                            <small class="text-muted">{{ $interview->cvReview->applicant->position ?? 'N/A' }}</small>
                        </div>
                        @endif

                        <form action="{{ route('interview.update', $interview->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <input type="hidden" name="cv_review_id" value="{{ $interview->cv_review_id }}">

                            <div class="mb-4">
                                <label for="status" class="form-label small fw-semibold text-muted text-uppercase">Status</label>
                                <select name="status" id="status" class="form-select form-select-lg border-0 bg-light" required>
                                    <option value="noAction" {{ $interview->status == 'noAction' ? 'selected' : '' }}>No Action</option>
                                    <option value="Attend" {{ $interview->status == 'Attend' ? 'selected' : '' }}>Attended</option>
                                    <option value="ABS" {{ $interview->status == 'ABS' ? 'selected' : '' }}>Absent</option>
                                    <option value="Late" {{ $interview->status == 'Late' ? 'selected' : '' }}>Late</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="interview_date" class="form-label small fw-semibold text-muted text-uppercase">Interview Date & Time</label>
                                <input type="datetime-local" class="form-control form-control-lg border-0 bg-light"
                                       name="interview_date" id="interview_date"
                                       value="{{ \Carbon\Carbon::parse($interview->interview_date)->format('Y-m-d\TH:i') }}" required>
                            </div>

                            <div class="d-flex justify-content-between mt-5">
                                <a href="{{ route('interview.index') }}" class="btn btn-outline-secondary btn-lg px-4">
                                    <i class="bi bi-x-circle me-2"></i>Cancel
                                </a>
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
    width: 40px;
    height: 40px;
    background-color: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    font-size: 1.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
}
</style>
@endsection
