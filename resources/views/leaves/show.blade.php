@extends('layouts.app')

@section('title', 'Leave Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <a href="{{ route('leaves.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left me-1"></i>Back to My Leaves
        </a>

        <div class="card-custom">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-file-earmark-text me-2"></i>Leave Application #{{ $leave->id }}</span>
                <span class="badge badge-{{ $leave->status }}">
                    <i class="bi bi-{{ $leave->status === 'approved' ? 'check-circle' : ($leave->status === 'rejected' ? 'x-circle' : 'hourglass-split') }} me-1"></i>
                    {{ ucfirst($leave->status) }}
                </span>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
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
                        <p class="mb-0" style="background: #f8fafc; padding: 1rem; border-radius: 8px;">{{ $leave->reason }}</p>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small fw-semibold text-uppercase">Applied On</label>
                        <p class="mb-0">{{ $leave->created_at->format('d M, Y \a\t h:i A') }}</p>
                    </div>

                    @if($leave->admin_remark)
                        <div class="col-12">
                            <label class="text-muted small fw-semibold text-uppercase">Admin Remark</label>
                            <div class="p-3 border-start border-3 {{ $leave->status === 'approved' ? 'border-success' : 'border-danger' }}" style="background: #f8fafc; border-radius: 0 8px 8px 0;">
                                <p class="mb-0">{{ $leave->admin_remark }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
