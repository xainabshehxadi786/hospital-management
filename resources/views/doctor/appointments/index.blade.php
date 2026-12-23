@extends('layouts.doctor')

@section('title', 'My Appointments')
@section('page-title', 'My Clinical Appointments')

@section('content')


<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'My Appointments',
    'subtitle' => 'Manage patient appointments, accept pending bookings, or mark consultations completed.',
    'breadcrumbs' => ['Dashboard' => route('doctor.dashboard'), 'My Appointments' => '#']
])

<!-- Search & Status Filter Card -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('doctor.appointments.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by patient name or phone..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Acceptance</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved / Scheduled</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Declined</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-hms flex-grow-1">Filter</button>
                <a href="{{ route('doctor.appointments.index') }}" class="btn btn-outline-secondary" title="Reset Filters"><i class="bi bi-arrow-counterclockwise"></i></a>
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
                    <th>Date & Time</th>
                    <th>Chief Complaint</th>
                    <th>Files</th>
                    <th>Status</th>
                    <th class="text-end">Clinical Actions</th>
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
                            @if ($apt['attached_files_count'] > 0)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                    <i class="bi bi-paperclip"></i> {{ $apt['attached_files_count'] }} File(s)
                                </span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            @include('partials.status-badge', ['status' => $apt['status']])
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('doctor.appointments.show', $apt['numeric_id']) }}" class="btn btn-light border" title="View Patient Details & Charts">
                                    <i class="bi bi-eye"></i>
                                </a>

                               @if ($apt['status'] == 'pending')
                                    <form method="POST" action="{{ route('doctor.appointments.accept', $apt['numeric_id']) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-light border text-success" title="Accept Appointment">
                                            <i class="bi bi-check-lg"></i> Accept
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('doctor.appointments.decline', $apt['numeric_id']) }}" class="d-inline" onsubmit="return confirm('Decline this appointment?')">
                                        @csrf
                                        <button type="submit" class="btn btn-light border text-danger" title="Decline Appointment">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                @elseif ($apt['status'] == 'approved')
                                    <form method="POST" action="{{ route('doctor.appointments.complete', $apt['numeric_id']) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-light border text-primary" title="Complete Consultation">
                                            <i class="bi bi-check2-all"></i> Complete
                                        </button>
                                    </form>
                                @endif  
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            @include('partials.empty-state', [
                                'title' => 'No appointments found',
                                'message' => 'No appointments found for your filter selection.'
                            ])
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination UI Partial -->
   <div class="p-3 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 border-top">
    <small class="text-muted">
        Showing {{ $appointments->firstItem() ?? 0 }} to {{ $appointments->lastItem() ?? 0 }} of {{ $appointments->total() }} appointments
    </small>
    {{ $appointments->links() }}
</div>
</div>
@endsection
