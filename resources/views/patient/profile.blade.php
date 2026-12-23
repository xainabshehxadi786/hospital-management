
@extends('layouts.patient')

@section('title', 'My Profile & Records')
@section('page-title', 'Patient Profile & Health Records')

@section('content')

@php
    // Show the age from the date of birth when available, otherwise the saved age
    $age = $patient?->dob
        ? \Carbon\Carbon::parse($patient->dob)->age
        : ($patient?->age ?? '');
@endphp

@include('partials.page-header', [
    'title' => 'My Profile & Medical Files',
    'subtitle' => 'Update personal details, upload health diagnostic reports, and manage security settings.',
    'breadcrumbs' => [
        'Dashboard' => route('patient.dashboard'),
        'My Profile' => '#'
    ]
])

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row g-4">

    <!-- Left Column -->
    <div class="col-lg-7">

        <!-- Personal Details -->
        <div class="card border-0 shadow-sm p-4 mb-4 bg-white">

            <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">
                <i class="bi bi-person-circle text-hms me-2"></i>
                Personal Details
            </h5>

            <form method="POST" action="{{ route('patient.profile.update') }}">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <!-- Name -->
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">
                            Full Name <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control @error('name') is-invalid @enderror"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">
                            Account Email
                        </label>

                        <input
                            type="email"
                            class="form-control bg-light"
                            id="email"
                            value="{{ $user->email }}"
                            readonly
                        >

                        <small class="text-muted">
                            Email cannot be changed directly
                        </small>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">
                            Contact Phone <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control @error('phone') is-invalid @enderror"
                            id="phone"
                            name="phone"
                            value="{{ old('phone', $patient?->phone ?? '') }}"
                            required
                        >

                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- DOB -->
                    <div class="col-md-3">
                        <label for="dob" class="form-label fw-semibold">
                            Date of Birth
                        </label>

                        <input
                            type="date"
                            class="form-control @error('dob') is-invalid @enderror"
                            id="dob"
                            name="dob"
                            value="{{ old('dob', $patient?->dob?->format('Y-m-d') ?? '') }}"
                        >

                        @error('dob')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Age -->
                    <div class="col-md-3">
                        <label for="age" class="form-label fw-semibold">
                            Age (Years)
                        </label>

                        <input
                            type="number"
                            class="form-control @error('age') is-invalid @enderror"
                            id="age"
                            name="age"
                            value="{{ old('age', $age) }}"
                            min="0"
                        >

                        @error('age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Gender -->
                    <div class="col-md-6">
                        <label for="gender" class="form-label fw-semibold">
                            Gender <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-select @error('gender') is-invalid @enderror"
                            id="gender"
                            name="gender"
                            required
                        >
                            <option value="">Select Gender</option>

                            @foreach (['Female', 'Male', 'Other'] as $gender)
                                <option
                                    value="{{ $gender }}"
                                    {{ old('gender', $patient?->gender) == $gender ? 'selected' : '' }}
                                >
                                    {{ $gender }}
                                </option>
                            @endforeach
                        </select>

                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Blood Group -->
                    <div class="col-md-6">
                        <label for="blood_group" class="form-label fw-semibold">
                            Blood Group <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-select @error('blood_group') is-invalid @enderror"
                            id="blood_group"
                            name="blood_group"
                            required
                        >
                            <option value="">Select Blood Group</option>

                            @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                                <option
                                    value="{{ $bg }}"
                                    {{ old('blood_group', $patient?->blood_group) == $bg ? 'selected' : '' }}
                                >
                                    {{ $bg }}
                                </option>
                            @endforeach
                        </select>

                        @error('blood_group')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="col-12">
                        <label for="address" class="form-label fw-semibold">
                            Residential Address
                        </label>

                        <input
                            type="text"
                            class="form-control @error('address') is-invalid @enderror"
                            id="address"
                            name="address"
                            value="{{ old('address', $patient?->address ?? '') }}"
                        >

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Emergency Contact -->
                    <div class="col-12">
                        <label for="emergency_contact" class="form-label fw-semibold">
                            Emergency Contact Person & Phone
                        </label>

                        <input
                            type="text"
                            class="form-control @error('emergency_contact') is-invalid @enderror"
                            id="emergency_contact"
                            name="emergency_contact"
                            value="{{ old('emergency_contact', $patient?->emergency_contact ?? '') }}"
                        >

                        @error('emergency_contact')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn btn-hms px-4">
                            <i class="bi bi-check-circle me-1"></i>
                            Update Personal Profile
                        </button>
                    </div>

                </div>
            </form>
        </div>

        <!-- Medical Documents -->
        <div class="card border-0 shadow-sm p-4 bg-white">

            <h5 class="fw-bold text-dark mb-2">
                <i class="bi bi-file-earmark-medical text-hms me-2"></i>
                My Medical Documents & Reports
            </h5>

            <p class="text-muted small mb-3">
                Upload lab reports, prescriptions, or imaging scans (PDF, JPG or PNG, max 4 MB).
            </p>

            <!-- Upload form -->
            <form method="POST" action="{{ route('patient.profile.files.store') }}" enctype="multipart/form-data"
                  class="mb-4 p-3 bg-light rounded-3 border">
                @csrf

                <div class="row g-2 align-items-start">

                    <div class="col-md-5">
                        <input
                            type="text"
                            name="file_title"
                            class="form-control form-control-sm @error('file_title') is-invalid @enderror"
                            placeholder="Document title"
                            value="{{ old('file_title') }}"
                            required
                        >

                        @error('file_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <input
                            type="file"
                            name="medical_document"
                            class="form-control form-control-sm @error('medical_document') is-invalid @enderror"
                            accept=".pdf,.jpg,.jpeg,.png"
                            required
                        >

                        @error('medical_document')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-hms btn-sm w-100">
                            <i class="bi bi-upload me-1"></i> Upload
                        </button>
                    </div>

                </div>
            </form>

            <!-- Uploaded files list -->
            <div class="d-flex flex-column gap-2">

                @forelse ($files as $f)
                    <div class="d-flex align-items-center justify-content-between p-3 border rounded-3 bg-light">

                        <div class="d-flex align-items-center gap-3 overflow-hidden">
                            <i class="bi bi-file-earmark-medical text-hms fs-4"></i>
                            <div class="overflow-hidden">
                                <strong class="d-block text-dark small text-truncate">{{ $f->original_name }}</strong>
                                <small class="text-muted">
                                    {{ strtoupper(pathinfo($f->original_name, PATHINFO_EXTENSION)) }}
                                    • Added {{ $f->created_at->format('M d, Y') }}
                                </small>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <!-- Download is handled by the shared MedicalFileController -->
                            <a href="{{ route('files.download', $f) }}" class="btn btn-sm btn-light border" title="Download">
                                <i class="bi bi-download"></i>
                            </a>

                            <form method="POST"
                                  action="{{ route('patient.profile.files.destroy', $f) }}"
                                  onsubmit="return confirm('Delete this document?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>

                    </div>
                @empty
                    @include('partials.empty-state', [
                        'title' => 'No documents uploaded',
                        'message' => 'You have not uploaded any medical documents yet.'
                    ])
                @endforelse

            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-lg-5">

        <!-- Patient Profile Card -->
        <div class="card border-0 shadow-sm p-4 text-center mb-4 bg-white">

            <div class="mb-3">
                <img src="https://ui-avatars.com/api/?background=0b6fa4&color=fff&size=150&name={{ urlencode($user->name) }}"
                     alt="{{ $user->name }}"
                     class="rounded-circle shadow-sm"
                     style="width: 90px; height: 90px; object-fit: cover;">
            </div>

            <h5 class="fw-bold text-dark mb-1">
                {{ $user->name }}
            </h5>

            <p class="text-muted small mb-2">
                {{ $user->email }}
            </p>

            <span class="badge bg-danger-subtle text-danger fw-bold mb-3 px-3 py-1">
                Blood: {{ $patient?->blood_group ?? 'Not provided' }}
            </span>

            <div class="d-flex justify-content-around py-2 border-top border-bottom small text-secondary">

                <div>
                    <span class="text-muted d-block">Age</span>
                    <strong class="text-dark">
                        {{ $age !== '' ? $age . ' yrs' : 'Not provided' }}
                    </strong>
                </div>

                <div class="vr"></div>

                <div>
                    <span class="text-muted d-block">Gender</span>
                    <strong class="text-dark">
                        {{ $patient?->gender ?? 'Not provided' }}
                    </strong>
                </div>

                <div class="vr"></div>

                <div>
                    <span class="text-muted d-block">Member Since</span>
                    <strong class="text-dark">
                        {{ $user->created_at?->format('Y') ?? 'N/A' }}
                    </strong>
                </div>

            </div>
        </div>

        <!-- Change Password -->
        <div class="card border-0 shadow-sm p-4 mb-4 bg-white">

            <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">
                <i class="bi bi-shield-lock text-hms me-2"></i>
                Change Password
            </h5>

            <form method="POST" action="{{ route('patient.profile.password') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label small fw-semibold">
                        Current Password <span class="text-danger">*</span>
                    </label>

                    <input
                        type="password"
                        class="form-control @error('current_password') is-invalid @enderror"
                        id="current_password"
                        name="current_password"
                        required
                    >

                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="new_password" class="form-label small fw-semibold">
                        New Password <span class="text-danger">*</span>
                    </label>

                    <input
                        type="password"
                        class="form-control @error('new_password') is-invalid @enderror"
                        id="new_password"
                        name="new_password"
                        required
                    >

                    <small class="text-muted" style="font-size:0.75rem;">
                        Minimum 8 characters
                    </small>

                    @error('new_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="new_password_confirmation"
                           class="form-label small fw-semibold">
                        Confirm New Password <span class="text-danger">*</span>
                    </label>

                    <input
                        type="password"
                        class="form-control"
                        id="new_password_confirmation"
                        name="new_password_confirmation"
                        required
                    >
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-key me-1"></i>
                        Update Password
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

@endsection