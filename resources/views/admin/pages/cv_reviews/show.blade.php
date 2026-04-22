@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-2 text-gray-800">CV Review Details</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('cv_review.index') }}" class="text-decoration-none">CV Reviews</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Review #{{ $review->id }}</li>
                    </ol>
                </nav>
            </div>
            <a href="{{ route('cv_review.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to List
            </a>
        </div>

        @if (Session::has('done'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i>
                {{ Session::get('done') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <!-- Applicant Info -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-person-badge me-2"></i>Applicant Information
                        </h5>
                        <span class="badge bg-primary">Review #{{ $review->id }}</span>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <div class="mx-auto mb-3 bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center" style="width:64px;height:64px;font-size:1.5rem;font-weight:600;color:#0d6efd;">
                                {{ strtoupper(substr($review->applicant->user->name, 0, 2)) }}
                            </div>
                            <h4>{{ $review->applicant->user->name }}</h4>
                            <p class="text-muted mb-0">{{ $review->applicant->user->email }}</p>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 border rounded">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-briefcase me-2 text-primary"></i>
                                        <h6 class="mb-0">Position</h6>
                                    </div>
                                    <p class="mb-0">{{ $review->applicant->position }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-calendar-check me-2 text-primary"></i>
                                        <h6 class="mb-0">Experience</h6>
                                    </div>
                                    <p class="mb-0">{{ $review->applicant->exp_years }} years</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-telephone me-2 text-primary"></i>
                                        <h6 class="mb-0">Phone</h6>
                                    </div>
                                    <p class="mb-0">{{ $review->applicant->phone }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-geo-alt me-2 text-primary"></i>
                                        <h6 class="mb-0">Address</h6>
                                    </div>
                                    <p class="mb-0">{{ $review->applicant->address }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-mortarboard me-2 text-primary"></i>
                                        <h6 class="mb-0">Education</h6>
                                    </div>
                                    <p class="mb-0">{{ $review->applicant->education }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-linkedin me-2 text-primary"></i>
                                        <h6 class="mb-0">LinkedIn</h6>
                                    </div>
                                    @if($review->applicant->linkedIn)
                                        <a href="{{ $review->applicant->linkedIn }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-box-arrow-up-right me-1"></i>View Profile
                                        </a>
                                    @else
                                        <p class="mb-0 text-muted">Not provided</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Interviews for this review -->
                        @if($review->interviews && $review->interviews->count() > 0)
                        <hr>
                        <h5 class="mb-3"><i class="bi bi-calendar-week me-2"></i>Scheduled Interviews</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($review->interviews as $interview)
                                    <tr>
                                        <td>#{{ $interview->id }}</td>
                                        <td>{{ \Carbon\Carbon::parse($interview->interview_date)->format('M d, Y h:i A') }}</td>
                                        <td>
                                            @if($interview->status == 'Attend')
                                                <span class="badge bg-success">Attended</span>
                                            @elseif($interview->status == 'ABS')
                                                <span class="badge bg-danger">Absent</span>
                                            @elseif($interview->status == 'Late')
                                                <span class="badge bg-warning text-dark">Late</span>
                                            @else
                                                <span class="badge bg-secondary">No Action</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('interview.edit', $interview->id) }}" class="btn btn-sm btn-warning text-white">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Review & Actions Sidebar -->
            <div class="col-lg-4">
                <!-- CV Review Status -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-0 py-3">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-clipboard-check me-2"></i>Review Status
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        @if($review->status == 'accepted')
                            <div class="mb-3">
                                <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="text-success">Accepted</h5>
                        @elseif($review->status == 'rejected')
                            <div class="mb-3">
                                <i class="bi bi-x-circle-fill text-danger" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="text-danger">Rejected</h5>
                        @else
                            <div class="mb-3">
                                <i class="bi bi-hourglass-split text-warning" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="text-warning">Waiting</h5>
                        @endif
                        <hr>
                        <div class="text-start">
                            <h6 class="text-muted small text-uppercase">Notes</h6>
                            <p>{{ $review->notes }}</p>
                        </div>
                    </div>
                </div>

                <!-- Download CV -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-0 py-3">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-file-earmark-pdf me-2"></i>Resume
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 3rem;"></i>
                        <p class="mt-2 text-muted small">Download the applicant's CV</p>
                        <a href="{{ route('applicant.download', $review->applicant->id) }}" class="btn btn-success w-100">
                            <i class="bi bi-download me-1"></i>Download CV
                        </a>
                    </div>
                </div>

                <!-- Schedule Interview -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0 py-3">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-calendar-plus me-2"></i>Schedule Interview
                        </h5>
                    </div>
                    <div class="card-body">
                        <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#interviewModal">
                            <i class="bi bi-plus-circle me-1"></i>Create Interview
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Interview Modal -->
    <div class="modal fade" id="interviewModal" tabindex="-1" aria-labelledby="interviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="interviewModalLabel">
                        <i class="bi bi-calendar-plus me-2"></i>Schedule Interview for {{ $review->applicant->user->name }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" action="{{ route('interview.store', $review->id) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="status" class="form-label">Interview Status</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="" disabled selected>Select Status</option>
                                <option value="noAction">No Action (Scheduled)</option>
                                <option value="Attend">Attended</option>
                                <option value="ABS">Absent</option>
                                <option value="Late">Late</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="interview_date" class="form-label">Interview Date & Time</label>
                            <input type="datetime-local" name="interview_date" id="interview_date" class="form-control" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send me-1"></i>Schedule Interview
                            </button>
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
