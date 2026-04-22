@extends('job_board.layout')

@section('title', 'Job Board — Open Positions')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1><i class="bi bi-rocket-takeoff me-2"></i>Find Your Next Opportunity</h1>
        <p>Browse our open positions and take the next step in your career</p>
        <div class="mt-4">
            <span class="badge bg-white bg-opacity-10 py-2 px-3 fs-6">
                <i class="bi bi-briefcase me-1"></i>{{ $jobPosts->count() }} Open Position{{ $jobPosts->count() != 1 ? 's' : '' }}
            </span>
        </div>
    </div>
</section>

<!-- Job Listings -->
<section class="py-5">
    <div class="container">
        @if($jobPosts->count() > 0)
        <div class="row g-4">
            @foreach ($jobPosts as $job)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('job_board.show', $job->id) }}" class="job-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                            <i class="bi bi-briefcase-fill text-primary fs-5"></i>
                        </div>
                        @php
                            $badgeClass = match($job->type) {
                                'full-time' => 'badge-fulltime',
                                'part-time' => 'badge-parttime',
                                'remote'    => 'badge-remote',
                                'contract'  => 'badge-contract',
                                default     => 'badge-fulltime',
                            };
                        @endphp
                        <span class="job-type-badge {{ $badgeClass }}">{{ ucfirst($job->type) }}</span>
                    </div>

                    <h3 class="job-title">{{ $job->title }}</h3>

                    <div class="job-meta">
                        <span><i class="bi bi-geo-alt"></i> {{ $job->location }}</span>
                        @if($job->department)
                            <span><i class="bi bi-building"></i> {{ $job->department }}</span>
                        @endif
                        @if($job->salary_range)
                            <span><i class="bi bi-cash-stack"></i> {{ $job->salary_range }}</span>
                        @endif
                    </div>

                    <p class="text-muted small mb-3">{{ Str::limit($job->description, 100) }}</p>

                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i>{{ $job->created_at->diffForHumans() }}
                        </small>
                        @if($job->deadline)
                            <small class="{{ $job->isExpired() ? 'text-danger' : 'text-muted' }}">
                                <i class="bi bi-calendar-event me-1"></i>Deadline: {{ $job->deadline->format('M d') }}
                            </small>
                        @endif
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size:4rem;color:#cbd5e1;"></i>
            <h3 class="mt-3 text-muted">No open positions right now</h3>
            <p class="text-muted">Check back later for new opportunities!</p>
        </div>
        @endif
    </div>
</section>
@endsection
