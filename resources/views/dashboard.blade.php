@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h5 class="fw-bold text-dark">Welcome back, {{ auth()->user()->name }}! 👋</h5>
    <p class="text-muted mb-0">Here's your leave balance overview for {{ date('Y') }}</p>
</div>

<!-- Leave Balance Cards -->
<div class="row g-3 mb-4">
    @foreach($balances as $index => $balance)
        @php
            $colors = [
                ['bg' => 'rgba(79,70,229,0.1)', 'text' => '#4f46e5', 'ring' => 'rgba(79,70,229,0.15)'],
                ['bg' => 'rgba(14,165,233,0.1)', 'text' => '#0ea5e9', 'ring' => 'rgba(14,165,233,0.15)'],
                ['bg' => 'rgba(16,185,129,0.1)', 'text' => '#10b981', 'ring' => 'rgba(16,185,129,0.15)'],
            ];
            $color = $colors[$index % 3];
            $percentage = $balance['total'] > 0 ? round(($balance['remaining'] / $balance['total']) * 100) : 0;
        @endphp
        <div class="col-md-4">
            <div class="balance-card">
                <div class="balance-ring" style="background: {{ $color['ring'] }}; color: {{ $color['text'] }};">
                    {{ $balance['remaining'] }}
                </div>
                <h6 class="fw-bold mb-1">{{ $balance['type'] }}</h6>
                <div class="d-flex justify-content-center gap-3 mt-2">
                    <small class="text-muted"><span class="fw-semibold" style="color: {{ $color['text'] }}">{{ $balance['total'] }}</span> Total</small>
                    <small class="text-muted"><span class="fw-semibold text-danger">{{ $balance['used'] }}</span> Used</small>
                    <small class="text-muted"><span class="fw-semibold text-success">{{ $balance['remaining'] }}</span> Left</small>
                </div>
                <!-- Progress Bar -->
                <div class="progress mt-2" style="height: 6px; border-radius: 3px;">
                    <div class="progress-bar" style="width: {{ $percentage }}%; background: {{ $color['text'] }}; border-radius: 3px;"></div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Quick Actions + Recent Leaves -->
<div class="row g-3">
    <div class="col-md-4">
        <div class="card-custom h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-lightning-charge me-2"></i>Quick Actions</span>
            </div>
            <div class="card-body p-3">
                <a href="{{ route('leaves.create') }}" class="btn btn-primary w-100 mb-2">
                    <i class="bi bi-plus-circle me-2"></i>Apply for Leave
                </a>
                <a href="{{ route('leaves.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-list-ul me-2"></i>View My Leaves
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card-custom">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-clock-history me-2"></i>Recent Applications</span>
                <a href="{{ route('leaves.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Dates</th>
                            <th>Days</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentLeaves as $leave)
                            <tr>
                                <td class="fw-medium">{{ $leave->leaveType->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($leave->end_date)->format('d M, Y') }}</td>
                                <td>{{ $leave->total_days }}</td>
                                <td>
                                    <span class="badge badge-{{ $leave->status }}">
                                        {{ ucfirst($leave->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    No leave applications yet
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
