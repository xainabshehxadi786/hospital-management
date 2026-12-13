@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Hospital Executive Dashboard')

@section('content')
{{-- DUMMY DATA: replace with controller data later --}}
@php
    $stats = [
        'total_doctors' => 48,
        'total_patients' => 1250,
        'total_appointments' => 3840,
        'pending_appointments' => 14,
    ];

    $recentAppointments = [
        [
            'id' => 'APT-1089',
            'patient_name' => 'Sarah Jenkins',
            'patient_avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=80&q=80',
            'doctor_name' => 'Dr. Alexander Reed',
            'specialty' => 'Cardiology',
            'date' => '2026-11-23',
            'time' => '10:30 AM',
            'status' => 'pending',
        ],
        [
            'id' => 'APT-1088',
            'patient_name' => 'Michael Chen',
            'patient_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=80&q=80',
            'doctor_name' => 'Dr. Emily Watson',
            'specialty' => 'Pediatrics',
            'date' => '2026-11-23',
            'time' => '11:15 AM',
            'status' => 'approved',
        ],
        [
            'id' => 'APT-1087',
            'patient_name' => 'David Miller',
            'patient_avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=80&q=80',
            'doctor_name' => 'Dr. Marcus Vance',
            'specialty' => 'Orthopedics',
            'date' => '2026-11-22',
            'time' => '02:00 PM',
            'status' => 'completed',
        ],
        [
            'id' => 'APT-1086',
            'patient_name' => 'Jessica Taylor',
            'patient_avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=80&q=80',
            'doctor_name' => 'Dr. Sophia Patel',
            'specialty' => 'Neurology',
            'date' => '2026-11-21',
            'time' => '04:30 PM',
            'status' => 'rejected',
        ],
        [
            'id' => 'APT-1085',
            'patient_name' => 'Robert Wilson',
            'patient_avatar' => 'https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?auto=format&fit=crop&w=80&q=80',
            'doctor_name' => 'Dr. Alexander Reed',
            'specialty' => 'Cardiology',
            'date' => '2026-11-21',
            'time' => '09:00 AM',
            'status' => 'approved',
        ],
    ];
@endphp

<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'Admin Dashboard',
    'subtitle' => 'Real-time overview of hospital departments, staff activity, and appointment workflows.',
    'breadcrumbs' => ['Home' => route('home'), 'Admin Dashboard' => '#'],
    'actionText' => 'Add New Doctor',
    'actionUrl' => route('admin.doctors.create'),
    'actionIcon' => 'bi bi-person-plus-fill'
])

<!-- Section 1: 4 Stat KPI Cards -->
<div class="row g-3 mb-4">
    <!-- Stat Card: Total Doctors -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <span class="text-muted small fw-medium text-uppercase">Total Doctors</span>
                <h3 class="fw-bold text-dark mt-1 mb-1">{{ number_format($stats['total_doctors']) }}</h3>
                <span class="badge bg-success-subtle text-success small">
                    <i class="bi bi-arrow-up-short"></i> +3 this month
                </span>
            </div>
            <div class="stat-card-icon primary">
                <i class="bi bi-person-badge"></i>
            </div>
        </div>
    </div>

    <!-- Stat Card: Total Patients -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <span class="text-muted small fw-medium text-uppercase">Registered Patients</span>
                <h3 class="fw-bold text-dark mt-1 mb-1">{{ number_format($stats['total_patients']) }}</h3>
                <span class="badge bg-success-subtle text-success small">
                    <i class="bi bi-arrow-up-short"></i> +12% growth
                </span>
            </div>
            <div class="stat-card-icon accent">
                <i class="bi bi-people-fill"></i>
            </div>
        </div>
    </div>

    <!-- Stat Card: Total Appointments -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <span class="text-muted small fw-medium text-uppercase">Appointments</span>
                <h3 class="fw-bold text-dark mt-1 mb-1">{{ number_format($stats['total_appointments']) }}</h3>
                <span class="badge bg-info-subtle text-info small">
                    <i class="bi bi-calendar-check"></i> All time
                </span>
            </div>
            <div class="stat-card-icon info">
                <i class="bi bi-calendar2-range"></i>
            </div>
        </div>
    </div>

    <!-- Stat Card: Pending Requests -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <span class="text-muted small fw-medium text-uppercase">Pending Actions</span>
                <h3 class="fw-bold text-danger mt-1 mb-1">{{ $stats['pending_appointments'] }}</h3>
                <span class="badge bg-warning-subtle text-warning small">
                    <i class="bi bi-exclamation-circle"></i> Requires review
                </span>
            </div>
            <div class="stat-card-icon warning">
                <i class="bi bi-clock-history"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Section 2: Recent Appointments Table -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Recent Appointment Requests</h5>
                    <small class="text-muted">Latest patient bookings awaiting or processed</small>
                </div>
                <a href="{{ route('admin.appointments.index') }}" class="btn btn-sm btn-outline-secondary">
                    View All <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hms align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Ref #</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentAppointments as $apt)
                            <tr>
                                <td>
                                    <span class="fw-bold text-dark small">{{ $apt['id'] }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $apt['patient_avatar'] }}" alt="{{ $apt['patient_name'] }}" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
                                        <span class="fw-medium text-dark">{{ $apt['patient_name'] }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="lh-1">
                                        <span class="d-block fw-medium text-dark">{{ $apt['doctor_name'] }}</span>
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
                                    @include('partials.status-badge', ['status' => $apt['status']])
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.appointments.show', 1) }}" class="btn btn-sm btn-light border" title="Review Appointment">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Section 3: Quick Actions & Hospital Status Card -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="fw-bold mb-0 text-dark">Quick Actions</h5>
                <small class="text-muted">Fast shortcuts for administrative tasks</small>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.doctors.create') }}" class="btn btn-hms text-start py-2 d-flex align-items-center gap-2">
                        <i class="bi bi-person-plus-fill fs-5"></i>
                        <div>
                            <span class="d-block fw-semibold">Add New Doctor</span>
                            <small class="text-white-50" style="font-size:0.75rem;">Create doctor credentials & profile</small>
                        </div>
                    </a>

                    <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary text-start py-2 d-flex align-items-center gap-2">
                        <i class="bi bi-calendar-week fs-5 text-hms"></i>
                        <div>
                            <span class="d-block fw-semibold text-dark">Manage Schedule</span>
                            <small class="text-muted" style="font-size:0.75rem;">Approve, reject, or filter slots</small>
                        </div>
                    </a>

                    <a href="{{ route('admin.patients.index') }}" class="btn btn-outline-secondary text-start py-2 d-flex align-items-center gap-2">
                        <i class="bi bi-person-lines-fill fs-5 text-hms-accent"></i>
                        <div>
                            <span class="d-block fw-semibold text-dark">Patient Registry</span>
                            <small class="text-muted" style="font-size:0.75rem;">Lookup medical records & files</small>
                        </div>
                    </a>

                    <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-secondary text-start py-2 d-flex align-items-center gap-2">
                        <i class="bi bi-box-arrow-up-right fs-5 text-primary"></i>
                        <div>
                            <span class="d-block fw-semibold text-dark">Public Hospital Website</span>
                            <small class="text-muted" style="font-size:0.75rem;">Inspect landing & booking views</small>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Hospital Daily Capacity / Department Overview -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0 text-dark">Department Occupancy</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Cardiology Clinic</span>
                        <span class="text-hms">85% Capacity</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-hms" role="progressbar" style="width: 85%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Pediatrics OPD</span>
                        <span class="text-success">60% Capacity</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 60%"></div>
                    </div>
                </div>

                <div class="mb-0">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Neurology & MRI Unit</span>
                        <span class="text-warning">92% Capacity</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 92%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
