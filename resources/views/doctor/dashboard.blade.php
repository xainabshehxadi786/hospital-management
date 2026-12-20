@extends('layouts.doctor')

@section('title', 'Doctor Dashboard')
@section('page-title', 'Clinical Practice Dashboard')

@section('content')


<!-- Page Header Component -->
@include('partials.page-header', [
        'title' => 'Welcome back, ' . auth()->user()->name,
    'subtitle' => (auth()->user()->doctor->specialty ?? 'Specialist') . ' • ' . (auth()->user()->doctor->qualification ?? ''),
    'breadcrumbs' => ['Home' => route('home'), 'Doctor Dashboard' => '#'],
    'actionText' => 'View Full Schedule',
    'actionUrl' => route('doctor.appointments.index'),
    'actionIcon' => 'bi bi-calendar-week'
])

<!-- Section 1: Doctor 4 Stat Cards -->
<div class="row g-3 mb-4">
    <!-- Today's Appointments -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <span class="text-muted small fw-medium text-uppercase">Today's Visits</span>
                <h3 class="fw-bold text-hms mt-1 mb-1">{{ $doctorStats['today_appointments'] }}</h3>
                <span class="badge bg-primary-subtle text-primary small">
                    <i class="bi bi-calendar-event"></i> In schedule
                </span>
            </div>
            <div class="stat-card-icon primary">
                <i class="bi bi-calendar-check"></i>
            </div>
        </div>
    </div>

    <!-- Total Treated Patients -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <span class="text-muted small fw-medium text-uppercase">Total Patients</span>
                <h3 class="fw-bold text-dark mt-1 mb-1">{{ number_format($doctorStats['total_patients']) }}</h3>
                <span class="badge bg-success-subtle text-success small">
                    <i class="bi bi-people"></i> Lifetime treated
                </span>
            </div>
            <div class="stat-card-icon accent">
                <i class="bi bi-person-heart"></i>
            </div>
        </div>
    </div>

    <!-- Upcoming Bookings -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <span class="text-muted small fw-medium text-uppercase">Upcoming Visits</span>
                <h3 class="fw-bold text-dark mt-1 mb-1">{{ $doctorStats['upcoming_appointments'] }}</h3>
                <span class="badge bg-info-subtle text-info small">
                    <i class="bi bi-clock-history"></i> Next 7 days
                </span>
            </div>
            <div class="stat-card-icon info">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
    </div>

    <!-- Completed Consultations -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <span class="text-muted small fw-medium text-uppercase">Completed Cases</span>
                <h3 class="fw-bold text-success mt-1 mb-1">{{ number_format($doctorStats['completed_consultations']) }}</h3>
                <span class="badge bg-success-subtle text-success small">
                    <i class="bi bi-check-all"></i> Successfully closed
                </span>
            </div>
            <div class="stat-card-icon" style="background: rgba(31, 181, 154, 0.15); color: var(--hms-accent);">
                <i class="bi bi-shield-check"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Section 2: Today's Appointments List -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Today's Consultations</h5>
                    <small class="text-muted">{{ date('l, F j, Y') }}</small>
                </div>
                <span class="badge bg-hms text-white px-2 py-1">{{ count($todayAppointments) }} Appointments</span>
            </div>

            <div class="card-body p-3">
                <div class="d-flex flex-column gap-3">
                    @forelse ($todayAppointments as $apt)
                        <div class="p-3 border rounded-3 bg-light d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="text-center bg-white border rounded p-2 lh-1" style="min-width: 75px;">
                                    <span class="fw-bold text-hms d-block fs-6">{{ $apt['time'] }}</span>
                                    <small class="text-muted" style="font-size: 0.68rem;">{{ $apt['type'] }}</small>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">{{ $apt['patient_name'] }}</h6>
                                    <small class="text-secondary d-block">{{ $apt['reason'] }}</small>
                                    <div class="mt-1">
                                        @include('partials.status-badge', ['status' => $apt['status']])
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('doctor.appointments.show', $apt['numeric_id']) }}" class="btn btn-sm btn-hms">
                                    <i class="bi bi-clipboard2-pulse me-1"></i> Start / Inspect
                                </a>
                            </div>
                        </div>
                    @empty
                        @include('partials.empty-state', [
                            'title' => 'No appointments today',
                            'message' => 'You have no scheduled consultations for today.'
                        ])
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Section 3: Upcoming Appointments Table -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Upcoming Patients</h5>
                    <small class="text-muted">Confirmed future clinic schedules</small>
                </div>
                <a href="{{ route('doctor.appointments.index') }}" class="btn btn-sm btn-outline-secondary">
                    View All <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hms align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Date / Slot</th>
                            <th>Status</th>
                            <th class="text-end">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($upcomingAppointments as $up)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $up['patient_avatar'] }}" alt="{{ $up['patient_name'] }}" class="rounded-circle shadow-sm" style="width: 32px; height: 32px; object-fit: cover;">
                                        <div>
                                            <span class="d-block fw-bold text-dark">{{ $up['patient_name'] }}</span>
                                            <small class="text-muted text-truncate d-inline-block" style="max-width: 140px;">{{ $up['reason'] }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="lh-1 small">
                                        <span class="d-block fw-semibold text-dark">{{ date('M d', strtotime($up['date'])) }}</span>
                                        <span class="text-muted">{{ $up['time'] }}</span>
                                    </div>
                                </td>
                                <td>
                                    @include('partials.status-badge', ['status' => $up['status']])
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('doctor.appointments.show', $up['numeric_id']) }}" class="btn btn-sm btn-light border" title="Inspect">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    @include('partials.empty-state', [
                                        'title' => 'No upcoming appointments',
                                        'message' => 'No future visits logged.'
                                    ])
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
