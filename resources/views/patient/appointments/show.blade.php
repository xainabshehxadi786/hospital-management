@extends('layouts.patient')

@section('title', 'Appointment Details - APT-1089')
@section('page-title', 'My Appointment Details')

@section('content')
{{-- DUMMY DATA: replace with controller data later --}}
@php
    $appointment = [
        'id' => 'APT-1089',
        'status' => 'pending',
        'booked_on' => '2026-11-20 14:22:00',
        'scheduled_date' => '2026-11-23',
        'scheduled_time' => '10:30 AM',
        'venue' => 'Cardiology OPD, Room 304, Medical Wing A',
        'fee' => '$150.00',
        
        'doctor' => [
            'name' => 'Dr. Alexander Reed',
            'specialty' => 'Cardiology & Heart Care',
            'qualification' => 'MBBS, MD (Cardiology), FACC',
            'phone' => '+1 (555) 234-5678',
            'email' => 'alex.reed@medicare.org',
            'photo' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=150&q=80',
        ],

        'symptoms' => 'Patient reports recurring palpitations and shortness of breath during light morning walks over the past two weeks. Requests an ECG review and clinical guidance on blood pressure medication dosage adjustment.',

        'files' => [
            [
                'name' => 'Home_Blood_Pressure_Log_Nov2026.pdf',
                'size' => '1.2 MB',
                'date' => '2026-11-20'
            ],
            [
                'name' => 'Recent_ECG_Strip_Scan.pdf',
                'size' => '3.4 MB',
                'date' => '2026-11-18'
            ]
        ],

        'clinical_notes' => null, // Available when completed
        'prescription' => null,
    ];
@endphp

<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'Appointment: ' . $appointment['id'],
    'subtitle' => 'Booked on ' . date('M d, Y h:i A', strtotime($appointment['booked_on'])),
    'breadcrumbs' => ['Dashboard' => route('patient.dashboard'), 'My Appointments' => route('patient.appointments.index'), $appointment['id'] => '#']
])

<div class="row g-4">
    <!-- Left Column: Appointment Schedule & Status -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-calendar2-check text-hms me-2"></i>Schedule & Clinic Details</h5>
                @include('partials.status-badge', ['status' => $appointment['status']])
            </div>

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
                    {{ $appointment['symptoms'] }}
                </p>
            </div>

            <!-- Attached Files -->
            <h6 class="fw-bold text-dark mb-2">My Attached Medical Files</h6>
            @if (count($appointment['files']) > 0)
                <div class="d-flex flex-column gap-2">
                    @foreach ($appointment['files'] as $doc)
                        <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3 text-truncate">
                                <i class="bi bi-file-earmark-pdf-fill text-danger fs-3"></i>
                                <div class="lh-sm text-truncate">
                                    <strong class="d-block text-dark small text-truncate">{{ $doc['name'] }}</strong>
                                    <small class="text-muted">{{ $doc['size'] }} • Uploaded: {{ date('M d, Y', strtotime($doc['date'])) }}</small>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-light border" onclick="alert('Downloading {{ $doc['name'] }}...');">
                                <i class="bi bi-download"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted small">No medical records were uploaded for this appointment.</p>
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
