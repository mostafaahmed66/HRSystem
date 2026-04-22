@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-2 text-gray-800">Interview Details</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('interview.index') }}" class="text-decoration-none">Interviews</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Interview #{{ $interview->id }}</li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('interview.index') }}" class="btn btn-outline-secondary me-2">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
                <a href="{{ route('interview.edit', $interview->id) }}" class="btn btn-warning text-white">
                    <i class="bi bi-pencil"></i> Edit
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Interview Info Card -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-calendar-event me-2"></i>Interview Information
                        </h5>
                        <span class="badge bg-primary">ID: {{ $interview->id }}</span>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="p-3 border rounded">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-calendar-check me-2 text-primary"></i>
                                        <h6 class="mb-0">Interview Date</h6>
                                    </div>
                                    <p class="mb-0 fs-5">{{ \Carbon\Carbon::parse($interview->interview_date)->format('M d, Y') }}</p>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($interview->interview_date)->format('h:i A') }}</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-flag me-2 text-primary"></i>
                                        <h6 class="mb-0">Status</h6>
                                    </div>
                                    @if($interview->status == 'Attend')
                                        <span class="badge rounded-pill bg-success fs-6">Attended</span>
                                    @elseif($interview->status == 'ABS')
                                        <span class="badge rounded-pill bg-danger fs-6">Absent</span>
                                    @elseif($interview->status == 'Late')
                                        <span class="badge rounded-pill bg-warning text-dark fs-6">Late</span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary fs-6">No Action</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-clock me-2 text-primary"></i>
                                        <h6 class="mb-0">Created At</h6>
                                    </div>
                                    <p class="mb-0">{{ $interview->created_at->format('M d, Y h:i A') }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-arrow-repeat me-2 text-primary"></i>
                                        <h6 class="mb-0">Last Updated</h6>
                                    </div>
                                    <p class="mb-0">{{ $interview->updated_at->format('M d, Y h:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Candidate Info Sidebar -->
            <div class="col-lg-4">
                @if($interview->cvReview && $interview->cvReview->applicant)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-0 py-3">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-person me-2"></i>Candidate Info
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="mx-auto mb-3 bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center" style="width:64px;height:64px;font-size:1.5rem;font-weight:600;color:#0d6efd;">
                            {{ strtoupper(substr($interview->cvReview->applicant->user->name, 0, 2)) }}
                        </div>
                        <h5>{{ $interview->cvReview->applicant->user->name }}</h5>
                        <p class="text-muted mb-1">{{ $interview->cvReview->applicant->user->email }}</p>
                        <span class="badge bg-info">{{ $interview->cvReview->applicant->position }}</span>

                        <hr>

                        <div class="text-start">
                            <p class="mb-2"><i class="bi bi-briefcase me-2 text-muted"></i>{{ $interview->cvReview->applicant->exp_years }} years experience</p>
                            <p class="mb-2"><i class="bi bi-telephone me-2 text-muted"></i>{{ $interview->cvReview->applicant->phone }}</p>
                            <p class="mb-2"><i class="bi bi-mortarboard me-2 text-muted"></i>{{ $interview->cvReview->applicant->education }}</p>
                        </div>

                        <div class="d-grid gap-2 mt-3">
                            <a href="{{ route('applicant.show', $interview->cvReview->applicant->id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye me-1"></i>View Full Profile
                            </a>
                        </div>
                    </div>
                </div>

                <!-- CV Review Status -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0 py-3">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-file-earmark-check me-2"></i>CV Review
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Status:</span>
                            @if($interview->cvReview->status == 'accepted')
                                <span class="badge bg-success">Accepted</span>
                            @elseif($interview->cvReview->status == 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @else
                                <span class="badge bg-warning text-dark">Waiting</span>
                            @endif
                        </div>
                        <p class="text-muted small mb-0"><strong>Notes:</strong> {{ $interview->cvReview->notes }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

<style>
.profile-info-card {
    transition: all 0.3s ease;
}
.profile-info-card:hover {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    transform: translateY(-2px);
}
</style>
@endsection
