@extends('layouts.doctor')

@section('title', 'Appointment Details - APT-1089')
@section('page-title', 'Clinical Consultation Review')

@section('content')
{{-- DUMMY DATA: replace with controller data later --}}
@php
    $appointment = [
        'id' => 'APT-1089',
        'status' => 'pending',
        'scheduled_date' => '2026-11-23',
        'scheduled_time' => '10:30 AM',
        'reason' => 'Patient reports recurring palpitations and shortness of breath during light morning walks over the past two weeks. Requests an ECG review and clinical guidance on blood pressure medication dosage adjustment.',
        
        'patient' => [
            'id' => 'PAT-1001',
            'numeric_id' => 1,
            'name' => 'Sarah Jenkins',
            'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=150&q=80',
            'phone' => '+1 (555) 321-7654',
            'email' => 'sarah.j@gmail.com',
            'age' => 28,
            'gender' => 'Female',
            'blood_group' => 'O+',
            'allergies' => 'Penicillin, Shellfish',
            'chronic' => 'Mild Asthma',
            'total_visits' => 4,
        ],

        'files' => [
            [
                'name' => 'Home_Blood_Pressure_Log_Nov2026.pdf',
                'size' => '1.2 MB',
                'date' => '2026-11-20',
                'type' => 'Patient Vital Log'
            ],
            [
                'name' => 'Recent_ECG_Strip_Scan.pdf',
                'size' => '3.4 MB',
                'date' => '2026-11-18',
                'type' => 'Diagnostic ECG'
            ]
        ]
    ];
@endphp

<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'Appointment: ' . $appointment['id'],
    'subtitle' => 'Scheduled for ' . date('l, M d, Y', strtotime($appointment['scheduled_date'])) . ' at ' . $appointment['scheduled_time'],
    'breadcrumbs' => ['Dashboard' => route('doctor.dashboard'), 'Appointments' => route('doctor.appointments.index'), $appointment['id'] => '#']
])

<!-- Doctor Action Control Bar -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted small">Status:</span>
            @include('partials.status-badge', ['status' => $appointment['status']])
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if ($appointment['status'] == 'pending')
                <button type="button" class="btn btn-success d-inline-flex align-items-center gap-1" onclick="alert('Appointment accepted!')">
                    <i class="bi bi-check-circle"></i> Accept Appointment
                </button>
                <button type="button" class="btn btn-outline-danger d-inline-flex align-items-center gap-1" onclick="alert('Appointment declined.')">
                    <i class="bi bi-x-circle"></i> Decline
                </button>
            @endif

            <button type="button" class="btn btn-hms d-inline-flex align-items-center gap-1" onclick="alert('Marking as completed & generating consultation summary...')">
                <i class="bi bi-check2-all"></i> Complete Consultation
            </button>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Patient Profile Summary -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <div class="text-center mb-3">
                <img src="{{ $appointment['patient']['avatar'] }}" alt="{{ $appointment['patient']['name'] }}" class="rounded-circle shadow-sm mb-2" style="width: 80px; height: 80px; object-fit: cover;">
                <h5 class="fw-bold text-dark mb-0">{{ $appointment['patient']['name'] }}</h5>
                <small class="text-muted">{{ $appointment['patient']['id'] }}</small>
            </div>

            <div class="d-flex justify-content-around py-2 border-top border-bottom mb-3 text-center small">
                <div>
                    <span class="text-muted d-block">Age / Sex</span>
                    <strong class="text-dark">{{ $appointment['patient']['age'] }}, {{ $appointment['patient']['gender'] }}</strong>
                </div>
                <div class="vr"></div>
                <div>
                    <span class="text-muted d-block">Blood Group</span>
                    <strong class="text-danger">{{ $appointment['patient']['blood_group'] }}</strong>
                </div>
                <div class="vr"></div>
                <div>
                    <span class="text-muted d-block">Prior Visits</span>
                    <strong class="text-dark">{{ $appointment['patient']['total_visits'] }}</strong>
                </div>
            </div>

            <ul class="list-unstyled small mb-3 d-flex flex-column gap-2">
                <li>
                    <span class="text-muted d-block">Phone:</span>
                    <span class="fw-medium text-dark">{{ $appointment['patient']['phone'] }}</span>
                </li>
                <li>
                    <span class="text-muted d-block">Email:</span>
                    <span class="fw-medium text-dark">{{ $appointment['patient']['email'] }}</span>
                </li>
                <li>
                    <span class="text-muted d-block">Documented Allergies:</span>
                    <span class="badge bg-danger-subtle text-danger fw-semibold">{{ $appointment['patient']['allergies'] }}</span>
                </li>
                <li>
                    <span class="text-muted d-block">Known Conditions:</span>
                    <span class="badge bg-warning-subtle text-dark fw-semibold">{{ $appointment['patient']['chronic'] }}</span>
                </li>
            </ul>

            <div class="d-grid">
                <a href="{{ route('doctor.patients.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-clock-history me-1"></i> View Patient History
                </a>
            </div>
        </div>
    </div>

    <!-- Right Column: Symptoms, Files & Doctor Clinical Notes -->
    <div class="col-lg-8">
        <!-- Patient Stated Chief Complaint -->
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h6 class="fw-bold text-dark mb-3">
                <i class="bi bi-chat-left-heart text-hms me-2"></i>Patient Chief Complaint & Symptoms
            </h6>
            <div class="p-3 bg-light rounded-3 border">
                <p class="text-dark mb-0" style="line-height: 1.6;">
                    {{ $appointment['reason'] }}
                </p>
            </div>
        </div>

        <!-- Uploaded Medical Records -->
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h6 class="fw-bold text-dark mb-3">
                <i class="bi bi-paperclip text-hms me-2"></i>Attached Patient Files & Test Results
            </h6>

            @if (count($appointment['files']) > 0)
                <div class="d-flex flex-column gap-2">
                    @foreach ($appointment['files'] as $doc)
                        <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3 text-truncate">
                                <i class="bi bi-file-earmark-pdf-fill text-danger fs-3"></i>
                                <div class="lh-sm text-truncate">
                                    <strong class="d-block text-dark small text-truncate">{{ $doc['name'] }}</strong>
                                    <small class="text-muted">{{ $doc['type'] }} • {{ $doc['size'] }} • Uploaded: {{ date('M d, Y', strtotime($doc['date'])) }}</small>
                                </div>
                            </div>
                            <div class="d-flex gap-2 ms-2">
                                <button type="button" class="btn btn-sm btn-light border" onclick="alert('Viewing {{ $doc['name'] }}...');">
                                    <i class="bi bi-eye"></i> View
                                </button>
                                <button type="button" class="btn btn-sm btn-hms" onclick="alert('Downloading {{ $doc['name'] }}...');">
                                    <i class="bi bi-download"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted small mb-0">No files uploaded by patient for this consultation.</p>
            @endif
        </div>

        <!-- Doctor Clinical Notes & Prescription Form -->
        <div class="card border-0 shadow-sm p-4">
            <h6 class="fw-bold text-dark mb-3">
                <i class="bi bi-journal-medical text-hms me-2"></i>Doctor Clinical Notes & Recommendations
            </h6>
            <form method="POST" action="#">
                @csrf
                <div class="mb-3">
                    <label for="clinical_notes" class="form-label small fw-semibold">Consultation Notes / Diagnosis</label>
                    <textarea class="form-control" id="clinical_notes" name="clinical_notes" rows="4" placeholder="Record diagnosis, observations, vitals examined, and instructions..."></textarea>
                </div>
                <div class="mb-3">
                    <label for="prescription" class="form-label small fw-semibold">Prescribed Medications & Dosage</label>
                    <textarea class="form-control" id="prescription" name="prescription" rows="2" placeholder="e.g. Amlodipine 5mg once daily in morning for 30 days..."></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-hms">
                        <i class="bi bi-save me-1"></i> Save Clinical Record
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
