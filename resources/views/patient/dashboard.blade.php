@extends('layouts.patient')

@section('title', 'Patient Dashboard')
@section('page-title', 'Patient Health Center')

@section('content')
{{-- DUMMY DATA: replace with controller data later --}}
@php
    $patientStats = [
        'upcoming_appointments' => 1,
        'completed_appointments' => 3,
        'pending_requests' => 1,
    ];

    $myAppointments = [
        [
            'id' => 'APT-1089',
            'numeric_id' => 1,
            'doctor_name' => 'Dr. Alexander Reed',
            'specialty' => 'Cardiology',
            'doctor_photo' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=100&q=80',
            'date' => '2026-11-23',
            'time' => '10:30 AM',
            'venue' => 'Cardiology OPD, Room 304',
            'status' => 'pending',
            'fee' => '$150.00',
        ],
        [
            'id' => 'APT-0945',
            'numeric_id' => 2,
            'doctor_name' => 'Dr. Alexander Reed',
            'specialty' => 'Cardiology',
            'doctor_photo' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=100&q=80',
            'date' => '2026-08-15',
            'time' => '02:00 PM',
            'venue' => 'Cardiology OPD, Room 304',
            'status' => 'completed',
            'fee' => '$150.00',
        ],
        [
            'id' => 'APT-0812',
            'numeric_id' => 3,
            'doctor_name' => 'Dr. Emily Watson',
            'specialty' => 'Pediatrics',
            'doctor_photo' => 'https://images.unsplash.com/photo-1594824813627-24bf54c601f2?auto=format&fit=crop&w=100&q=80',
            'date' => '2026-04-10',
            'time' => '11:00 AM',
            'venue' => 'Pediatrics OPD, Room 102',
            'status' => 'completed',
            'fee' => '$120.00',
        ],
    ];
@endphp

<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'Welcome, Sarah Jenkins',
    'subtitle' => 'Patient ID: PAT-1001 • Blood Group: O+ • Registered Member',
    'breadcrumbs' => ['Home' => route('home'), 'My Dashboard' => '#'],
    'actionText' => 'Book New Appointment',
    'actionUrl' => route('patient.appointments.create'),
    'actionIcon' => 'bi bi-calendar-plus-fill'
])

<!-- Section 1: Summary Cards -->
<div class="row g-3 mb-4">
    <!-- Upcoming Appointments -->
    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <span class="text-muted small fw-medium text-uppercase">Upcoming Visits</span>
                <h3 class="fw-bold text-hms mt-1 mb-1">{{ $patientStats['upcoming_appointments'] }}</h3>
                <span class="badge bg-primary-subtle text-primary small">Next visit: Nov 23</span>
            </div>
            <div class="stat-card-icon primary">
                <i class="bi bi-calendar-event"></i>
            </div>
        </div>
    </div>

    <!-- Completed Consultations -->
    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <span class="text-muted small fw-medium text-uppercase">Completed Visits</span>
                <h3 class="fw-bold text-success mt-1 mb-1">{{ $patientStats['completed_appointments'] }}</h3>
                <span class="badge bg-success-subtle text-success small">View prescriptions</span>
            </div>
            <div class="stat-card-icon accent">
                <i class="bi bi-check2-circle"></i>
            </div>
        </div>
    </div>

    <!-- Pending Confirmation Requests -->
    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <span class="text-muted small fw-medium text-uppercase">Pending Approval</span>
                <h3 class="fw-bold text-warning mt-1 mb-1">{{ $patientStats['pending_requests'] }}</h3>
                <span class="badge bg-warning-subtle text-warning small">Awaiting doctor review</span>
            </div>
            <div class="stat-card-icon warning">
                <i class="bi bi-clock-history"></i>
            </div>
        </div>
    </div>
</div>

<!-- Section 2: Appointments Overview Table -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">My Appointments</h5>
                    <small class="text-muted">Track status, scheduled slots, and clinic rooms</small>
                </div>
                <a href="{{ route('patient.appointments.index') }}" class="btn btn-sm btn-outline-secondary">
                    View Full History <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hms align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Ref #</th>
                            <th>Doctor</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($myAppointments as $apt)
                            <tr>
                                <td>
                                    <span class="badge bg-light text-dark border fw-bold">{{ $apt['id'] }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $apt['doctor_photo'] }}" alt="{{ $apt['doctor_name'] }}" class="rounded-circle shadow-sm" style="width: 36px; height: 36px; object-fit: cover;">
                                        <div>
                                            <span class="d-block fw-bold text-dark">{{ $apt['doctor_name'] }}</span>
                                            <small class="text-muted">{{ $apt['specialty'] }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="lh-1 small">
                                        <span class="d-block fw-semibold text-dark">{{ date('M d, Y', strtotime($apt['date'])) }}</span>
                                        <span class="text-muted">{{ $apt['time'] }}</span>
                                    </div>
                                </td>
                                <td>
                                    @include('partials.status-badge', ['status' => $apt['status']])
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('patient.appointments.show', $apt['numeric_id']) }}" class="btn btn-sm btn-light border" title="View Appointment Details">
                                        <i class="bi bi-eye"></i> Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    @include('partials.empty-state', [
                                        'title' => 'No appointments booked yet',
                                        'message' => 'Schedule a visit with any of our certified doctors.',
                                        'actionText' => 'Book Appointment',
                                        'actionUrl' => route('patient.appointments.create')
                                    ])
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Section 3: Health Reminders & Quick Links -->
    <div class="col-lg-4">
        <!-- Quick Appointment CTA Card -->
        <div class="card border-0 shadow-sm p-4 bg-hms text-white mb-4 rounded-3">
            <h5 class="fw-bold mb-2">Need a Consultation?</h5>
            <p class="text-white-50 small mb-4">Select from over 40+ medical specialists and pick a convenient time slot.</p>
            <a href="{{ route('patient.appointments.create') }}" class="btn btn-hms-accent btn-sm py-2">
                <i class="bi bi-calendar-plus-fill me-1"></i> Book an Appointment
            </a>
        </div>

        <!-- Medical Records Quick Card -->
        <div class="card border-0 shadow-sm p-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-folder-check text-hms me-2"></i>My Medical Records</h6>
            <p class="text-muted small mb-3">Keep your lab tests, allergy histories, and imaging reports updated before each doctor visit.</p>
            <div class="d-grid">
                <a href="{{ route('patient.profile') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-cloud-arrow-up me-1"></i> Manage Health Records
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
