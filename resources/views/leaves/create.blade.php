@extends('layouts.app')

@section('title', 'Apply for Leave')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-custom">
            <div class="card-header d-flex align-items-center">
                <i class="bi bi-plus-circle me-2" style="color: var(--primary);"></i>
                <span>Apply for Leave</span>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('leaves.store') }}">
                    @csrf

                    <!-- Leave Type -->
                    <div class="mb-3">
                        <label for="leave_type_id" class="form-label fw-medium">Leave Type <span class="text-danger">*</span></label>
                        <select name="leave_type_id" id="leave_type_id" class="form-select @error('leave_type_id') is-invalid @enderror" required>
                            <option value="">-- Select Leave Type --</option>
                            @foreach($leaveTypes as $type)
                                <option value="{{ $type->id }}" {{ old('leave_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }} ({{ $type->days_per_year }} days/year)
                                </option>
                            @endforeach
                        </select>
                        @error('leave_type_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Dates Row -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="start_date" class="form-label fw-medium">Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" id="start_date"
                                   class="form-control @error('start_date') is-invalid @enderror"
                                   value="{{ old('start_date') }}"
                                   min="{{ date('Y-m-d') }}" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="end_date" class="form-label fw-medium">End Date <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" id="end_date"
                                   class="form-control @error('end_date') is-invalid @enderror"
                                   value="{{ old('end_date') }}"
                                   min="{{ date('Y-m-d') }}" required>
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Total Days Display -->
                    <div class="mb-3">
                        <div class="alert" style="background: rgba(79,70,229,0.06); border: 1px solid rgba(79,70,229,0.15); border-radius: 10px; color: var(--primary);" id="daysAlert">
                            <i class="bi bi-info-circle me-2"></i>
                            Total days: <strong id="totalDaysDisplay">0</strong>
                        </div>
                    </div>

                    <!-- Reason -->
                    <div class="mb-4">
                        <label for="reason" class="form-label fw-medium">Reason <span class="text-danger">*</span></label>
                        <textarea name="reason" id="reason" rows="4"
                                  class="form-control @error('reason') is-invalid @enderror"
                                  placeholder="Please provide a reason for your leave..."
                                  required>{{ old('reason') }}</textarea>
                        @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-send me-2"></i>Submit Application
                        </button>
                        <a href="{{ route('leaves.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-x-lg me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-calculate total days
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    const totalDaysDisplay = document.getElementById('totalDaysDisplay');

    function calculateDays() {
        if (startDate.value && endDate.value) {
            const start = new Date(startDate.value);
            const end = new Date(endDate.value);
            const diff = Math.ceil((end - start) / (1000 * 60 * 60 * 24)) + 1;
            totalDaysDisplay.textContent = diff > 0 ? diff : 0;
        } else {
            totalDaysDisplay.textContent = 0;
        }
    }

    startDate.addEventListener('change', function() {
        endDate.min = this.value;
        calculateDays();
    });

    endDate.addEventListener('change', calculateDays);
</script>
@endpush
@endsection
