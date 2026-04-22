@extends('job_board.layout')

@section('title', 'My Applications')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">My Applications</h2>
                <p class="text-muted mb-0">Track the status of your job applications</p>
            </div>
            <a href="{{ route('job_board.index') }}" class="btn btn-apply">
                <i class="bi bi-search me-1"></i> Browse More Jobs
            </a>
        </div>

        @if($applications->count() > 0)
        <div class="row g-4">
            @foreach ($applications as $app)
            <div class="col-md-6 col-lg-4">
                <div class="bg-white rounded-4 p-4 shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:44px;height:44px;">
                            <i class="bi bi-briefcase-fill text-primary"></i>
                        </div>
                        @php
                            $statusConfig = [
                                'pending'     => ['color' => 'warning', 'icon' => 'hourglass-split', 'label' => 'Pending'],
                                'reviewed'    => ['color' => 'info',    'icon' => 'eye',              'label' => 'Reviewed'],
                                'shortlisted' => ['color' => 'primary', 'icon' => 'star',             'label' => 'Shortlisted'],
                                'accepted'    => ['color' => 'success', 'icon' => 'check-circle',     'label' => 'Accepted'],
                                'rejected'    => ['color' => 'danger',  'icon' => 'x-circle',         'label' => 'Rejected'],
                            ];
                            $sc = $statusConfig[$app->status] ?? $statusConfig['pending'];
                        @endphp
                        <span class="badge rounded-pill bg-{{ $sc['color'] }}-subtle text-{{ $sc['color'] }} py-2 px-3">
                            <i class="bi bi-{{ $sc['icon'] }} me-1"></i>{{ $sc['label'] }}
                        </span>
                    </div>

                    <h5 class="fw-bold mb-2">{{ $app->jobPost->title ?? 'Position Removed' }}</h5>

                    @if($app->jobPost)
                    <div class="d-flex flex-wrap gap-2 text-muted small mb-3">
                        <span><i class="bi bi-geo-alt me-1"></i>{{ $app->jobPost->location }}</span>
                        <span><i class="bi bi-briefcase me-1"></i>{{ ucfirst($app->jobPost->type) }}</span>
                    </div>
                    @endif

                    <div class="border-top pt-3 mt-auto">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>Applied {{ $app->created_at->diffForHumans() }}
                            </small>
                            @if($app->jobPost)
                                <a href="{{ route('job_board.show', $app->jobPost->id) }}" class="btn btn-sm btn-outline-primary">
                                    View Job
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-file-earmark-x" style="font-size:4rem;color:#cbd5e1;"></i>
            <h3 class="mt-3 text-muted">No applications yet</h3>
            <p class="text-muted">Start browsing open positions and submit your first application!</p>
            <a href="{{ route('job_board.index') }}" class="btn btn-apply mt-2">
                <i class="bi bi-search me-1"></i> Browse Jobs
            </a>
        </div>
        @endif
    </div>
</section>
@endsection
