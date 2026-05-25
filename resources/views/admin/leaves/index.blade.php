@extends('layouts.app')

@section('title', 'Manage Leave Requests')

@section('content')
<div class="mb-4">
    <h5 class="fw-bold text-dark mb-1">Leave Requests</h5>
    <p class="text-muted mb-0">Review and manage employee leave applications</p>
</div>

<!-- Filters -->
<div class="card-custom mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.leaves.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-medium">Search Employee</label>
                <input type="text" name="search" class="form-control" placeholder="Search by name..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-medium">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.leaves.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card-custom">
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Employee</th>
                    <th>Type</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Days</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaves as $i => $leave)
                    <tr>
                        <td>{{ $leaves->firstItem() + $i }}</td>
                        <td>
                            <div class="fw-medium">{{ $leave->user->name }}</div>
                            <small class="text-muted">{{ $leave->user->department ?? 'N/A' }}</small>
                        </td>
                        <td>{{ $leave->leaveType->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d M, Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($leave->end_date)->format('d M, Y') }}</td>
                        <td class="fw-semibold">{{ $leave->total_days }}</td>
                        <td><span class="badge badge-{{ $leave->status }}">{{ ucfirst($leave->status) }}</span></td>
                        <td><a href="{{ route('admin.leaves.show', $leave->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye me-1"></i>View</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>No leave applications found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($leaves->hasPages())
        <div class="p-3 border-top">{{ $leaves->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
