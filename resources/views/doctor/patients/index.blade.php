@extends('layouts.doctor')

@section('title', 'My Patients')
@section('page-title', 'My Patient Roster')

@section('content')
{{-- DUMMY DATA: replace with controller data later --}}
@php
    $patients = [
        [
            'id' => 'PAT-1001',
            'numeric_id' => 1,
            'name' => 'Sarah Jenkins',
            'age' => 28,
            'gender' => 'Female',
            'phone' => '+1 (555) 321-7654',
            'blood_group' => 'O+',
            'total_visits' => 4,
            'last_visit' => '2026-11-23',
            'primary_concern' => 'Cardiovascular follow-up & hypertension',
            'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=100&q=80',
        ],
        [
            'id' => 'PAT-1007',
            'numeric_id' => 7,
            'name' => 'James Peterson',
            'age' => 46,
            'gender' => 'Male',
            'phone' => '+1 (555) 876-1234',
            'blood_group' => 'A+',
            'total_visits' => 2,
            'last_visit' => '2026-11-23',
            'primary_concern' => 'Holter monitor test interpretation',
            'avatar' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=100&q=80',
        ],
        [
            'id' => 'PAT-1012',
            'numeric_id' => 12,
            'name' => 'Linda Rodriguez',
            'age' => 55,
            'gender' => 'Female',
            'phone' => '+1 (555) 456-7890',
            'blood_group' => 'B+',
            'total_visits' => 6,
            'last_visit' => '2026-11-22',
            'primary_concern' => 'Post-stent coronary evaluation',
            'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80',
        ],
        [
            'id' => 'PAT-1015',
            'numeric_id' => 15,
            'name' => 'Daniel Scott',
            'age' => 39,
            'gender' => 'Male',
            'phone' => '+1 (555) 890-1234',
            'blood_group' => 'O-',
            'total_visits' => 3,
            'last_visit' => '2026-11-15',
            'primary_concern' => 'Preventive stress test screening',
            'avatar' => 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?auto=format&fit=crop&w=100&q=80',
        ],
    ];
@endphp

<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'My Assigned Patients',
    'subtitle' => 'Patients who have consulted or scheduled outpatient visits in your clinic.',
    'breadcrumbs' => ['Dashboard' => route('doctor.dashboard'), 'Patients' => '#']
])

<!-- Search Box -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('doctor.patients.index') }}" class="row g-2 align-items-center">
            <div class="col-md-9">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search patient by name, ID, or phone number..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-hms flex-grow-1">Search</button>
                <a href="{{ route('doctor.patients.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Patients Table Card -->
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hms align-middle mb-0">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Age / Gender</th>
                    <th>Blood Group</th>
                    <th>Total Visits</th>
                    <th>Last Visit</th>
                    <th>Clinical Concern</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($patients as $pat)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $pat['avatar'] }}" alt="{{ $pat['name'] }}" class="rounded-circle shadow-sm" style="width: 38px; height: 38px; object-fit: cover;">
                                <div>
                                    <span class="d-block fw-bold text-dark">{{ $pat['name'] }}</span>
                                    <small class="text-muted">{{ $pat['id'] }} • {{ $pat['phone'] }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="text-dark small">{{ $pat['age'] }} yrs</span>
                            <small class="text-muted d-block">{{ $pat['gender'] }}</small>
                        </td>
                        <td>
                            <span class="badge bg-danger-subtle text-danger fw-bold">
                                {{ $pat['blood_group'] }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border fw-semibold">{{ $pat['total_visits'] }} Visits</span>
                        </td>
                        <td>
                            <span class="text-dark small fw-medium">{{ date('M d, Y', strtotime($pat['last_visit'])) }}</span>
                        </td>
                        <td>
                            <small class="text-secondary text-truncate d-inline-block" style="max-width: 200px;">
                                {{ $pat['primary_concern'] }}
                            </small>
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-hms-outline" onclick="openPatientHistoryModal('{{ $pat['name'] }}', '{{ $pat['id'] }}', '{{ $pat['primary_concern'] }}', '{{ $pat['total_visits'] }}')">
                                <i class="bi bi-clock-history me-1"></i> View History
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            @include('partials.empty-state', [
                                'title' => 'No patients found',
                                'message' => 'No patients in your records match the search criteria.'
                            ])
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination UI Partial -->
    <div class="p-3">
        @include('partials.pagination', ['start' => 1, 'end' => 4, 'total' => 420])
    </div>
</div>

<!-- Modal: Quick Patient Clinical History -->
<div class="modal fade" id="patientHistoryModal" tabindex="-1" aria-labelledby="patientHistoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-hms text-white">
                <h5 class="modal-title fs-6 fw-bold" id="patientHistoryModalLabel">
                    <i class="bi bi-folder2-open me-2"></i> Patient Medical File History
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 mb-4">
                    <div>
                        <h5 class="fw-bold text-dark mb-0" id="histPatientName">Patient Name</h5>
                        <small class="text-muted" id="histPatientId">PAT-0000</small>
                    </div>
                    <div>
                        <span class="badge bg-hms text-white px-3 py-2" id="histVisitsCount">0 Total Visits</span>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mb-2">Primary Diagnosis & Ongoing Clinical Notes</h6>
                <div class="p-3 border rounded-3 bg-body-tertiary mb-3">
                    <p class="mb-0 text-secondary" id="histConcernText">Diagnosis notes</p>
                </div>

                <h6 class="fw-bold text-dark mb-2">Previous Consultation Timeline</h6>
                <ul class="list-group list-group-flush border rounded-3">
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2 small">
                        <div>
                            <strong class="d-block text-dark">Follow-up ECG & Blood Pressure Check</strong>
                            <small class="text-muted">Prescribed Amlodipine 5mg • Notes: Stable vital readings</small>
                        </div>
                        <span class="text-muted">Aug 15, 2026</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2 small">
                        <div>
                            <strong class="d-block text-dark">Initial Outpatient Cardiology Consultation</strong>
                            <small class="text-muted">Diagnostic lab work ordered • Resting heart rate 94 bpm</small>
                        </div>
                        <span class="text-muted">Apr 10, 2026</span>
                    </li>
                </ul>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Close</button>
                <a href="{{ route('doctor.appointments.create', 1) ?? '#' }}" class="btn btn-hms" onclick="alert('Creating follow-up appointment slot...')">
                    <i class="bi bi-calendar-plus me-1"></i> Schedule Follow-up
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openPatientHistoryModal(name, id, concern, visits) {
        document.getElementById('histPatientName').innerText = name;
        document.getElementById('histPatientId').innerText = 'File ID: ' + id;
        document.getElementById('histConcernText').innerText = concern;
        document.getElementById('histVisitsCount').innerText = visits + ' Total Visits Logged';
        const modal = new bootstrap.Modal(document.getElementById('patientHistoryModal'));
        modal.show();
    }
</script>
@endpush
@endsection
