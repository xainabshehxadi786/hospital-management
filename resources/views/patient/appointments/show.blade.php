@extends('layouts.patient')

@section('title', 'Appointment Details')
@section('page-title', 'My Appointment Details')

@section('content')

<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'Appointment: ' . $appointment['id'],
    'subtitle' => 'Booked on ' . date('M d, Y h:i A', strtotime($appointment['booked_on'])),
    'breadcrumbs' => ['Dashboard' => route('patient.dashboard'), 'My Appointments' => route('patient.appointments.index'), $appointment['id'] => '#']
])

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row g-4">
    <!-- Left Column: Appointment Schedule & Status -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-calendar2-check text-hms me-2"></i>Schedule & Clinic Details</h5>
                @include('partials.status-badge', ['status' => $appointment['status']])
            </div>

            {{-- Show the reason when the admin rejected this appointment --}}
            @if ($appointment['status'] === 'rejected' && $appointment['rejection_reason'])
                <div class="alert alert-danger small">
                    <strong>Reason for rejection:</strong> {{ $appointment['rejection_reason'] }}
                </div>
            @endif

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block mb-1">Appointment Date</small>
                        <strong class="text-dark fs-6 d-block">{{ date('l, F j, Y', strtotime($appointment['scheduled_date'])) }}</strong>
                        <span class="text-hms fw-bold small"><i class="bi bi-clock me-1"></i>{{ $appointment['scheduled_time'] }}</span>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block mb-1">Consultation Fee</small>
                        <strong class="text-dark fs-5 d-block text-hms">{{ $appointment['fee'] }}</strong>
                        <small class="text-muted">Payable at clinic desk</small>
                    </div>
                </div>

                <div class="col-12">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block mb-1">Consultation Room / Venue</small>
                        <span class="fw-semibold text-dark"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $appointment['venue'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Reported Symptoms -->
            <h6 class="fw-bold text-dark mb-2">My Stated Symptoms & Reason</h6>
            <div class="p-3 bg-body-tertiary rounded-3 border mb-4">
                <p class="text-secondary mb-0" style="line-height: 1.6;">
                    {{ $appointment['symptoms'] ?: 'No symptoms provided.' }}
                </p>
            </div>

            <!-- Attached Files -->
            <h6 class="fw-bold text-dark mb-2">My Attached Medical Files</h6>
            @if (count($appointment['files']) > 0)
                <div class="d-flex flex-column gap-2">
                    @foreach ($appointment['files'] as $doc)
                        <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3 text-truncate">
                                <i class="bi {{ $doc['icon'] }} fs-3"></i>
                                <div class="lh-sm text-truncate">
                                    <strong class="d-block text-dark small text-truncate">{{ $doc['name'] }}</strong>
                                    <small class="text-muted">{{ $doc['size'] }} • Uploaded: {{ date('M d, Y', strtotime($doc['date'])) }}</small>
                                </div>
                            </div>
                            <!-- Download is handled by the shared MedicalFileController -->
                            <a href="{{ $doc['url'] }}" class="btn btn-sm btn-light border" title="Download">
                                <i class="bi bi-download"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted small">No medical records were uploaded for this appointment.</p>
            @endif
            @if (in_array($appointment['status'], ['pending', 'approved']))
                <form method="POST" action="{{ route('patient.appointments.files', $appointment['numeric_id']) }}" enctype="multipart/form-data" class="mt-3 p-3 border rounded-3">
                    @csrf
                    <label for="medical_files" class="form-label fw-semibold small mb-1">Add more medical files</label>
                    <input type="file" id="medical_files" name="medical_files[]"
                           class="form-control @error('medical_files') is-invalid @enderror @error('medical_files.*') is-invalid @enderror"
                           multiple required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                    <small class="text-muted d-block mt-1 mb-2">PDF, JPG, PNG or Word. Max 5 MB each, 5 files per appointment.</small>
                    <button type="submit" class="btn btn-hms btn-sm">
                        <i class="bi bi-paperclip me-1"></i> Upload Files
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Right Column: Doctor Info Card -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">Consulting Specialist</h6>

            <div class="d-flex align-items-center gap-3 mb-3">
                <img src="{{ $appointment['doctor']['photo'] }}" alt="{{ $appointment['doctor']['name'] }}" class="rounded-circle shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
                <div>
                    <h6 class="fw-bold text-dark mb-1">{{ $appointment['doctor']['name'] }}</h6>
                    <span class="badge bg-light text-primary border small">{{ $appointment['doctor']['specialty'] }}</span>
                </div>
            </div>

            <ul class="list-unstyled small mb-4 d-flex flex-column gap-2 text-secondary">
                <li class="d-flex justify-content-between">
                    <span>Qualification:</span>
                    <strong class="text-dark">{{ $appointment['doctor']['qualification'] }}</strong>
                </li>
                <li class="d-flex justify-content-between">
                    <span>Doctor Phone:</span>
                    <strong class="text-dark">{{ $appointment['doctor']['phone'] }}</strong>
                </li>
                <li class="d-flex justify-content-between">
                    <span>Doctor Email:</span>
                    <strong class="text-dark">{{ $appointment['doctor']['email'] }}</strong>
                </li>
            </ul>

            <div class="p-3 bg-light rounded-3 small">
                <strong class="d-block text-dark mb-1"><i class="bi bi-info-circle text-hms me-1"></i>Need to prepare?</strong>
                <p class="text-muted mb-0">Please arrive 15 minutes before your scheduled appointment time to complete reception vitals.</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-3">
            <div class="d-grid gap-2">
                <a href="{{ route('patient.appointments.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back to Appointments
                </a>
            </div>
        </div>
    </div>
</div>
@endsection