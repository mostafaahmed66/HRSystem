@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">CV Reviews</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">CV Reviews</li>
                </ol>
            </nav>
        </div>
    </div>

    @if (Session::has('done'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i>
            {{ Session::get('done') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (Session::has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-1"></i>
            {{ Session::get('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center py-3">
            <h5 class="card-title mb-0">All CV Reviews</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Applicant Name</th>
                            <th>Position</th>
                            <th>Status</th>
                            <th>Notes</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reviews as $item)
                            <tr>
                                <td class="ps-4">#{{ $item->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2 bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:0.7rem;font-weight:600;">
                                            {{ strtoupper(substr($item->applicant->user->name, 0, 2)) }}
                                        </div>
                                        <span>{{ $item->applicant->user->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $item->applicant->position }}</td>
                                <td>
                                    @if($item->status == 'accepted')
                                        <span class="badge rounded-pill bg-success-subtle text-success">Accepted</span>
                                    @elseif($item->status == 'rejected')
                                        <span class="badge rounded-pill bg-danger-subtle text-danger">Rejected</span>
                                    @else
                                        <span class="badge rounded-pill bg-warning-subtle text-warning">Waiting</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-muted small">{{ Str::limit($item->notes, 40) }}</span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('cv_review.show', $item->id) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No CV reviews found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
