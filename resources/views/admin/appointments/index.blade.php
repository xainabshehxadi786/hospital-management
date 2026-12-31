@extends('layouts.admin')

@section('title', 'Manage Appointments')
@section('page-title', 'Hospital Appointments Master List')

@section('content')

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
                        <!-- Search: patient/doctor name, phone ya APT code -->
            <div class="col-12 mb-1">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0"
                           placeholder="Search by patient or doctor name, phone or APT code..."
                           value="{{ request('search') }}">
                </div>
            </div>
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
                                    <form method="POST" action="{{ route('admin.appointments.approve', $apt['numeric_id']) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-light border text-success" title="Quick Approve">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                    <!-- Quick Reject Button -->
                                    <button type="button" class="btn btn-light border text-danger" title="Reject Request" onclick="openAdminRejectModal(@js($apt['id']), @js($apt['patient_name']), @js(route('admin.appointments.reject', $apt['numeric_id'])))">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                @endif
                                    
                                <!-- Delete Button (har status ky liye) -->
                                <button type="button" class="btn btn-light border text-danger" title="Delete Appointment"
                                    onclick="openDeleteAppointmentModal(@js($apt['id']), @js(route('admin.appointments.destroy', $apt['numeric_id'])))">
                                    <i class="bi bi-trash3"></i>
                                </button>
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
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 border-top pt-3">
    <small class="text-muted">
        Showing {{ $appointments->firstItem() ?? 0 }} to {{ $appointments->lastItem() ?? 0 }} of {{ $appointments->total() }} appointments
    </small>
    {{ $appointments->links() }}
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
            <form method="POST" action="#" id="adminRejectForm">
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
<!-- Delete Confirmation Modal -->
@include('partials.delete-modal', [
    'modalId' => 'deleteAppointmentModal',
    'title' => 'Delete Appointment',
    'message' => 'Are you sure you want to delete this appointment?',
    'submitText' => 'Delete Appointment',
])
@push('scripts')
<script>
    function openAdminRejectModal(aptId, patientName, actionUrl) {
        document.getElementById('adminRejectModalSubtitle').innerText = 'Rejecting appointment ' + aptId + ' for patient ' + patientName + '.';
        document.getElementById('adminRejectForm').action = actionUrl;
        new bootstrap.Modal(document.getElementById('adminRejectModal')).show();
    }
        function openDeleteAppointmentModal(aptId, actionUrl) {
        document.getElementById('deleteAppointmentModalMessage').innerText =
            'Are you sure you want to delete appointment ' + aptId + '? Its attached medical files will also be removed.';
        document.getElementById('deleteAppointmentModalForm').action = actionUrl;
        new bootstrap.Modal(document.getElementById('deleteAppointmentModal')).show();
    }
</script>
@endpush
@endsection
