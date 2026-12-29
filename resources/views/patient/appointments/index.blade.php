@extends('layouts.patient')

@section('title', 'My Appointments')
@section('page-title', 'My Appointment History')

@section('content')

<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'My Appointments',
    'subtitle' => 'View confirmed clinic bookings, past consultations, and cancellation options.',
    'breadcrumbs' => ['Dashboard' => route('patient.dashboard'), 'My Appointments' => '#'],
    'actionText' => 'Book New Appointment',
    'actionUrl' => route('patient.appointments.create'),
    'actionIcon' => 'bi bi-calendar-plus-fill'
])

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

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
                                    <a href="{{ route('patient.appointments.edit', $apt['numeric_id']) }}" class="btn btn-light border text-dark" title="Edit Appointment">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                @endif
                                @if ($apt['can_cancel'])
                                    <button type="button" class="btn btn-light border text-danger" title="Cancel Appointment" onclick="openCancelModal({{ $apt['numeric_id'] }}, @js($apt['id']), @js($apt['doctor_name']))">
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

    <div class="p-3 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 border-top">
        <small class="text-muted">
            Showing {{ $appointments->firstItem() ?? 0 }}
            to {{ $appointments->lastItem() ?? 0 }}
            of {{ $appointments->total() }} appointments
        </small>

        {{ $appointments->links() }}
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
            <!-- The form action is filled in by openCancelModal() below -->
            <form method="POST" action="#" id="cancelForm">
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
    // id = database id of the appointment, aptCode = display code like APT-1001
    function openCancelModal(id, aptCode, doctorName) {
        document.getElementById('cancelForm').action = "{{ url('patient/appointments') }}/" + id;
        document.getElementById('cancelModalMessage').innerText = 'Are you sure you want to cancel appointment ' + aptCode + ' with ' + doctorName + '? The time slot will be released.';
        const modal = new bootstrap.Modal(document.getElementById('cancelAppointmentModal'));
        modal.show();
    }
</script>
@endpush
@endsection