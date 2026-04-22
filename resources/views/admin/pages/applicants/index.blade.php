@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">Applicants Management</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Applicants</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('applicant.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Add New Applicant
        </a>
    </div>

    <!-- Alert Messages -->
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

    <!-- Main Content Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center py-3">
            <h5 class="card-title mb-0">Applicants Directory</h5>
            <span class="badge bg-primary rounded-pill">{{ $applicants->count() }} total</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4" scope="col">ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Position</th>
                            <th scope="col">Experience</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applicants as $item)
                            <tr>
                                <td class="ps-4">#{{ $item->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary-subtle rounded-circle text-center me-2 d-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:0.7rem;font-weight:600;color:#0d6efd;">
                                            {{ strtoupper(substr($item->user->name, 0, 2)) }}
                                        </div>
                                        <span>{{ $item->user->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $item->user->email }}</td>
                                <td><span class="badge bg-info-subtle text-info">{{ $item->position }}</span></td>
                                <td>{{ $item->exp_years }} yrs</td>
                                <td>
                                    @if($item->cvReview)
                                        @if($item->cvReview->status == 'accepted')
                                            <span class="badge rounded-pill bg-success-subtle text-success">Accepted</span>
                                        @elseif($item->cvReview->status == 'rejected')
                                            <span class="badge rounded-pill bg-danger-subtle text-danger">Rejected</span>
                                        @else
                                            <span class="badge rounded-pill bg-warning-subtle text-warning">Under Review</span>
                                        @endif
                                    @else
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary">Not Reviewed</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('applicant.show', $item->id) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye me-1"></i> View
                                        </a>
                                        <a href="{{ route('applicant.download', $item->id) }}" class="btn btn-sm btn-success">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox" style="font-size:2rem;"></i>
                                    <p class="mt-2">No applicants found. <a href="{{ route('applicant.create') }}">Add one now</a>.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-transparent border-0 text-center py-3">
            <small class="text-muted">Showing {{ $applicants->count() }} applicants</small>
        </div>
    </div>
</div>
@endsection
