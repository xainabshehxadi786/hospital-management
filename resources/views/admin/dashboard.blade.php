@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Hospital Executive Dashboard')

@section('content')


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
                    <i class="bi bi-person-badge"></i> Active staff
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
                    <i class="bi bi-people"></i> Registered users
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
                                    <a href="{{ route('admin.appointments.show', $apt['numeric_id']) }}" class="btn btn-sm btn-light border" title="Review Appointment">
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

               <!-- Appointments by Specialty (asal data) -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0 text-dark">Appointments by Specialty</h6>
            </div>
            <div class="card-body">
                @php
                    $barColors = ['bg-hms', 'bg-success', 'bg-warning', 'bg-info'];
                @endphp

                @forelse ($specialtyStats as $i => $row)
                    @php
                        $percent = $stats['total_appointments'] > 0
                            ? round($row->total / $stats['total_appointments'] * 100)
                            : 0;
                    @endphp
                    <div class="{{ $loop->last ? 'mb-0' : 'mb-3' }}">
                        <div class="d-flex justify-content-between small fw-semibold mb-1">
                            <span>{{ $row->specialty }}</span>
                            <span class="text-muted">{{ $row->total }} ({{ $percent }}%)</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar {{ $barColors[$i % 4] }}" role="progressbar" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No appointments booked yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
