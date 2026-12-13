@extends('layouts.admin')

@section('title', 'Appointment Details - APT-1089')
@section('page-title', 'Appointment Inspection & Actions')

@section('content')
{{-- DUMMY DATA: replace with controller data later --}}
@php
    $appointment = [
        'id' => 'APT-1089',
        'status' => 'pending',
        'created_at' => '2026-11-20 14:22:00',
        'scheduled_date' => '2026-11-23',
        'scheduled_time' => '10:30 AM',
        'consultation_type' => 'In-Person Consultation (Room 304, Cardiology Wing)',
        'fee' => '$150.00',
        'reason' => 'Patient reports recurring palpitations and shortness of breath during light morning walks over the past two weeks. Requests an ECG review and clinical guidance on blood pressure medication dosage adjustment.',
        
        // Patient Details
        'patient' => [
            'id' => 'PAT-1001',
            'numeric_id' => 1,
            'name' => 'Sarah Jenkins',
            'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=150&q=80',
            'email' => 'sarah.j@gmail.com',
            'phone' => '+1 (555) 321-7654',
            'age' => 28,
            'gender' => 'Female',
            'blood_group' => 'O+',
        ],

        // Doctor Details
        'doctor' => [
            'id' => 1,
            'name' => 'Dr. Alexander Reed',
            'avatar' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=150&q=80',
            'specialty' => 'Cardiology',
            'qualification' => 'MBBS, MD (Cardiology), FACC',
            'department' => 'Cardiovascular Medicine',
            'phone' => '+1 (555) 234-5678',
        ],

        // Attached Medical Files
        'files' => [
            [
                'name' => 'Previous_ECG_Reading_Nov2026.pdf',
                'size' => '2.8 MB',
                'type' => 'Electrocardiogram',
                'uploaded_by' => 'Patient Upload'
            ],
            [
                'name' => 'Blood_Lipid_Panel_Report.pdf',
                'size' => '1.4 MB',
                'type' => 'Lab Results',
                'uploaded_by' => 'Patient Upload'
            ]
        ]
    ];
@endphp

<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'Appointment: ' . $appointment['id'],
    'subtitle' => 'Submitted on ' . date('M d, Y h:i A', strtotime($appointment['created_at'])),
    'breadcrumbs' => ['Dashboard' => route('admin.dashboard'), 'Appointments' => route('admin.appointments.index'), $appointment['id'] => '#']
])

<!-- Action Banner if Status is Pending -->
<div class="card border-0 shadow-sm mb-4 border-start border-4 border-warning">
    <div class="card-body p-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="stat-card-icon warning">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <h6 class="fw-bold text-dark mb-0">Pending Administrative Review</h6>
                <small class="text-muted">Review clinical symptoms and schedules before confirming or declining this appointment.</small>
            </div>
        </div>
        <div class="d-flex gap-2">
            <!-- Approve Button -->
            <button type="button" class="btn btn-success d-inline-flex align-items-center gap-1 px-3" onclick="alert('Appointment {{ $appointment['id'] }} approved successfully!')">
                <i class="bi bi-check-circle"></i>
                <span>Approve Booking</span>
            </button>
            <!-- Reject Button with Modal Trigger -->
            <button type="button" class="btn btn-danger d-inline-flex align-items-center gap-1 px-3" data-bs-toggle="modal" data-bs-target="#adminRejectModalDetail">
                <i class="bi bi-x-circle"></i>
                <span>Reject</span>
            </button>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Patient & Doctor Cards -->
    <div class="col-lg-5">
        <!-- Patient Information Card -->
        <div class="card border-0 shadow-sm p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3 border-bottom pb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-person text-hms me-2"></i>Patient Profile</h6>
                <a href="{{ route('admin.patients.show', $appointment['patient']['numeric_id']) }}" class="btn btn-sm btn-outline-secondary">
                    View Chart <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="d-flex align-items-center gap-3 mb-3">
                <img src="{{ $appointment['patient']['avatar'] }}" alt="{{ $appointment['patient']['name'] }}" class="rounded-circle shadow-sm" style="width: 54px; height: 54px; object-fit: cover;">
                <div>
                    <h6 class="fw-bold text-dark mb-0">{{ $appointment['patient']['name'] }}</h6>
                    <small class="text-muted">{{ $appointment['patient']['id'] }} • {{ $appointment['patient']['age'] }} yrs, {{ $appointment['patient']['gender'] }}</small>
                </div>
            </div>

            <ul class="list-unstyled small mb-0 d-flex flex-column gap-2 text-secondary">
                <li class="d-flex justify-content-between">
                    <span>Phone:</span>
                    <strong class="text-dark">{{ $appointment['patient']['phone'] }}</strong>
                </li>
                <li class="d-flex justify-content-between">
                    <span>Email:</span>
                    <strong class="text-dark">{{ $appointment['patient']['email'] }}</strong>
                </li>
                <li class="d-flex justify-content-between">
                    <span>Blood Group:</span>
                    <span class="badge bg-danger-subtle text-danger fw-bold">{{ $appointment['patient']['blood_group'] }}</span>
                </li>
            </ul>
        </div>

        <!-- Doctor Information Card -->
        <div class="card border-0 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-start mb-3 border-bottom pb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-heart-pulse text-hms-accent me-2"></i>Assigned Specialist</h6>
                <a href="{{ route('admin.doctors.edit', $appointment['doctor']['id']) }}" class="btn btn-sm btn-outline-secondary">
                    Edit Doctor
                </a>
            </div>

            <div class="d-flex align-items-center gap-3 mb-3">
                <img src="{{ $appointment['doctor']['avatar'] }}" alt="{{ $appointment['doctor']['name'] }}" class="rounded-circle shadow-sm" style="width: 54px; height: 54px; object-fit: cover;">
                <div>
                    <h6 class="fw-bold text-dark mb-0">{{ $appointment['doctor']['name'] }}</h6>
                    <span class="badge bg-light text-primary border small">{{ $appointment['doctor']['specialty'] }}</span>
                </div>
            </div>

            <ul class="list-unstyled small mb-0 d-flex flex-column gap-2 text-secondary">
                <li class="d-flex justify-content-between">
                    <span>Department:</span>
                    <strong class="text-dark">{{ $appointment['doctor']['department'] }}</strong>
                </li>
                <li class="d-flex justify-content-between">
                    <span>Qualifications:</span>
                    <strong class="text-dark">{{ $appointment['doctor']['qualification'] }}</strong>
                </li>
                <li class="d-flex justify-content-between">
                    <span>Hospital Hotline:</span>
                    <strong class="text-dark">{{ $appointment['doctor']['phone'] }}</strong>
                </li>
            </ul>
        </div>
    </div>

    <!-- Right Column: Appointment Schedule, Symptoms & Files -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-calendar2-check text-hms me-2"></i>Consultation Schedule & Fee</h6>
                @include('partials.status-badge', ['status' => $appointment['status']])
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block mb-1">Appointment Date & Time</small>
                        <div class="fw-bold text-dark fs-6">
                            <i class="bi bi-calendar3 text-hms me-1"></i> {{ date('l, F j, Y', strtotime($appointment['scheduled_date'])) }}
                        </div>
                        <div class="text-muted small mt-1">
                            <i class="bi bi-clock text-hms me-1"></i> {{ $appointment['scheduled_time'] }}
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block mb-1">Consultation Fee</small>
                        <div class="fw-bold text-hms fs-5">
                            {{ $appointment['fee'] }}
                        </div>
                        <small class="text-muted d-block mt-1">Payable at clinic reception</small>
                    </div>
                </div>

                <div class="col-12">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block mb-1">Location / Venue</small>
                        <span class="fw-medium text-dark"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $appointment['consultation_type'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Symptoms & Reason -->
            <h6 class="fw-bold text-dark mb-2">Patient Reported Symptoms / Reason</h6>
            <div class="p-3 bg-body-tertiary rounded-3 border mb-4">
                <p class="mb-0 text-secondary" style="line-height: 1.6;">
                    {{ $appointment['reason'] }}
                </p>
            </div>

            <!-- Uploaded Medical Documents -->
            <h6 class="fw-bold text-dark mb-2">Attached Medical Records</h6>
            @if (count($appointment['files']) > 0)
                <div class="d-flex flex-column gap-2">
                    @foreach ($appointment['files'] as $doc)
                        <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3 text-truncate">
                                <i class="bi bi-file-earmark-pdf-fill text-danger fs-3"></i>
                                <div class="lh-sm text-truncate">
                                    <strong class="d-block text-dark small text-truncate">{{ $doc['name'] }}</strong>
                                    <small class="text-muted">{{ $doc['type'] }} • {{ $doc['size'] }} • {{ $doc['uploaded_by'] }}</small>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-light border" onclick="alert('Downloading {{ $doc['name'] }}...');">
                                <i class="bi bi-download me-1"></i> Download
                            </button>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted small">No medical files were attached to this booking.</p>
            @endif
        </div>
    </div>
</div>

<!-- Modal: Rejection with Reason -->
<div class="modal fade" id="adminRejectModalDetail" tabindex="-1" aria-labelledby="adminRejectModalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fs-6 fw-bold" id="adminRejectModalDetailLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Reject Appointment {{ $appointment['id'] }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="#">
                @csrf
                <div class="modal-body py-3">
                    <p class="small text-secondary mb-3">
                        Please provide a reason. This explanation will be displayed to <strong>{{ $appointment['patient']['name'] }}</strong> on their portal.
                    </p>
                    <div class="mb-3">
                        <label for="detail_reject_reason" class="form-label fw-semibold small">Rejection Reason <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="detail_reject_reason" name="reject_reason" rows="3" placeholder="Doctor emergency surgery conflict; please choose another slot..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4">Reject Appointment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
