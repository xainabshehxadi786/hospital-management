@extends('layouts.admin')

@section('title', 'Manage Appointments')
@section('page-title', 'Hospital Appointments Master List')

@section('content')
{{-- DUMMY DATA: replace with controller data later --}}
@php
    $appointments = [
        [
            'id' => 'APT-1089',
            'numeric_id' => 1,
            'patient_name' => 'Sarah Jenkins',
            'patient_phone' => '+1 (555) 321-7654',
            'patient_avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=100&q=80',
            'doctor_name' => 'Dr. Alexander Reed',
            'specialty' => 'Cardiology',
            'date' => '2026-11-23',
            'time' => '10:30 AM',
            'reason' => 'Routine follow-up for irregular heartbeat and mild hypertension.',
            'status' => 'pending',
            'fee' => '$150',
        ],
        [
            'id' => 'APT-1088',
            'numeric_id' => 2,
            'patient_name' => 'Michael Chen',
            'patient_phone' => '+1 (555) 432-8765',
            'patient_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80',
            'doctor_name' => 'Dr. Emily Watson',
            'specialty' => 'Pediatrics',
            'date' => '2026-11-23',
            'time' => '11:15 AM',
            'reason' => 'Child vaccination booster schedule & growth checkup.',
            'status' => 'approved',
            'fee' => '$120',
        ],
        [
            'id' => 'APT-1087',
            'numeric_id' => 3,
            'patient_name' => 'David Miller',
            'patient_phone' => '+1 (555) 543-9876',
            'patient_avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=100&q=80',
            'doctor_name' => 'Dr. Marcus Vance',
            'specialty' => 'Orthopedics',
            'date' => '2026-11-22',
            'time' => '02:00 PM',
            'reason' => 'Post-op knee ligament rehabilitation assessment.',
            'status' => 'completed',
            'fee' => '$180',
        ],
        [
            'id' => 'APT-1086',
            'numeric_id' => 4,
            'patient_name' => 'Jessica Taylor',
            'patient_phone' => '+1 (555) 654-0987',
            'patient_avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=100&q=80',
            'doctor_name' => 'Dr. Sophia Patel',
            'specialty' => 'Neurology',
            'date' => '2026-11-21',
            'time' => '04:30 PM',
            'reason' => 'Persistent migraine aura symptoms & light sensitivity.',
            'status' => 'rejected',
            'fee' => '$200',
        ],
        [
            'id' => 'APT-1085',
            'numeric_id' => 5,
            'patient_name' => 'Robert Wilson',
            'patient_phone' => '+1 (555) 765-1098',
            'patient_avatar' => 'https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?auto=format&fit=crop&w=100&q=80',
            'doctor_name' => 'Dr. James Martinez',
            'specialty' => 'Dermatology',
            'date' => '2026-11-24',
            'time' => '09:00 AM',
            'reason' => 'Skin lesion biopsy examination follow-up.',
            'status' => 'approved',
            'fee' => '$130',
        ],
    ];

    $doctorsList = ['Dr. Alexander Reed', 'Dr. Emily Watson', 'Dr. Marcus Vance', 'Dr. Sophia Patel', 'Dr. James Martinez'];
@endphp

<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'Appointments Management',
    'subtitle' => 'Review incoming booking requests, verify medical notes, and confirm clinic schedules.',
    'breadcrumbs' => ['Dashboard' => route('admin.dashboard'), 'Appointments' => '#']
])

<!-- Filters Row Card -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.appointments.index') }}" class="row g-2 align-items-center">
            <!-- Filter by Status -->
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <!-- Filter by Doctor -->
            <div class="col-md-3">
                <select name="doctor" class="form-select">
                    <option value="">All Doctors</option>
                    @foreach ($doctorsList as $doc)
                        <option value="{{ $doc }}" {{ request('doctor') == $doc ? 'selected' : '' }}>{{ $doc }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter by Date -->
            <div class="col-md-3">
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
            </div>

            <!-- Action Buttons -->
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-hms flex-grow-1">Filter</button>
                <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary" title="Reset Filters"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Appointments Table Card -->
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hms align-middle mb-0">
            <thead>
                <tr>
                    <th>Ref #</th>
                    <th>Patient</th>
                    <th>Assigned Doctor</th>
                    <th>Schedule</th>
                    <th>Reason / Purpose</th>
                    <th>Status</th>
                    <th class="text-end">Quick Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($appointments as $apt)
                    <tr>
                        <td>
                            <span class="badge bg-light text-dark border fw-bold">{{ $apt['id'] }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $apt['patient_avatar'] }}" alt="{{ $apt['patient_name'] }}" class="rounded-circle shadow-sm" style="width: 36px; height: 36px; object-fit: cover;">
                                <div>
                                    <span class="d-block fw-bold text-dark">{{ $apt['patient_name'] }}</span>
                                    <small class="text-muted">{{ $apt['patient_phone'] }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="lh-1">
                                <span class="d-block fw-semibold text-dark">{{ $apt['doctor_name'] }}</span>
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
                            <span class="text-secondary small d-inline-block text-truncate" style="max-width: 200px;" title="{{ $apt['reason'] }}">
                                {{ $apt['reason'] }}
                            </span>
                        </td>
                        <td>
                            @include('partials.status-badge', ['status' => $apt['status']])
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.appointments.show', $apt['numeric_id']) }}" class="btn btn-light border" title="Inspect Full Details">
                                    <i class="bi bi-eye"></i>
                                </a>

                                @if ($apt['status'] == 'pending')
                                    <!-- Quick Approve Button -->
                                    <button type="button" class="btn btn-light border text-success" title="Quick Approve" onclick="alert('Appointment {{ $apt['id'] }} marked Approved!')">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                    <!-- Quick Reject Button -->
                                    <button type="button" class="btn btn-light border text-danger" title="Reject Request" onclick="openAdminRejectModal('{{ $apt['id'] }}', '{{ $apt['patient_name'] }}')">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            @include('partials.empty-state', [
                                'title' => 'No appointments found',
                                'message' => 'No appointment records matched your current query parameters.'
                            ])
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination UI Partial -->
    <div class="p-3">
        @include('partials.pagination', ['start' => 1, 'end' => 5, 'total' => 3840])
    </div>
</div>

<!-- Rejection Reason Modal -->
<div class="modal fade" id="adminRejectModal" tabindex="-1" aria-labelledby="adminRejectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fs-6 fw-bold" id="adminRejectModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Reject Appointment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="#">
                @csrf
                <div class="modal-body py-3">
                    <p class="small text-secondary mb-3" id="adminRejectModalSubtitle">
                        Please indicate why this appointment cannot be confirmed so the patient is notified.
                    </p>
                    <div class="mb-3">
                        <label for="reject_reason" class="form-label fw-semibold small">Reason for Rejection <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="reject_reason" name="reject_reason" rows="3" placeholder="e.g., Doctor is unavailable due to emergency surgery, please rebook on alternative slot..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4">Confirm Rejection</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openAdminRejectModal(aptId, patientName) {
        document.getElementById('adminRejectModalSubtitle').innerText = 'Rejecting appointment ' + aptId + ' for patient ' + patientName + '.';
        const modal = new bootstrap.Modal(document.getElementById('adminRejectModal'));
        modal.show();
    }
</script>
@endpush
@endsection
