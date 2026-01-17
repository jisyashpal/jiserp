@extends('layouts.admin')
@section('title', 'Mark Attendance')
@section('page_title', 'Mark My Attendance')
@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card stat-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-clock"></i> Manual Attendance Entry</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> <strong>WiFi IP Tracking:</strong> Your current IP address will be
                        recorded: <code>{{ request()->ip() }}</code>
                    </div>

                    <form method="POST" action="{{ route('attendances.store') }}">
                        @csrf
                        <input type="hidden" name="method" value="manual">

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Date*</label>
                                <input type="date" name="date"
                                    class="form-control @error('date') is-invalid @enderror"
                                    value="{{ old('date', today()->format('Y-m-d')) }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Clock In*</label>
                                <input type="time" name="clock_in"
                                    class="form-control @error('clock_in') is-invalid @enderror"
                                    value="{{ old('clock_in', now()->format('H:i')) }}" required>
                                @error('clock_in')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Clock Out</label>
                                <input type="time" name="clock_out" class="form-control" value="{{ old('clock_out') }}">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-info"><i class="bi bi-clock"></i> Submit
                                Attendance</button>
                            <a href="{{ route('attendances.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card">
                <div class="card-header bg-white">
                    <h6 class="mb-0">Attendance Methods</h6>
                </div>
                <div class="card-body">
                    <p class="mb-2"><i class="bi bi-hand-index"></i> <strong>Manual Entry</strong></p>
                    <p class="small text-muted">Fill the form to mark attendance manually. Your WiFi IP will be captured
                        automatically.</p>

                    <hr>

                    <p class="mb-2"><i class="bi bi-fingerprint"></i> <strong>Biometric Device</strong></p>
                    <p class="small text-muted">Use Secureya fingerprint device for automatic attendance marking.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
