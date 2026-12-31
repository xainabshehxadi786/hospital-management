@extends('layouts.doctor')

@section('title', 'My Patients')
@section('page-title', 'My Patient Roster')

@section('content')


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
                            <button type="button" class="btn btn-sm btn-hms-outline" onclick="openPatientHistoryModal(@js($pat))">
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
       <div class="p-3 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 border-top">
            <small class="text-muted">
                Showing {{ $patients->firstItem() ?? 0 }} to {{ $patients->lastItem() ?? 0 }} of {{ $patients->total() }} patients
            </small>
            {{ $patients->links() }}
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
                <ul class="list-group list-group-flush border rounded-3" id="histTimeline"></ul>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Close</button>
                
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openPatientHistoryModal(p) {
        document.getElementById('histPatientName').innerText = p.name;
        document.getElementById('histPatientId').innerText = 'File ID: ' + p.id;
        document.getElementById('histConcernText').innerText = p.primary_concern;
        document.getElementById('histVisitsCount').innerText = p.total_visits + ' Total Visits Logged';

        const list = document.getElementById('histTimeline');
        list.innerHTML = '';
        p.history.forEach(function (h) {
            const li = document.createElement('li');
            li.className = 'list-group-item d-flex justify-content-between align-items-center py-2 small';

            const left = document.createElement('div');
            const title = document.createElement('strong');
            title.className = 'd-block text-dark';
            title.textContent = h.title;
            const note = document.createElement('small');
            note.className = 'text-muted';
            note.textContent = h.note;
            left.appendChild(title);
            left.appendChild(note);

            const date = document.createElement('span');
            date.className = 'text-muted';
            date.textContent = h.date;

            li.appendChild(left);
            li.appendChild(date);
            list.appendChild(li);
        });

        new bootstrap.Modal(document.getElementById('patientHistoryModal')).show();
    }
</script>
@endpush
@endsection
