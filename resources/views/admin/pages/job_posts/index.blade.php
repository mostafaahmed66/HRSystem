@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">Job Posts</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active">Job Posts</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('job_post.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Post New Position
        </a>
    </div>

    @if (Session::has('done'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i>{{ Session::get('done') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="card-body">
                    <h2 class="fw-bold mb-0">{{ $jobPosts->count() }}</h2>
                    <small class="text-muted">Total Posts</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="card-body">
                    <h2 class="fw-bold text-success mb-0">{{ $jobPosts->where('status', 'open')->count() }}</h2>
                    <small class="text-muted">Open Positions</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="card-body">
                    <h2 class="fw-bold text-danger mb-0">{{ $jobPosts->where('status', 'closed')->count() }}</h2>
                    <small class="text-muted">Closed</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="card-body">
                    <h2 class="fw-bold text-primary mb-0">{{ $jobPosts->sum('applications_count') }}</h2>
                    <small class="text-muted">Total Applications</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Job Posts Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Position</th>
                            <th>Department</th>
                            <th>Type</th>
                            <th>Applications</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jobPosts as $post)
                        <tr>
                            <td class="ps-4">#{{ $post->id }}</td>
                            <td>
                                <div>
                                    <span class="fw-semibold">{{ $post->title }}</span>
                                    <br><small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $post->location }}</small>
                                </div>
                            </td>
                            <td>{{ $post->department ?? '—' }}</td>
                            <td>
                                @php
                                    $typeColors = [
                                        'full-time' => 'primary',
                                        'part-time' => 'info',
                                        'remote' => 'success',
                                        'contract' => 'warning',
                                    ];
                                @endphp
                                <span class="badge bg-{{ $typeColors[$post->type] ?? 'secondary' }}-subtle text-{{ $typeColors[$post->type] ?? 'secondary' }}">
                                    {{ ucfirst($post->type) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-primary rounded-pill">{{ $post->applications_count }}</span>
                            </td>
                            <td>
                                @if($post->deadline)
                                    <span class="{{ $post->isExpired() ? 'text-danger' : '' }}">
                                        {{ $post->deadline->format('M d, Y') }}
                                    </span>
                                @else
                                    <span class="text-muted">No deadline</span>
                                @endif
                            </td>
                            <td>
                                @if($post->status == 'open')
                                    <span class="badge rounded-pill bg-success-subtle text-success">Open</span>
                                @else
                                    <span class="badge rounded-pill bg-danger-subtle text-danger">Closed</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('job_post.show', $post->id) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('job_post.edit', $post->id) }}" class="btn btn-sm btn-warning text-white">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('job_post.destroy', $post->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this job post? All applications will also be deleted.')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-briefcase" style="font-size:2.5rem;color:#ccc;"></i>
                                <p class="text-muted mt-2">No job posts yet. <a href="{{ route('job_post.create') }}">Post your first position</a>.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
