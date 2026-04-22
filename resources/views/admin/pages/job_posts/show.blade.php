@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">{{ $jobPost->title }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('job_post.index') }}" class="text-decoration-none">Job Posts</a></li>
                    <li class="breadcrumb-item active">#{{ $jobPost->id }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('job_post.index') }}" class="btn btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i> Back
            </a>
            <a href="{{ route('job_post.edit', $jobPost->id) }}" class="btn btn-warning text-white">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
    </div>

    @if (Session::has('done'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i>{{ Session::get('done') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Job Details -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h3 class="fw-bold mb-2">{{ $jobPost->title }}</h3>
                            <div class="d-flex gap-3 text-muted">
                                <span><i class="bi bi-geo-alt me-1"></i>{{ $jobPost->location }}</span>
                                <span><i class="bi bi-briefcase me-1"></i>{{ ucfirst($jobPost->type) }}</span>
                                @if($jobPost->department)
                                    <span><i class="bi bi-building me-1"></i>{{ $jobPost->department }}</span>
                                @endif
                            </div>
                        </div>
                        @if($jobPost->status == 'open')
                            <span class="badge bg-success fs-6 py-2 px-3">Open</span>
                        @else
                            <span class="badge bg-danger fs-6 py-2 px-3">Closed</span>
                        @endif
                    </div>

                    @if($jobPost->salary_range)
                    <div class="mb-4 p-3 bg-light rounded">
                        <i class="bi bi-cash-stack me-2 text-success"></i>
                        <strong>Salary:</strong> {{ $jobPost->salary_range }}
                    </div>
                    @endif

                    <h5 class="fw-bold mt-4 mb-3"><i class="bi bi-file-text me-2"></i>Job Description</h5>
                    <div class="mb-4" style="white-space: pre-line;">{{ $jobPost->description }}</div>

                    <h5 class="fw-bold mt-4 mb-3"><i class="bi bi-list-check me-2"></i>Requirements</h5>
                    <div style="white-space: pre-line;">{{ $jobPost->requirements }}</div>

                    <hr>
                    <div class="d-flex justify-content-between text-muted small">
                        <span><i class="bi bi-person me-1"></i>Posted by {{ $jobPost->postedBy->name }}</span>
                        <span><i class="bi bi-clock me-1"></i>{{ $jobPost->created_at->format('M d, Y') }}</span>
                        @if($jobPost->deadline)
                            <span class="{{ $jobPost->isExpired() ? 'text-danger' : '' }}">
                                <i class="bi bi-calendar-event me-1"></i>Deadline: {{ $jobPost->deadline->format('M d, Y') }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Applications Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-people me-2"></i>Applications
                        <span class="badge bg-primary rounded-pill ms-2">{{ $jobPost->applications->count() }}</span>
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Applicant</th>
                                    <th>Education</th>
                                    <th>Experience</th>
                                    <th>Applied</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($jobPost->applications as $app)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center me-2" style="width:36px;height:36px;font-size:0.75rem;font-weight:600;color:#0d6efd;">
                                                {{ strtoupper(substr($app->applicant_name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <span class="fw-semibold">{{ $app->applicant_name }}</span>
                                                <br><small class="text-muted">{{ $app->applicant_email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $app->education }}</td>
                                    <td>{{ $app->experience_years }} yrs</td>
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
                                        <div class="d-flex justify-content-end gap-1">
                                            <a href="{{ route('job_post.application.download', $app->id) }}" class="btn btn-sm btn-success" title="Download CV">
                                                <i class="bi bi-download"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#appModal{{ $app->id }}" title="Review">
                                                <i class="bi bi-clipboard-check"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Application Review Modal -->
                                <div class="modal fade" id="appModal{{ $app->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header bg-light">
                                                <h5 class="modal-title">
                                                    <i class="bi bi-person-badge me-2"></i>Review: {{ $app->applicant_name }}
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-6">
                                                        <p><strong>Email:</strong> {{ $app->applicant_email }}</p>
                                                        <p><strong>Phone:</strong> {{ $app->phone }}</p>
                                                        <p><strong>Education:</strong> {{ $app->education }}</p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p><strong>Experience:</strong> {{ $app->experience_years }} years</p>
                                                        @if($app->linkedIn)
                                                            <p><strong>LinkedIn:</strong> <a href="{{ $app->linkedIn }}" target="_blank">View Profile</a></p>
                                                        @endif
                                                    </div>
                                                </div>

                                                @if($app->cover_letter)
                                                <div class="mb-3">
                                                    <h6>Cover Letter</h6>
                                                    <div class="p-3 bg-light rounded" style="white-space:pre-line;">{{ $app->cover_letter }}</div>
                                                </div>
                                                @endif

                                                <hr>

                                                <form action="{{ route('job_post.application.status', $app->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="row g-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label fw-semibold">Update Status</label>
                                                            <select name="status" class="form-select" required>
                                                                <option value="pending" {{ $app->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                                <option value="reviewed" {{ $app->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                                                <option value="shortlisted" {{ $app->status == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                                                <option value="accepted" {{ $app->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                                                <option value="rejected" {{ $app->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <label class="form-label fw-semibold">HR Notes</label>
                                                            <textarea name="hr_notes" class="form-control" rows="2" placeholder="Add notes about this applicant...">{{ $app->hr_notes }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="d-grid gap-2 mt-3">
                                                        <button type="submit" class="btn btn-primary">
                                                            <i class="bi bi-check-circle me-1"></i>Update Application
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No applications received yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Job Post Info Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0 py-3">
                    <h5 class="card-title mb-0"><i class="bi bi-bar-chart me-2"></i>Statistics</h5>
                </div>
                <div class="card-body">
                    @php
                        $apps = $jobPost->applications;
                        $total = $apps->count();
                    @endphp
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Applications</span>
                        <span class="fw-bold">{{ $total }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-warning">Pending</span>
                        <span>{{ $apps->where('status', 'pending')->count() }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-info">Reviewed</span>
                        <span>{{ $apps->where('status', 'reviewed')->count() }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-primary">Shortlisted</span>
                        <span>{{ $apps->where('status', 'shortlisted')->count() }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-success">Accepted</span>
                        <span>{{ $apps->where('status', 'accepted')->count() }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-danger">Rejected</span>
                        <span>{{ $apps->where('status', 'rejected')->count() }}</span>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 py-3">
                    <h5 class="card-title mb-0"><i class="bi bi-link-45deg me-2"></i>Share Job</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Share this link with candidates:</p>
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm bg-light" id="jobLink" value="{{ route('job_board.show', $jobPost->id) }}" readonly>
                        <button class="btn btn-outline-primary btn-sm" onclick="navigator.clipboard.writeText(document.getElementById('jobLink').value); this.innerHTML='<i class=\'bi bi-check\'></i> Copied!';">
                            <i class="bi bi-clipboard"></i> Copy
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
