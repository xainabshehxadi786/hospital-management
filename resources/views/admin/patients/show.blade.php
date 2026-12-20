@extends('layouts.admin')

@section('title', 'Patient Profile - Sarah Jenkins')
@section('page-title', 'Patient Chart & History')

@section('content')


<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'Patient File: ' . $patient['name'],
    'subtitle' => 'Comprehensive medical record, consultation history, and attached diagnostic test results.',
    'breadcrumbs' => ['Dashboard' => route('admin.dashboard'), 'Patients' => route('admin.patients.index'), $patient['id'] => '#'],
    
])

<div class="row g-4">
    <!-- Left Column: Patient Profile Overview Card -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm text-center p-4 mb-4">
            <div class="position-relative d-inline-block mx-auto mb-3">
                <img src="{{ $patient['avatar'] }}" alt="{{ $patient['name'] }}" class="rounded-circle shadow" style="width: 100px; height: 100px; object-fit: cover;">
                <span class="position-absolute bottom-0 end-0 badge bg-danger rounded-pill px-2 py-1 small">
                    {{ $patient['blood_group'] }}
                </span>
            </div>

            <h5 class="fw-bold text-dark mb-1">{{ $patient['name'] }}</h5>
            <span class="badge bg-light text-muted border mb-3">{{ $patient['id'] }}</span>

            <div class="d-flex justify-content-center gap-3 py-2 border-top border-bottom mb-3 text-start small">
                <div>
                    <span class="text-muted d-block">Age / Sex</span>
                    <strong class="text-dark">{{ $patient['age'] }} yrs, {{ $patient['gender'] }}</strong>
                </div>
                <div class="vr"></div>
                <div>
                    <span class="text-muted d-block">Blood Group</span>
                    <strong class="text-danger">{{ $patient['blood_group'] }}</strong>
                </div>
                <div class="vr"></div>
                <div>
                    <span class="text-muted d-block">Total Visits</span>
                    <strong class="text-dark">{{ count($appointmentHistory) }}</strong>
                </div>
            </div>

            <ul class="list-unstyled text-start small mb-0 d-flex flex-column gap-2">
                <li>
                    <span class="text-muted d-block">Phone:</span>
                    <span class="fw-semibold text-dark"><i class="bi bi-telephone me-1 text-hms"></i>{{ $patient['phone'] }}</span>
                </li>
                <li>
                    <span class="text-muted d-block">Email:</span>
                    <span class="fw-semibold text-dark"><i class="bi bi-envelope me-1 text-hms"></i>{{ $patient['email'] }}</span>
                </li>
                <li>
                    <span class="text-muted d-block">Address:</span>
                    <span class="fw-semibold text-dark"><i class="bi bi-geo-alt me-1 text-hms"></i>{{ $patient['address'] }}</span>
                </li>
                <li>
                    <span class="text-muted d-block">Emergency Contact:</span>
                    <span class="fw-semibold text-dark"><i class="bi bi-shield-exclamation me-1 text-danger"></i>{{ $patient['emergency_contact'] }}</span>
                </li>
            </ul>
        </div>

        <!-- Clinical Notes & Allergies Card -->
        <div class="card border-0 shadow-sm p-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-heart-pulse text-danger me-2"></i>Medical Highlights</h6>
            <div class="mb-3">
                <span class="text-muted small d-block">Documented Allergies:</span>
                <span class="badge bg-danger-subtle text-danger fw-semibold px-2 py-1 mt-1">{{ $patient['allergies'] }}</span>
            </div>
            <div>
                <span class="text-muted small d-block">Chronic Conditions:</span>
                <span class="badge bg-warning-subtle text-dark fw-semibold px-2 py-1 mt-1">{{ $patient['chronic_conditions'] }}</span>
            </div>
        </div>
    </div>

    <!-- Right Column: Appointment History & Medical Documents -->
    <div class="col-lg-8">
        <!-- Section: Appointment History Table -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Appointment History</h5>
                    <small class="text-muted">Past and upcoming outpatient visits</small>
                </div>
                <span class="badge bg-light text-dark border">{{ count($appointmentHistory) }} Total</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hms align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Ref #</th>
                            <th>Doctor & Specialty</th>
                            <th>Schedule</th>
                            <th>Reason / Clinical Purpose</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($appointmentHistory as $apt)
                            <tr>
                                <td><span class="fw-bold text-dark small">{{ $apt['id'] }}</span></td>
                                <td>
                                    <div class="lh-1">
                                        <span class="d-block fw-bold text-dark">{{ $apt['doctor'] }}</span>
                                        <small class="text-muted">{{ $apt['specialty'] }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="lh-1 small">
                                        <span class="d-block fw-semibold text-dark">{{ date('M d, Y', strtotime($apt['date'])) }}</span>
                                        <span class="text-muted">{{ $apt['time'] }}</span>
                                    </div>
                                </td>
                                <td>
                                    <small class="text-secondary text-truncate d-inline-block" style="max-width: 220px;" title="{{ $apt['reason'] }}">
                                        {{ $apt['reason'] }}
                                    </small>
                                </td>
                                <td>
                                    @include('partials.status-badge', ['status' => $apt['status']])
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    @include('partials.empty-state', [
                                        'title' => 'No appointments recorded',
                                        'message' => 'This patient has no recorded consultations.'
                                    ])
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section: Uploaded Medical Files List -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Uploaded Medical Files</h5>
                    <small class="text-muted">Diagnostic lab reports, radiologic scans, and clinical prescriptions</small>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="alert('Upload file dialog placeholder for backend integration.')">
                    <i class="bi bi-cloud-arrow-up me-1"></i> Upload File
                </button>
            </div>

            <div class="card-body p-3">
                <div class="row g-3">
                    @foreach ($medicalFiles as $file)
                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3 text-truncate">
                                    <i class="bi {{ $file['icon'] }} fs-2"></i>
                                    <div class="lh-sm text-truncate">
                                        <span class="d-block fw-bold text-dark small text-truncate" title="{{ $file['title'] }}">{{ $file['title'] }}</span>
                                        <small class="text-muted d-block">{{ $file['type'] }} • {{ $file['size'] }}</small>
                                        <small class="text-secondary" style="font-size:0.72rem;">Uploaded: {{ date('M d, Y', strtotime($file['date'])) }}</small>
                                    </div>
                                </div>
                                <div class="d-flex gap-1 ms-2">
                                    <a href="{{ $file['url'] }}" class="btn btn-sm btn-light border" title="Download File">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
