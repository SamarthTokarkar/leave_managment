@extends('layouts.app')

@section('title', 'My Leaves')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold text-dark mb-1">My Leave Applications</h5>
        <p class="text-muted mb-0">Track all your leave requests and their status</p>
    </div>
    <a href="{{ route('leaves.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Apply Leave
    </a>
</div>

<div class="card-custom">
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Leave Type</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Days</th>
                    <th>Status</th>
                    <th>Applied On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaves as $index => $leave)
                    <tr>
                        <td class="fw-medium">{{ $leaves->firstItem() + $index }}</td>
                        <td>
                            <span class="fw-medium">{{ $leave->leaveType->name }}</span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d M, Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($leave->end_date)->format('d M, Y') }}</td>
                        <td><span class="fw-semibold">{{ $leave->total_days }}</span></td>
                        <td>
                            <span class="badge badge-{{ $leave->status }}">
                                <i class="bi bi-{{ $leave->status === 'approved' ? 'check-circle' : ($leave->status === 'rejected' ? 'x-circle' : 'hourglass-split') }} me-1"></i>
                                {{ ucfirst($leave->status) }}
                            </span>
                        </td>
                        <td>{{ $leave->created_at->format('d M, Y') }}</td>
                        <td>
                            <a href="{{ route('leaves.show', $leave->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 d-block mb-3 text-muted"></i>
                            <h6 class="text-muted">No leave applications yet</h6>
                            <a href="{{ route('leaves.create') }}" class="btn btn-primary btn-sm mt-2">
                                <i class="bi bi-plus-circle me-1"></i>Apply for Leave
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($leaves->hasPages())
        <div class="card-footer bg-white border-top p-3">
            {{ $leaves->links() }}
        </div>
    @endif
</div>
@endsection
