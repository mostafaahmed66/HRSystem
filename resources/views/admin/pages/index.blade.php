
@extends('admin.layouts.app')

@section("content")
<div class="container-fluid p-4">
  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h3 mb-0 text-gray-800">HR Dashboard</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 mb-0">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
      </nav>
    </div>
    <div>
      <a href="{{ route('applicant.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> New Applicant
      </a>
    </div>
  </div>

  <!-- Stats Cards Row -->
  <div class="row g-4 mb-4">
    <!-- Applicants Card -->
    <div class="col-xl-3 col-md-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <div class="d-flex flex-column">
              <h6 class="text-uppercase text-muted fw-normal mb-1">Applicants</h6>
              <h2 class="h1 mb-0 fw-bold">{{ $totalApplicants }}</h2>
            </div>
            <div class="rounded-circle bg-primary bg-opacity-10 p-3">
              <i class="bi bi-people text-primary fs-4"></i>
            </div>
          </div>
          <div class="d-flex align-items-center">
            <span class="badge bg-primary-subtle text-primary me-2">Total</span>
            <span class="text-muted small">registered applicants</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Interviews Card -->
    <div class="col-xl-3 col-md-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <div class="d-flex flex-column">
              <h6 class="text-uppercase text-muted fw-normal mb-1">Interviews</h6>
              <h2 class="h1 mb-0 fw-bold">{{ $totalInterviews }}</h2>
            </div>
            <div class="rounded-circle bg-success bg-opacity-10 p-3">
              <i class="bi bi-calendar-check text-success fs-4"></i>
            </div>
          </div>
          <div class="d-flex align-items-center">
            <span class="badge bg-success-subtle text-success me-2">{{ $attendCount }} Attended</span>
            <span class="text-muted small">{{ $noActionCount }} pending</span>
          </div>
        </div>
      </div>
    </div>

    <!-- CV Reviews Card -->
    <div class="col-xl-3 col-md-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <div class="d-flex flex-column">
              <h6 class="text-uppercase text-muted fw-normal mb-1">CV Reviews</h6>
              <h2 class="h1 mb-0 fw-bold">{{ $totalCvReviews }}</h2>
            </div>
            <div class="rounded-circle bg-warning bg-opacity-10 p-3">
              <i class="bi bi-file-earmark-text text-warning fs-4"></i>
            </div>
          </div>
          <div class="d-flex align-items-center">
            <span class="badge bg-warning-subtle text-warning me-2">{{ $waitingCount }} Waiting</span>
            <span class="text-muted small">pending review</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Accepted Card -->
    <div class="col-xl-3 col-md-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <div class="d-flex flex-column">
              <h6 class="text-uppercase text-muted fw-normal mb-1">Accepted</h6>
              <h2 class="h1 mb-0 fw-bold">{{ $acceptedCount }}</h2>
            </div>
            <div class="rounded-circle bg-info bg-opacity-10 p-3">
              <i class="bi bi-person-check text-info fs-4"></i>
            </div>
          </div>
          <div class="d-flex align-items-center">
            <span class="badge bg-danger-subtle text-danger me-2">{{ $rejectedCount }} Rejected</span>
            <span class="text-muted small">total decisions</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Job Board Stats Row -->
  <div class="row g-4 mb-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title mb-0"><i class="bi bi-megaphone me-2"></i>Job Board</h5>
            <a href="{{ route('job_post.index') }}" class="btn btn-sm btn-primary">
              <i class="bi bi-plus-circle me-1"></i>Manage Posts
            </a>
          </div>
          <div class="row g-3">
            <div class="col-md-3 text-center">
              <h3 class="fw-bold mb-0">{{ $totalJobPosts }}</h3>
              <small class="text-muted">Total Posts</small>
            </div>
            <div class="col-md-3 text-center">
              <h3 class="fw-bold text-success mb-0">{{ $openJobPosts }}</h3>
              <small class="text-muted">Open Positions</small>
            </div>
            <div class="col-md-3 text-center">
              <h3 class="fw-bold text-primary mb-0">{{ $totalApplications }}</h3>
              <small class="text-muted">Applications</small>
            </div>
            <div class="col-md-3 text-center">
              <h3 class="fw-bold text-warning mb-0">{{ $pendingApplications }}</h3>
              <small class="text-muted">Pending Review</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <!-- Left Column -->
    <div class="col-lg-8">
      <!-- Recent Applicants Table -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">Recent Applicants</h5>
          <a href="{{ route('applicant.index') }}" class="btn btn-sm btn-light">View All</a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="bg-light">
                <tr>
                  <th class="ps-4">#</th>
                  <th>Applicant</th>
                  <th>Position</th>
                  <th>Applied Date</th>
                  <th>Status</th>
                  <th class="text-end pe-4">Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($recentApplicants as $applicant)
                <tr>
                  <td class="ps-4">#{{ $applicant->id }}</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar avatar-sm me-2 bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:0.75rem;font-weight:600;">
                        {{ strtoupper(substr($applicant->user->name, 0, 2)) }}
                      </div>
                      <div>
                        <span class="d-block">{{ $applicant->user->name }}</span>
                        <small class="text-muted">{{ $applicant->user->email }}</small>
                      </div>
                    </div>
                  </td>
                  <td>{{ $applicant->position }}</td>
                  <td>{{ $applicant->created_at->format('M d, Y') }}</td>
                  <td>
                    @if($applicant->cvReview)
                      @if($applicant->cvReview->status == 'accepted')
                        <span class="badge rounded-pill bg-success-subtle text-success">Accepted</span>
                      @elseif($applicant->cvReview->status == 'rejected')
                        <span class="badge rounded-pill bg-danger-subtle text-danger">Rejected</span>
                      @else
                        <span class="badge rounded-pill bg-warning-subtle text-warning">Under Review</span>
                      @endif
                    @else
                      <span class="badge rounded-pill bg-secondary-subtle text-secondary">Not Reviewed</span>
                    @endif
                  </td>
                  <td class="text-end pe-4">
                    <a href="{{ route('applicant.show', $applicant->id) }}" class="btn btn-sm btn-light">
                      <i class="bi bi-eye"></i>
                    </a>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="text-center py-4 text-muted">No applicants yet.</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
        <div class="card-footer bg-transparent border-0 text-center">
          <a href="{{ route('applicant.index') }}" class="text-decoration-none">View all applicants</a>
        </div>
      </div>

      <!-- Recent Job Board Applications Table -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0"><i class="bi bi-briefcase me-2 text-primary"></i>Recent Job Applications</h5>
          <a href="{{ route('job_post.index') }}" class="btn btn-sm btn-light">Manage Jobs</a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="bg-light">
                <tr>
                  <th class="ps-4">Candidate</th>
                  <th>Job Post</th>
                  <th>Applied On</th>
                  <th>Status</th>
                  <th class="text-end pe-4">Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($recentJobApplications as $app)
                <tr>
                  <td class="ps-4">
                    <div class="d-flex align-items-center">
                      <div class="avatar avatar-sm me-2 bg-info-subtle rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:0.75rem;font-weight:600;">
                        {{ strtoupper(substr($app->applicant_name, 0, 2)) }}
                      </div>
                      <div>
                        <span class="d-block">{{ $app->applicant_name }}</span>
                        <small class="text-muted">{{ $app->applicant_email }}</small>
                      </div>
                    </div>
                  </td>
                  <td>{{ $app->jobPost->title ?? 'N/A' }}</td>
                  <td>{{ $app->created_at->format('M d, Y') }}</td>
                  <td>
                    @php
                        $statusColors = [
                            'pending' => 'secondary',
                            'reviewed' => 'info',
                            'shortlisted' => 'primary',
                            'rejected' => 'danger',
                            'accepted' => 'success',
                        ];
                    @endphp
                    <span class="badge rounded-pill bg-{{ $statusColors[$app->status] ?? 'secondary' }}-subtle text-{{ $statusColors[$app->status] ?? 'secondary' }}">
                        {{ ucfirst($app->status) }}
                    </span>
                  </td>
                  <td class="text-end pe-4">
                    <a href="{{ route('job_post.show', $app->job_post_id) }}" class="btn btn-sm btn-primary">
                      Review
                    </a>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="5" class="text-center py-4 text-muted">No public job applications yet.</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Recent Interviews Table -->
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">Recent Interviews</h5>
          <a href="{{ route('interview.index') }}" class="btn btn-sm btn-light">View All</a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="bg-light">
                <tr>
                  <th class="ps-4">ID</th>
                  <th>Candidate</th>
                  <th>Date & Time</th>
                  <th>Status</th>
                  <th class="text-end pe-4">Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($upcomingInterviews as $interview)
                <tr>
                  <td class="ps-4">#{{ $interview->id }}</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar avatar-sm me-2 bg-success-subtle rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:0.75rem;font-weight:600;">
                        {{ strtoupper(substr($interview->cvReview->applicant->user->name ?? 'NA', 0, 2)) }}
                      </div>
                      <span>{{ $interview->cvReview->applicant->user->name ?? 'N/A' }}</span>
                    </div>
                  </td>
                  <td>
                    <div class="d-flex align-items-center">
                      <i class="bi bi-calendar-event me-2 text-muted"></i>
                      {{ \Carbon\Carbon::parse($interview->interview_date)->format('M d, Y h:i A') }}
                    </div>
                  </td>
                  <td>
                    @if($interview->status == 'Attend')
                      <span class="badge rounded-pill bg-success-subtle text-success">Attended</span>
                    @elseif($interview->status == 'ABS')
                      <span class="badge rounded-pill bg-danger-subtle text-danger">Absent</span>
                    @elseif($interview->status == 'Late')
                      <span class="badge rounded-pill bg-warning-subtle text-warning">Late</span>
                    @else
                      <span class="badge rounded-pill bg-secondary-subtle text-secondary">No Action</span>
                    @endif
                  </td>
                  <td class="text-end pe-4">
                    <a href="{{ route('interview.edit', $interview->id) }}" class="btn btn-sm btn-primary">Edit</a>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="5" class="text-center py-4 text-muted">No interviews scheduled yet.</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
        <div class="card-footer bg-transparent border-0 text-center">
          <a href="{{ route('interview.index') }}" class="text-decoration-none">View all interviews</a>
        </div>
      </div>
    </div>

    <!-- Right Column -->
    <div class="col-lg-4">
      <!-- Hiring Pipeline Overview -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent border-0">
          <h5 class="card-title mb-0">Hiring Pipeline</h5>
        </div>
        <div class="card-body">
          <div class="mb-3">
            <div class="d-flex justify-content-between mb-1">
              <span class="small fw-semibold">Accepted</span>
              <span class="small text-muted">{{ $acceptedCount }}</span>
            </div>
            <div class="progress" style="height: 8px;">
              <div class="progress-bar bg-success" style="width: {{ $totalCvReviews > 0 ? ($acceptedCount / $totalCvReviews * 100) : 0 }}%"></div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex justify-content-between mb-1">
              <span class="small fw-semibold">Waiting</span>
              <span class="small text-muted">{{ $waitingCount }}</span>
            </div>
            <div class="progress" style="height: 8px;">
              <div class="progress-bar bg-warning" style="width: {{ $totalCvReviews > 0 ? ($waitingCount / $totalCvReviews * 100) : 0 }}%"></div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex justify-content-between mb-1">
              <span class="small fw-semibold">Rejected</span>
              <span class="small text-muted">{{ $rejectedCount }}</span>
            </div>
            <div class="progress" style="height: 8px;">
              <div class="progress-bar bg-danger" style="width: {{ $totalCvReviews > 0 ? ($rejectedCount / $totalCvReviews * 100) : 0 }}%"></div>
            </div>
          </div>
          <hr>
          <div class="mb-3">
            <div class="d-flex justify-content-between mb-1">
              <span class="small fw-semibold">Interviews - Attended</span>
              <span class="small text-muted">{{ $attendCount }}</span>
            </div>
            <div class="progress" style="height: 8px;">
              <div class="progress-bar bg-info" style="width: {{ $totalInterviews > 0 ? ($attendCount / $totalInterviews * 100) : 0 }}%"></div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex justify-content-between mb-1">
              <span class="small fw-semibold">Interviews - Absent</span>
              <span class="small text-muted">{{ $absCount }}</span>
            </div>
            <div class="progress" style="height: 8px;">
              <div class="progress-bar bg-danger" style="width: {{ $totalInterviews > 0 ? ($absCount / $totalInterviews * 100) : 0 }}%"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pending CV Reviews Widget -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent border-0">
          <h5 class="card-title mb-0">Pending CV Reviews</h5>
        </div>
        <div class="card-body p-0">
          <ul class="list-group list-group-flush">
            @forelse ($pendingReviews as $review)
            <li class="list-group-item border-0 py-3">
              <div class="d-flex align-items-center">
                <div class="avatar avatar-sm bg-warning-subtle text-warning rounded-circle me-3 d-flex align-items-center justify-content-center" style="width:36px;height:36px;font-size:0.75rem;font-weight:600;">
                  {{ strtoupper(substr($review->applicant->user->name, 0, 2)) }}
                </div>
                <div class="flex-grow-1">
                  <h6 class="mb-0">{{ $review->applicant->user->name }}</h6>
                  <p class="text-muted small mb-0">{{ $review->applicant->position }}</p>
                </div>
                <a href="{{ route('cv_review.show', $review->id) }}" class="btn btn-sm btn-outline-primary">Review</a>
              </div>
            </li>
            @empty
            <li class="list-group-item border-0 py-4 text-center text-muted">
              No pending reviews.
            </li>
            @endforelse
          </ul>
        </div>
        <div class="card-footer bg-transparent border-0 text-center">
          <a href="{{ route('cv_review.index') }}" class="text-decoration-none">View all CV reviews</a>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0">
          <h5 class="card-title mb-0">Quick Actions</h5>
        </div>
        <div class="card-body">
          <div class="d-grid gap-2">
            <a href="{{ route('applicant.create') }}" class="btn btn-primary">
              <i class="bi bi-person-plus me-2"></i>Add New Applicant
            </a>
            <a href="{{ route('user.create') }}" class="btn btn-outline-primary">
              <i class="bi bi-person-gear me-2"></i>Add New User
            </a>
            <a href="{{ route('cv_review.index') }}" class="btn btn-outline-warning">
              <i class="bi bi-file-earmark-check me-2"></i>Review CVs
            </a>
            <a href="{{ route('interview.index') }}" class="btn btn-outline-success">
              <i class="bi bi-calendar-week me-2"></i>Manage Interviews
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
