@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-2 text-gray-800">Interviews</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Interviews</li>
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

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center py-3">
                <h5 class="card-title mb-0">All Interviews</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Candidate</th>
                                <th>Position</th>
                                <th>Status</th>
                                <th>Interview Date</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($interviews as $interview)
                                <tr>
                                    <td class="ps-4">#{{ $interview->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2 bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:0.7rem;font-weight:600;">
                                                {{ strtoupper(substr($interview->cvReview->applicant->user->name ?? 'NA', 0, 2)) }}
                                            </div>
                                            <span>{{ $interview->cvReview->applicant->user->name ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $interview->cvReview->applicant->position ?? 'N/A' }}</td>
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
                                    <td>{{ \Carbon\Carbon::parse($interview->interview_date)->format('M d, Y h:i A') }}</td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('interview.edit', $interview->id) }}" class="btn btn-sm btn-warning text-white">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <form action="{{ route('interview.destroy', $interview->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this interview?')">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No interviews found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
