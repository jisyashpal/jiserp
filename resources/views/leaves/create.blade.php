@extends('layouts.admin')
@section('title', 'Apply Leave')
@section('page_title', 'Apply for Leave')
@section('content')
    <div class="card stat-card">
        <div class="card-body">
            <form method="POST" action="{{ route('leaves.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Leave Type*</label>
                        <select name="leave_type_id" class="form-select @error('leave_type_id') is-invalid @enderror"
                            required>
                            <option value="">Select Leave Type</option>
                            @foreach ($leaveTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }} ({{ $type->yearly_quota }}
                                    days/year)</option>
                            @endforeach
                        </select>
                        @error('leave_type_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Start Date*</label>
                        <input type="date" name="start_date"
                            class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}"
                            required>
                        @error('start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">End Date*</label>
                        <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror"
                            value="{{ old('end_date') }}" required>
                        @error('end_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Reason*</label>
                        <textarea name="reason" class="form-control @error('reason') is-invalid @enderror" rows="4" required>{{ old('reason') }}</textarea>
                        @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Submit Leave Request</button>
                    <a href="{{ route('leaves.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
