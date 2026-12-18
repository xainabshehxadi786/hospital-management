@extends('layouts.admin')

@section('title', 'Manage Doctors')
@section('page-title', 'Medical Staff Directory')

@section('content')
<<<<<<< HEAD
{{-- DUMMY DATA: replace with controller data later --}}
@php
    $doctors = [
        [
            'id' => 1,
            'name' => 'Dr. Alexander Reed',
            'email' => 'alex.reed@medicare.org',
            'specialty' => 'Cardiology',
            'qualification' => 'MBBS, MD (Cardiology), FACC',
            'phone' => '+1 (555) 234-5678',
            'experience' => '12 Years',
            'fee' => '$150',
            'status' => 'active',
            'photo' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=150&q=80',
        ],
        [
            'id' => 2,
            'name' => 'Dr. Emily Watson',
            'email' => 'emily.watson@medicare.org',
            'specialty' => 'Pediatrics',
            'qualification' => 'MBBS, DCH, FAAP',
            'phone' => '+1 (555) 876-5432',
            'experience' => '9 Years',
            'fee' => '$120',
            'status' => 'active',
            'photo' => 'https://images.unsplash.com/photo-1594824813627-24bf54c601f2?auto=format&fit=crop&w=150&q=80',
        ],
        [
            'id' => 3,
            'name' => 'Dr. Marcus Vance',
            'email' => 'marcus.vance@medicare.org',
            'specialty' => 'Orthopedics',
            'qualification' => 'MBBS, MS (Ortho), FRCS',
            'phone' => '+1 (555) 345-6789',
            'experience' => '15 Years',
            'fee' => '$180',
            'status' => 'active',
            'photo' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=150&q=80',
        ],
        [
            'id' => 4,
            'name' => 'Dr. Sophia Patel',
            'email' => 'sophia.patel@medicare.org',
            'specialty' => 'Neurology',
            'qualification' => 'MD, DM (Neurology), PhD',
            'phone' => '+1 (555) 456-7890',
            'experience' => '11 Years',
            'fee' => '$200',
            'status' => 'active',
            'photo' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=150&q=80',
        ],
        [
            'id' => 5,
            'name' => 'Dr. James Martinez',
            'email' => 'j.martinez@medicare.org',
            'specialty' => 'Dermatology',
            'qualification' => 'MBBS, MD (Dermatology)',
            'phone' => '+1 (555) 567-8901',
            'experience' => '7 Years',
            'fee' => '$130',
            'status' => 'inactive',
            'photo' => 'https://images.unsplash.com/photo-1537368910025-700350fe46c7?auto=format&fit=crop&w=150&q=80',
        ],
    ];

    $specialties = ['All Specialties', 'Cardiology', 'Pediatrics', 'Orthopedics', 'Neurology', 'Dermatology', 'General Surgery'];
@endphp

<!-- Page Header with Add Doctor Action -->
@include('partials.page-header', [
    'title' => 'Doctors Management',
    'subtitle' => 'View, filter, manage credentials and on-duty statuses for all medical specialists.',
=======
@include('partials.page-header', [
    'title' => 'Doctors Management',
    'subtitle' => 'View, filter and manage all medical specialists.',
>>>>>>> origin/staging
    'breadcrumbs' => ['Dashboard' => route('admin.dashboard'), 'Doctors' => '#'],
    'actionText' => 'Add New Doctor',
    'actionUrl' => route('admin.doctors.create'),
    'actionIcon' => 'bi bi-person-plus-fill'
])

<<<<<<< HEAD
<!-- Search & Specialty Filter Card -->
=======
<!-- Search & Specialty Filter -->
>>>>>>> origin/staging
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.doctors.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
<<<<<<< HEAD
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by doctor name, email, or qualification..." value="{{ request('search') }}">
=======
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by name, email, phone or qualification..." value="{{ request('search') }}">
>>>>>>> origin/staging
                </div>
            </div>
            <div class="col-md-4">
                <select name="specialty" class="form-select">
<<<<<<< HEAD
                    @foreach ($specialties as $spec)
                        <option value="{{ $spec == 'All Specialties' ? '' : $spec }}" {{ request('specialty') == $spec ? 'selected' : '' }}>{{ $spec }}</option>
=======
                    <option value="">All Specialties</option>
                    @foreach ($specialties as $spec)
                        <option value="{{ $spec }}" {{ request('specialty') == $spec ? 'selected' : '' }}>{{ $spec }}</option>
>>>>>>> origin/staging
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-hms flex-grow-1">Filter</button>
                <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary" title="Reset Filters"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<<<<<<< HEAD
<!-- Doctors Table Card -->
=======
<!-- Doctors Table -->
>>>>>>> origin/staging
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hms align-middle mb-0">
            <thead>
                <tr>
                    <th>Doctor Profile</th>
                    <th>Specialty</th>
                    <th>Phone / Contact</th>
                    <th>Fee / Exp</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($doctors as $doctor)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
<<<<<<< HEAD
                                <img src="{{ $doctor['photo'] }}" alt="{{ $doctor['name'] }}" class="rounded-circle shadow-sm" style="width: 44px; height: 44px; object-fit: cover;">
                                <div>
                                    <span class="d-block fw-bold text-dark">{{ $doctor['name'] }}</span>
                                    <small class="text-muted">{{ $doctor['email'] }}</small>
=======
                                <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->user->name }}" class="rounded-circle shadow-sm" style="width: 44px; height: 44px; object-fit: cover;">
                                <div>
                                    <span class="d-block fw-bold text-dark">{{ $doctor->user->name }}</span>
                                    <small class="text-muted">{{ $doctor->user->email }}</small>
>>>>>>> origin/staging
                                </div>
                            </div>
                        </td>
                        <td>
<<<<<<< HEAD
                            <span class="badge bg-light text-primary border fw-semibold">{{ $doctor['specialty'] }}</span>
                            <small class="d-block text-muted mt-1">{{ $doctor['qualification'] }}</small>
                        </td>
                        <td>
                            <span class="text-dark small fw-medium"><i class="bi bi-telephone text-muted me-1"></i>{{ $doctor['phone'] }}</span>
                        </td>
                        <td>
                            <span class="fw-bold text-hms d-block">{{ $doctor['fee'] }}</span>
                            <small class="text-muted">{{ $doctor['experience'] }}</small>
                        </td>
                        <td>
                            @include('partials.status-badge', ['status' => $doctor['status']])
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('public.doctors.show', $doctor['id']) }}" class="btn btn-light border" title="Preview Public Profile" target="_blank">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                                <a href="{{ route('admin.doctors.edit', $doctor['id']) }}" class="btn btn-light border text-primary" title="Edit Doctor Profile">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button type="button" class="btn btn-light border text-danger" title="Remove Doctor" 
                                    onclick="openDeleteModal('{{ $doctor['name'] }}', '{{ route('admin.doctors.index') }}')">
=======
                            <span class="badge bg-light text-primary border fw-semibold">{{ $doctor->specialty }}</span>
                            <small class="d-block text-muted mt-1">{{ $doctor->qualification }}</small>
                        </td>
                        <td>
                            <span class="text-dark small fw-medium"><i class="bi bi-telephone text-muted me-1"></i>{{ $doctor->phone }}</span>
                        </td>
                        <td>
                            <span class="fw-bold text-hms d-block">${{ number_format($doctor->consultation_fee) }}</span>
                            <small class="text-muted">{{ $doctor->experience_years }} Years</small>
                        </td>
                        <td>
                            @include('partials.status-badge', ['status' => 'active'])
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('public.doctors.show', $doctor->id) }}" class="btn btn-light border" title="Preview Public Profile" target="_blank">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                                <a href="{{ route('admin.doctors.edit', $doctor) }}" class="btn btn-light border text-primary" title="Edit Doctor Profile">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button type="button" class="btn btn-light border text-danger" title="Remove Doctor"
                                    onclick="openDeleteModal(@js($doctor->user->name), @js(route('admin.doctors.destroy', $doctor)))">
>>>>>>> origin/staging
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            @include('partials.empty-state', [
                                'title' => 'No doctors found',
                                'message' => 'No medical doctors match your search or filter criteria.'
                            ])
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

<<<<<<< HEAD
    <!-- Pagination UI Partial -->
    <div class="p-3">
        @include('partials.pagination', ['start' => 1, 'end' => 5, 'total' => 48])
    </div>
</div>

<!-- Reusable Delete Confirmation Modal Partial -->
@include('partials.delete-modal', [
    'modalId' => 'deleteDoctorModal',
    'title' => 'Delete Doctor Profile',
    'message' => 'Are you sure you want to deactivate and remove this doctor record? All associated schedules will be suspended.',
=======
    <!-- Asal pagination (Laravel paginate() sy) -->
    <div class="p-3 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 border-top">
        <small class="text-muted">
            Showing {{ $doctors->firstItem() ?? 0 }} to {{ $doctors->lastItem() ?? 0 }} of {{ $doctors->total() }} doctors
        </small>
        {{ $doctors->links() }}
    </div>
</div>

<!-- Delete Confirmation Modal -->
@include('partials.delete-modal', [
    'modalId' => 'deleteDoctorModal',
    'title' => 'Delete Doctor Profile',
    'message' => 'Are you sure you want to remove this doctor? Their appointments will also be deleted.',
>>>>>>> origin/staging
    'submitText' => 'Delete Doctor'
])

@push('scripts')
<script>
<<<<<<< HEAD
    function openDeleteModal(doctorName, actionUrl) {
        document.getElementById('deleteDoctorModalMessage').innerText = 'Are you sure you want to remove ' + doctorName + ' from the hospital registry?';
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteDoctorModal'));
        deleteModal.show();
    }
</script>
@endpush
@endsection
=======
    // Delete button dabany par modal khulta hai aur form ka action us doctor ka URL ban jata hai
    function openDeleteModal(doctorName, actionUrl) {
        document.getElementById('deleteDoctorModalMessage').innerText =
            'Are you sure you want to remove ' + doctorName + ' from the hospital registry?';
        document.getElementById('deleteDoctorModalForm').action = actionUrl;
        new bootstrap.Modal(document.getElementById('deleteDoctorModal')).show();
    }
</script>
@endpush
@endsection
>>>>>>> origin/staging
