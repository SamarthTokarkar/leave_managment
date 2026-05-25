@extends('layouts.app')

@section('title', 'Review Leave Request')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <a href="{{ route('admin.leaves.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left me-1"></i>Back to All Requests
        </a>

        <div class="card-custom mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-file-earmark-text me-2"></i>Leave Request #{{ $leave->id }}</span>
                <span class="badge badge-{{ $leave->status }}">{{ ucfirst($leave->status) }}</span>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="text-muted small fw-semibold text-uppercase">Employee Name</label>
                        <p class="fw-medium mb-0">{{ $leave->user->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small fw-semibold text-uppercase">Department</label>
                        <p class="fw-medium mb-0">{{ $leave->user->department ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small fw-semibold text-uppercase">Leave Type</label>
                        <p class="fw-medium mb-0">{{ $leave->leaveType->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small fw-semibold text-uppercase">Total Days</label>
                        <p class="fw-bold fs-5 mb-0" style="color: var(--primary);">{{ $leave->total_days }} day(s)</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small fw-semibold text-uppercase">Start Date</label>
                        <p class="fw-medium mb-0">{{ \Carbon\Carbon::parse($leave->start_date)->format('d M, Y (l)') }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small fw-semibold text-uppercase">End Date</label>
                        <p class="fw-medium mb-0">{{ \Carbon\Carbon::parse($leave->end_date)->format('d M, Y (l)') }}</p>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small fw-semibold text-uppercase">Reason</label>
                        <p class="mb-0" style="background:#f8fafc;padding:1rem;border-radius:8px;">{{ $leave->reason }}</p>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small fw-semibold text-uppercase">Applied On</label>
                        <p class="mb-0">{{ $leave->created_at->format('d M, Y \a\t h:i A') }}</p>
                    </div>

                    @if($leave->admin_remark)
                        <div class="col-12">
                            <label class="text-muted small fw-semibold text-uppercase">Admin Remark</label>
                            <div class="p-3 border-start border-3 {{ $leave->status === 'approved' ? 'border-success' : 'border-danger' }}" style="background:#f8fafc;border-radius:0 8px 8px 0;">
                                {{ $leave->admin_remark }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if($leave->status === 'pending')
        <div class="card-custom">
            <div class="card-header"><i class="bi bi-check2-square me-2"></i>Take Action</div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <label for="admin_remark" class="form-label fw-medium">Remark (required for rejection)</label>
                    <textarea id="admin_remark" rows="3" class="form-control" placeholder="Add a remark..."></textarea>
                    <div class="invalid-feedback" id="remarkError">Please provide a remark for rejection.</div>
                </div>
                <div class="d-flex gap-2">
                    <form method="POST" action="{{ route('admin.leaves.approve', $leave->id) }}" class="d-inline">
                        @csrf
                        <input type="hidden" name="admin_remark" id="approveRemark">
                        <button type="submit" class="btn btn-success px-4" onclick="document.getElementById('approveRemark').value = document.getElementById('admin_remark').value;">
                            <i class="bi bi-check-circle me-2"></i>Approve
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.leaves.reject', $leave->id) }}" class="d-inline" id="rejectForm">
                        @csrf
                        <input type="hidden" name="admin_remark" id="rejectRemark">
                        <button type="button" class="btn btn-danger px-4" onclick="handleReject()">
                            <i class="bi bi-x-circle me-2"></i>Reject
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function handleReject() {
    const remark = document.getElementById('admin_remark').value.trim();
    if (!remark) {
        document.getElementById('admin_remark').classList.add('is-invalid');
        return;
    }
    document.getElementById('admin_remark').classList.remove('is-invalid');
    document.getElementById('rejectRemark').value = remark;
    document.getElementById('rejectForm').submit();
}
</script>
@endpush
@endsection
