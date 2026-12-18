@extends('layouts.doctor')

@section('title', 'My Appointments')
@section('page-title', 'My Clinical Appointments')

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
            'date' => '2026-11-23',
            'time' => '10:30 AM',
            'reason' => 'Quarterly ECG & hypertension check with chest tightness review.',
            'status' => 'pending',
            'attached_files_count' => 2,
        ],
        [
            'id' => 'APT-1090',
            'numeric_id' => 2,
            'patient_name' => 'James Peterson',
            'patient_phone' => '+1 (555) 876-1234',
            'patient_avatar' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=100&q=80',
            'date' => '2026-11-23',
            'time' => '11:15 AM',
            'reason' => 'Holter monitor test interpretation and rhythm analysis.',
            'status' => 'approved',
            'attached_files_count' => 1,
        ],
        [
            'id' => 'APT-1091',
            'numeric_id' => 3,
            'patient_name' => 'Linda Rodriguez',
            'patient_phone' => '+1 (555) 456-7890',
            'patient_avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80',
            'date' => '2026-11-22',
            'time' => '02:00 PM',
            'reason' => 'Post-stent placement 6-month evaluation and echocardiogram.',
            'status' => 'completed',
            'attached_files_count' => 3,
        ],
        [
            'id' => 'APT-1092',
            'numeric_id' => 4,
            'patient_name' => 'Thomas Walker',
            'patient_phone' => '+1 (555) 678-2345',
            'patient_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=100&q=80',
            'date' => '2026-11-20',
            'time' => '04:00 PM',
            'reason' => 'Routine cardiology clearance for orthopedic elective surgery.',
            'status' => 'rejected',
            'attached_files_count' => 0,
        ],
        [
            'id' => 'APT-1094',
            'numeric_id' => 5,
            'patient_name' => 'Daniel Scott',
            'patient_phone' => '+1 (555) 890-1234',
            'patient_avatar' => 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?auto=format&fit=crop&w=100&q=80',
            'date' => '2026-11-24',
            'time' => '09:30 AM',
            'reason' => 'Cardiac stress test prep & preventive risk consultation.',
            'status' => 'approved',
            'attached_files_count' => 1,
        ],
    ];
@endphp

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
                                    <!-- Accept Button -->
                                    <button type="button" class="btn btn-light border text-success" title="Accept Appointment" onclick="alert('Appointment {{ $apt['id'] }} accepted!')">
                                        <i class="bi bi-check-lg"></i> Accept
                                    </button>
                                    <!-- Reject Button -->
                                    <button type="button" class="btn btn-light border text-danger" title="Decline Appointment" onclick="alert('Appointment {{ $apt['id'] }} declined.')">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                @elseif ($apt['status'] == 'approved')
                                    <!-- Mark Completed Button -->
                                    <button type="button" class="btn btn-light border text-primary" title="Complete Consultation" onclick="alert('Marking {{ $apt['id'] }} as Completed!')">
                                        <i class="bi bi-check2-all"></i> Complete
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
                                'message' => 'No appointments found for your filter selection.'
                            ])
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination UI Partial -->
    <div class="p-3">
        @include('partials.pagination', ['start' => 1, 'end' => 5, 'total' => 45])
    </div>
</div>
@endsection
