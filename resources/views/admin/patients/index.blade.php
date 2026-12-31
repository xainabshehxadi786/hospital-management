@extends('layouts.admin')

@section('title', 'Manage Patients')
@section('page-title', 'Patient Registry')

@section('content')


<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'Patient Registry',
    'subtitle' => 'Lookup registered hospital patients, medical history charts, and visit records.',
    'breadcrumbs' => ['Dashboard' => route('admin.dashboard'), 'Patients' => '#']
])

<!-- Search & Filter Controls -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.patients.index') }}" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by patient ID, name, email, or phone..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="blood_group" class="form-select">
                    <option value="">All Blood Groups</option>
                    <option value="A+" {{ request('blood_group') == 'A+' ? 'selected' : '' }}>A+</option>
                    <option value="A-" {{ request('blood_group') == 'A-' ? 'selected' : '' }}>A-</option>
                    <option value="B+" {{ request('blood_group') == 'B+' ? 'selected' : '' }}>B+</option>
                    <option value="B-" {{ request('blood_group') == 'B-' ? 'selected' : '' }}>B-</option>
                    <option value="AB+" {{ request('blood_group') == 'AB+' ? 'selected' : '' }}>AB+</option>
                    <option value="AB-" {{ request('blood_group') == 'AB-' ? 'selected' : '' }}>AB-</option>
                    <option value="O+" {{ request('blood_group') == 'O+' ? 'selected' : '' }}>O+</option>
                    <option value="O-" {{ request('blood_group') == 'O-' ? 'selected' : '' }}>O-</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-hms flex-grow-1">Filter</button>
                <a href="{{ route('admin.patients.index') }}" class="btn btn-outline-secondary" title="Reset Filters"><i class="bi bi-arrow-counterclockwise"></i></a>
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
                    <th>Patient ID</th>
                    <th>Patient Name</th>
                    <th>Age / Gender</th>
                    <th>Blood Group</th>
                    <th>Phone / Email</th>
                    <th>Registered</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($patients as $pat)
                    <tr>
                        <td>
                            <span class="badge bg-light text-dark border fw-semibold">{{ $pat['id'] }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $pat['avatar'] }}" alt="{{ $pat['name'] }}" class="rounded-circle shadow-sm" style="width: 40px; height: 40px; object-fit: cover;">
                                <div>
                                    <a href="{{ route('admin.patients.show', $pat['numeric_id']) }}" class="text-dark fw-bold text-decoration-none">
                                        {{ $pat['name'] }}
                                    </a>
                                    <small class="d-block text-muted">{{ $pat['email'] }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="text-dark small fw-medium">{{ $pat['age'] }} yrs</span>
                            <small class="d-block text-muted">{{ $pat['gender'] }}</small>
                        </td>
                        <td>
                            <span class="badge bg-danger-subtle text-danger fw-bold px-2 py-1">
                                <i class="bi bi-droplet-fill me-1"></i>{{ $pat['blood_group'] }}
                            </span>
                        </td>
                        <td>
                            <span class="text-dark small fw-medium d-block">{{ $pat['phone'] }}</span>
                            <small class="text-muted">{{ $pat['total_appointments'] }} visits logged</small>
                        </td>
                        <td>
                            <span class="text-muted small">{{ date('M d, Y', strtotime($pat['registered_date'])) }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.patients.show', $pat['numeric_id']) }}" class="btn btn-sm btn-hms-outline d-inline-flex align-items-center gap-1">
                                <i class="bi bi-folder2-open"></i>
                                <span>View File</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            @include('partials.empty-state', [
                                'title' => 'No patients found',
                                'message' => 'No registered patients match your lookup parameters.'
                            ])
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 border-top">
        <small class="text-muted">
            Showing {{ $patients->firstItem() ?? 0 }} to {{ $patients->lastItem() ?? 0 }} of {{ $patients->total() }} patients
        </small>
        {{ $patients->links() }}
    </div>
</div>
@endsection
