@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-4">
    <h5 class="fw-bold text-dark">Admin Dashboard 🛡️</h5>
    <p class="text-muted mb-0">Overview of leave management for {{ date('Y') }}</p>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Pending Requests</div>
                    <div class="stat-value">{{ $pendingCount }}</div>
                </div>
                <div class="stat-icon" style="background: rgba(245,158,11,0.1); color: #f59e0b;">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Approved</div>
                    <div class="stat-value">{{ $approvedCount }}</div>
                </div>
                <div class="stat-icon" style="background: rgba(16,185,129,0.1); color: #10b981;">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Rejected</div>
                    <div class="stat-value">{{ $rejectedCount }}</div>
                </div>
                <div class="stat-icon" style="background: rgba(239,68,68,0.1); color: #ef4444;">
                    <i class="bi bi-x-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Total Employees</div>
                    <div class="stat-value">{{ $totalEmployees }}</div>
                </div>
                <div class="stat-icon" style="background: rgba(79,70,229,0.1); color: #4f46e5;">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Today's Absentees -->
    <div class="col-md-4">
        <div class="card-custom h-100">
            <div class="card-header">
                <i class="bi bi-calendar-x me-2"></i>Today's Absentees
                <span class="badge bg-danger ms-2">{{ $todayAbsentees->count() }}</span>
            </div>
            <div class="card-body p-0">
                @forelse($todayAbsentees as $absent)
                    <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                        <div class="user-avatar" style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#4f46e5,#0ea5e9);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:600;font-size:0.8rem;">
                            {{ strtoupper(substr($absent->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-medium" style="font-size:0.875rem;">{{ $absent->user->name }}</div>
                            <small class="text-muted">{{ $absent->leaveType->name }}</small>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-emoji-smile fs-3 d-block mb-2"></i>
                        <small>No absentees today!</small>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Pending Leave Requests -->
    <div class="col-md-8">
        <div class="card-custom">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-clock me-2"></i>Pending Leave Requests</span>
                <a href="{{ route('admin.leaves.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Type</th>
                            <th>Dates</th>
                            <th>Days</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingLeaves as $leave)
                            <tr>
                                <td>
                                    <div class="fw-medium">{{ $leave->user->name }}</div>
                                    <small class="text-muted">{{ $leave->user->department ?? 'N/A' }}</small>
                                </td>
                                <td>{{ $leave->leaveType->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($leave->end_date)->format('d M') }}</td>
                                <td>{{ $leave->total_days }}</td>
                                <td>
                                    <a href="{{ route('admin.leaves.show', $leave->id) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye me-1"></i>Review
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="bi bi-check-all fs-3 d-block mb-2"></i>
                                    All caught up! No pending requests.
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
