@extends('layouts.admin')
@section('title', 'System Settings')
@section('page_title', 'System Settings')
@section('content')
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card stat-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-gear"></i> Attendance Configuration</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('settings.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-bold">Attendance Method</label>
                            <select name="attendance_method" class="form-select" required>
                                <option value="manual" {{ $settings['attendance_method'] == 'manual' ? 'selected' : '' }}>
                                    Manual Only</option>
                                <option value="biometric"
                                    {{ $settings['attendance_method'] == 'biometric' ? 'selected' : '' }}>Biometric Only
                                </option>
                                <option value="both" {{ $settings['attendance_method'] == 'both' ? 'selected' : '' }}>Both
                                    (Manual + Biometric)</option>
                            </select>
                            <small class="text-muted">Choose how employees can mark attendance</small>
                        </div>

                        <hr>

                        <h6 class="mb-3"><i class="bi bi-wifi"></i> Manual Attendance Settings</h6>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input type="checkbox" name="wifi_tracking_enabled" class="form-check-input"
                                    id="wifiTracking" value="1"
                                    {{ $settings['wifi_tracking_enabled'] ? 'checked' : '' }}>
                                <label class="form-check-label" for="wifiTracking">
                                    <strong>Enable WiFi IP Tracking</strong>
                                    <br><small class="text-muted">Capture employee's WiFi IP address when marking attendance
                                        manually</small>
                                </label>
                            </div>
                        </div>

                        <hr>

                        <h6 class="mb-3"><i class="bi bi-fingerprint"></i> Biometric Device Settings</h6>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input type="checkbox" name="biometric_enabled" class="form-check-input"
                                    id="biometricEnabled" value="1"
                                    {{ $settings['biometric_enabled'] ? 'checked' : '' }}>
                                <label class="form-check-label" for="biometricEnabled">
                                    <strong>Enable Biometric Integration</strong>
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Device Name</label>
                            <input type="text" name="biometric_device_name" class="form-control"
                                value="{{ $settings['biometric_device_name'] }}" placeholder="secureya">
                            <small class="text-muted">Name of the biometric device (e.g., secureya)</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Device IP Address</label>
                            <input type="text" name="biometric_device_ip" class="form-control"
                                value="{{ $settings['biometric_device_ip'] }}" placeholder="192.168.1.100">
                            <small class="text-muted">IP address of the Secureya fingerprint device</small>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card">
                <div class="card-header bg-white">
                    <h6 class="mb-0">Current Configuration</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <strong>Method:</strong>
                            <span class="badge bg-primary">{{ ucfirst($settings['attendance_method']) }}</span>
                        </li>
                        <li class="mb-2">
                            <strong>WiFi Tracking:</strong>
                            <span class="badge bg-{{ $settings['wifi_tracking_enabled'] ? 'success' : 'secondary' }}">
                                {{ $settings['wifi_tracking_enabled'] ? 'Enabled' : 'Disabled' }}
                            </span>
                        </li>
                        <li class="mb-2">
                            <strong>Biometric:</strong>
                            <span class="badge bg-{{ $settings['biometric_enabled'] ? 'success' : 'secondary' }}">
                                {{ $settings['biometric_enabled'] ? 'Enabled' : 'Disabled' }}
                            </span>
                        </li>
                        @if ($settings['biometric_enabled'])
                            <li class="mb-2">
                                <strong>Device:</strong> {{ $settings['biometric_device_name'] }}
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="card stat-card mt-3">
                <div class="card-header bg-white">
                    <h6 class="mb-0">Integration Info</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-2"><strong>Biometric API Endpoint:</strong></p>
                    <code class="small">POST /api/attendance/biometric</code>
                    <p class="small mt-3 mb-0">
                        <i class="bi bi-info-circle"></i> Secureya device will send attendance data to this endpoint
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
