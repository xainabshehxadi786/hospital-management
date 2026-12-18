@extends('layouts.patient')

@section('title', 'My Appointments')
@section('page-title', 'My Appointment History')

@section('content')
{{-- DUMMY DATA: replace with controller data later --}}
@php
    $appointments = [
        [
            'id' => 'APT-1089',
            'numeric_id' => 1,
            'doctor_name' => 'Dr. Alexander Reed',
            'specialty' => 'Cardiology',
            'qualification' => 'MBBS, MD (Cardiology), FACC',
            'doctor_photo' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=100&q=80',
            'date' => '2026-11-23',
            'time' => '10:30 AM',
            'venue' => 'Cardiology OPD, Room 304',
            'fee' => '$150.00',
            'reason' => 'Quarterly ECG & hypertension check with chest tightness review.',
            'status' => 'pending',
            'can_cancel' => true,
        ],
        [
            'id' => 'APT-0945',
            'numeric_id' => 2,
            'doctor_name' => 'Dr. Alexander Reed',
            'specialty' => 'Cardiology',
            'qualification' => 'MBBS, MD (Cardiology), FACC',
            'doctor_photo' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=100&q=80',
            'date' => '2026-08-15',
            'time' => '02:00 PM',
            'venue' => 'Cardiology OPD, Room 304',
            'fee' => '$150.00',
            'reason' => 'Initial consultation for elevated pulse rate and fatigue.',
            'status' => 'completed',
            'can_cancel' => false,
        ],
        [
            'id' => 'APT-0812',
            'numeric_id' => 3,
            'doctor_name' => 'Dr. Emily Watson',
            'specialty' => 'Pediatrics',
            'qualification' => 'MBBS, DCH, FAAP',
            'doctor_photo' => 'https://images.unsplash.com/photo-1594824813627-24bf54c601f2?auto=format&fit=crop&w=100&q=80',
            'date' => '2026-04-10',
            'time' => '11:00 AM',
            'venue' => 'Pediatrics OPD, Room 102',
            'fee' => '$120.00',
            'reason' => 'Annual family health screening and booster vaccination update.',
            'status' => 'completed',
            'can_cancel' => false,
        ],
        [
            'id' => 'APT-0701',
            'numeric_id' => 4,
            'doctor_name' => 'Dr. Marcus Vance',
            'specialty' => 'Orthopedics',
            'qualification' => 'MBBS, MS (Ortho), FRCS',
            'doctor_photo' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=100&q=80',
            'date' => '2026-01-20',
            'time' => '03:30 PM',
            'venue' => 'Orthopedics Clinic, Wing B',
            'fee' => '$180.00',
            'reason' => 'Sprained ankle assessment after outdoor sports.',
            'status' => 'cancelled',
            'can_cancel' => false,
        ],
    ];
@endphp

<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'My Appointments',
    'subtitle' => 'View confirmed clinic bookings, past consultations, and cancellation options.',
    'breadcrumbs' => ['Dashboard' => route('patient.dashboard'), 'My Appointments' => '#'],
    'actionText' => 'Book New Appointment',
    'actionUrl' => route('patient.appointments.create'),
    'actionIcon' => 'bi bi-calendar-plus-fill'
])

<!-- Appointments List Cards -->
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hms align-middle mb-0">
            <thead>
                <tr>
                    <th>Ref #</th>
                    <th>Doctor & Specialty</th>
                    <th>Schedule & Room</th>
                    <th>Fee</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($appointments as $apt)
                    <tr>
                        <td>
                            <span class="badge bg-light text-dark border fw-bold">{{ $apt['id'] }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $apt['doctor_photo'] }}" alt="{{ $apt['doctor_name'] }}" class="rounded-circle shadow-sm" style="width: 42px; height: 42px; object-fit: cover;">
                                <div>
                                    <span class="d-block fw-bold text-dark">{{ $apt['doctor_name'] }}</span>
                                    <small class="text-primary fw-medium">{{ $apt['specialty'] }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="lh-1 small">
                                <span class="d-block fw-bold text-dark">{{ date('l, M d, Y', strtotime($apt['date'])) }}</span>
                                <span class="text-muted">{{ $apt['time'] }} • {{ $apt['venue'] }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="fw-bold text-hms">{{ $apt['fee'] }}</span>
                        </td>
                        <td>
                            @include('partials.status-badge', ['status' => $apt['status']])
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('patient.appointments.show', $apt['numeric_id']) }}" class="btn btn-light border text-dark" title="View Details">
                                    <i class="bi bi-eye"></i> Details
                                </a>

                                @if ($apt['can_cancel'])
                                    <button type="button" class="btn btn-light border text-danger" title="Cancel Appointment" onclick="openCancelModal('{{ $apt['id'] }}', '{{ $apt['doctor_name'] }}')">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            @include('partials.empty-state', [
                                'title' => 'No appointments found',
                                'message' => 'You have no recorded appointments in this category.',
                                'actionText' => 'Book Appointment',
                                'actionUrl' => route('patient.appointments.create')
                            ])
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination UI Partial -->
    <div class="p-3">
        @include('partials.pagination', ['start' => 1, 'end' => 4, 'total' => 4])
    </div>
</div>

<!-- Modal: Cancel Appointment Confirmation -->
<div class="modal fade" id="cancelAppointmentModal" tabindex="-1" aria-labelledby="cancelAppointmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fs-6 fw-bold" id="cancelAppointmentModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Cancel Appointment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="#">
                @csrf
                @method('DELETE')
                <div class="modal-body py-4 text-center">
                    <div class="text-danger mb-3">
                        <i class="bi bi-calendar-x fs-1"></i>
                    </div>
                    <p class="text-secondary mb-0" id="cancelModalMessage">
                        Are you sure you want to cancel this scheduled appointment?
                    </p>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Keep Appointment</button>
                    <button type="submit" class="btn btn-danger px-4">Yes, Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openCancelModal(aptId, doctorName) {
        document.getElementById('cancelModalMessage').innerText = 'Are you sure you want to cancel appointment ' + aptId + ' with ' + doctorName + '? The time slot will be released.';
        const modal = new bootstrap.Modal(document.getElementById('cancelAppointmentModal'));
        modal.show();
    }
</script>
@endpush
@endsection
