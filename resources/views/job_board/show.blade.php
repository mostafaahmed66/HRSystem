@extends('job_board.layout')

@section('title', $jobPost->title . ' — Careers')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm mb-4">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <a href="{{ route('job_board.index') }}" class="text-decoration-none text-muted small mb-2 d-inline-block">
                                <i class="bi bi-arrow-left me-1"></i> Back to all jobs
                            </a>
                            <h1 class="fw-bold mt-1 mb-2" style="font-size:1.75rem;">{{ $jobPost->title }}</h1>
                            <div class="d-flex flex-wrap gap-3 text-muted">
                                <span><i class="bi bi-geo-alt-fill me-1"></i>{{ $jobPost->location }}</span>
                                <span><i class="bi bi-briefcase-fill me-1"></i>{{ ucfirst($jobPost->type) }}</span>
                                @if($jobPost->department)
                                    <span><i class="bi bi-building me-1"></i>{{ $jobPost->department }}</span>
                                @endif
                                <span><i class="bi bi-clock me-1"></i>{{ $jobPost->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        @php
                            $badgeClass = match($jobPost->type) {
                                'full-time' => 'badge-fulltime',
                                'part-time' => 'badge-parttime',
                                'remote'    => 'badge-remote',
                                'contract'  => 'badge-contract',
                                default     => 'badge-fulltime',
                            };
                        @endphp
                        <span class="job-type-badge {{ $badgeClass }}">{{ ucfirst($jobPost->type) }}</span>
                    </div>

                    @if($jobPost->salary_range)
                    <div class="p-3 rounded-3 mb-4" style="background:#f0fdf4;">
                        <i class="bi bi-cash-stack text-success me-2"></i>
                        <strong>Salary:</strong> {{ $jobPost->salary_range }}
                    </div>
                    @endif

                    <!-- Description -->
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3">
                            <i class="bi bi-file-text me-2" style="color:var(--primary);"></i>About This Role
                        </h4>
                        <div style="white-space:pre-line;line-height:1.8;color:var(--gray-600);">{{ $jobPost->description }}</div>
                    </div>

                    <!-- Requirements -->
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3">
                            <i class="bi bi-list-check me-2" style="color:var(--primary);"></i>Requirements
                        </h4>
                        <div style="white-space:pre-line;line-height:1.8;color:var(--gray-600);">{{ $jobPost->requirements }}</div>
                    </div>

                    @if($jobPost->deadline)
                    <div class="p-3 rounded-3 {{ $jobPost->isExpired() ? 'bg-danger bg-opacity-10' : 'bg-warning bg-opacity-10' }}">
                        <i class="bi bi-calendar-event me-2"></i>
                        <strong>Application Deadline:</strong> {{ $jobPost->deadline->format('F d, Y') }}
                        @if($jobPost->isExpired())
                            <span class="badge bg-danger ms-2">Expired</span>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            <!-- Apply Sidebar -->
            <div class="col-lg-4">
                <div class="bg-white rounded-4 p-4 shadow-sm sticky-top" style="top:100px;">
                    @if($hasApplied)
                        <!-- Already Applied -->
                        <div class="text-center py-3">
                            <i class="bi bi-check-circle-fill text-success" style="font-size:3rem;"></i>
                            <h5 class="mt-3 fw-bold">Application Submitted</h5>
                            <p class="text-muted">You've already applied to this position. Track your application status in
                                <a href="{{ route('job_board.my_applications') }}">My Applications</a>.
                            </p>
                        </div>
                    @elseif($jobPost->isExpired())
                        <div class="text-center py-3">
                            <i class="bi bi-x-circle text-danger" style="font-size:3rem;"></i>
                            <h5 class="mt-3 fw-bold">Applications Closed</h5>
                            <p class="text-muted">The deadline for this position has passed.</p>
                        </div>
                    @else
                        <h5 class="fw-bold mb-3"><i class="bi bi-send me-2"></i>Apply Now</h5>

                        @guest
                            <p class="text-muted">You need to sign in to apply for this position.</p>
                            <div class="d-grid gap-2">
                                <a href="{{ route('login') }}" class="btn btn-apply">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Apply
                                </a>
                                <a href="{{ route('register') }}" class="btn btn-outline-apply">
                                    <i class="bi bi-person-plus me-1"></i> Create Account
                                </a>
                            </div>
                        @else
                            @if ($errors->any())
                                <div class="alert alert-danger py-2 small">
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('job_board.apply', $jobPost->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Full Name *</label>
                                    <input type="text" name="applicant_name" class="form-control" value="{{ old('applicant_name', Auth::user()->name) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Email *</label>
                                    <input type="email" name="applicant_email" class="form-control" value="{{ old('applicant_email', Auth::user()->email) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Phone *</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+20 1xx xxxx xxx" required>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-7">
                                        <label class="form-label small fw-semibold">Education *</label>
                                        <input type="text" name="education" class="form-control" value="{{ old('education') }}" placeholder="e.g. BS Computer Science" required>
                                    </div>
                                    <div class="col-5">
                                        <label class="form-label small fw-semibold">Exp (years) *</label>
                                        <input type="text" name="experience_years" class="form-control" value="{{ old('experience_years') }}" placeholder="e.g. 3" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">LinkedIn Profile</label>
                                    <input type="url" name="linkedIn" class="form-control" value="{{ old('linkedIn') }}" placeholder="https://linkedin.com/in/...">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Cover Letter</label>
                                    <textarea name="cover_letter" class="form-control" rows="3" placeholder="Tell us why you're a great fit...">{{ old('cover_letter') }}</textarea>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label small fw-semibold">Upload Resume/CV *</label>
                                    <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx" required>
                                    <div class="form-text">PDF, DOC, DOCX — Max 5MB</div>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-apply btn-lg">
                                        <i class="bi bi-send-fill me-2"></i>Submit Application
                                    </button>
                                </div>
                            </form>
                        @endguest
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
