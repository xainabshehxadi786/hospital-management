@extends('layouts.patient')

@section('title', 'My Profile & Records')
@section('page-title', 'Patient Profile & Health Records')

@section('content')
{{-- DUMMY DATA: replace with controller data later --}}
@php
    $patient = [
        'name' => 'Sarah Jenkins',
        'email' => 'sarah.j@gmail.com',
        'phone' => '+1 (555) 321-7654',
        'age' => 28,
        'gender' => 'Female',
        'blood_group' => 'O+',
        'dob' => '1998-05-14',
        'address' => '450 Maple Avenue, Apt 3B, Springfield, IL',
        'emergency_contact' => 'Mark Jenkins (+1 555-987-1234)',
        'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80',
    ];

    $uploadedFiles = [
        [
            'id' => 1,
            'title' => 'Chest_XRay_Diagnostic_Report.pdf',
            'type' => 'Radiology & Imaging',
            'date' => '2026-08-15',
            'size' => '3.8 MB'
        ],
        [
            'id' => 2,
            'title' => 'Lipid_Panel_Laboratory_Results.pdf',
            'type' => 'Pathology Blood Test',
            'date' => '2026-04-10',
            'size' => '1.2 MB'
        ],
        [
            'id' => 3,
            'title' => 'Vaccination_Immunization_Card.pdf',
            'type' => 'Immunization Record',
            'date' => '2025-11-01',
            'size' => '850 KB'
        ]
    ];
@endphp

<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'My Profile & Medical Files',
    'subtitle' => 'Update personal details, upload health diagnostic reports, and manage security settings.',
    'breadcrumbs' => ['Dashboard' => route('patient.dashboard'), 'My Profile' => '#']
])

<div class="row g-4">
    <!-- Left Column: Personal Information Form -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
            <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">
                <i class="bi bi-person-circle text-hms me-2"></i>Personal Details
            </h5>

            <form method="POST" action="#">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- Name -->
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $patient['name']) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email (Read-Only) -->
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Account Email</label>
                        <input type="email" class="form-control bg-light" id="email" name="email" value="{{ $patient['email'] }}" readonly>
                        <small class="text-muted">Email cannot be changed directly</small>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">Contact Phone <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $patient['phone']) }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Date of Birth -->
                    <div class="col-md-3">
                        <label for="dob" class="form-label fw-semibold">Date of Birth</label>
                        <input type="date" class="form-control @error('dob') is-invalid @enderror" id="dob" name="dob" value="{{ old('dob', $patient['dob']) }}">
                        @error('dob')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Age -->
                    <div class="col-md-3">
                        <label for="age" class="form-label fw-semibold">Age (Years)</label>
                        <input type="number" class="form-control @error('age') is-invalid @enderror" id="age" name="age" value="{{ old('age', $patient['age']) }}">
                        @error('age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Gender -->
                    <div class="col-md-6">
                        <label for="gender" class="form-label fw-semibold">Gender <span class="text-danger">*</span></label>
                        <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                            <option value="Female" {{ old('gender', $patient['gender']) == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Male" {{ old('gender', $patient['gender']) == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Other" {{ old('gender', $patient['gender']) == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Blood Group -->
                    <div class="col-md-6">
                        <label for="blood_group" class="form-label fw-semibold">Blood Group <span class="text-danger">*</span></label>
                        <select class="form-select @error('blood_group') is-invalid @enderror" id="blood_group" name="blood_group" required>
                            @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                                <option value="{{ $bg }}" {{ old('blood_group', $patient['blood_group']) == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                            @endforeach
                        </select>
                        @error('blood_group')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="col-12">
                        <label for="address" class="form-label fw-semibold">Residential Address</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $patient['address']) }}">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Emergency Contact -->
                    <div class="col-12">
                        <label for="emergency_contact" class="form-label fw-semibold">Emergency Contact Person & Phone</label>
                        <input type="text" class="form-control @error('emergency_contact') is-invalid @enderror" id="emergency_contact" name="emergency_contact" value="{{ old('emergency_contact', $patient['emergency_contact']) }}">
                        @error('emergency_contact')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn btn-hms px-4">
                            <i class="bi bi-check-circle me-1"></i> Update Personal Profile
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Upload Medical History Files -->
        <div class="card border-0 shadow-sm p-4 bg-white">
            <h5 class="fw-bold text-dark mb-2">
                <i class="bi bi-file-earmark-medical text-hms me-2"></i>My Medical Documents & Reports
            </h5>
            <p class="text-muted small mb-3">Upload lab reports, prescriptions, or imaging scans to keep in your permanent hospital file.</p>

            <form method="POST" action="#" enctype="multipart/form-data" class="mb-4 p-3 bg-light rounded-3 border">
                @csrf
                <div class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <input type="text" name="file_title" class="form-control form-control-sm" placeholder="Document title (e.g. ECG Test Aug 2026)" required>
                    </div>
                    <div class="col-md-4">
                        <input type="file" name="medical_document" class="form-control form-control-sm" accept=".pdf,.jpg,.png" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-hms btn-sm w-100">
                            <i class="bi bi-upload me-1"></i> Upload
                        </button>
                    </div>
                </div>
            </form>

            <!-- Uploaded Files List -->
            <div class="d-flex flex-column gap-2">
                @forelse ($uploadedFiles as $f)
                    <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3 text-truncate">
                            <i class="bi bi-file-earmark-pdf-fill text-danger fs-3"></i>
                            <div class="lh-sm text-truncate">
                                <strong class="d-block text-dark small text-truncate">{{ $f['title'] }}</strong>
                                <small class="text-muted">{{ $f['type'] }} • {{ $f['size'] }} • Added {{ date('M d, Y', strtotime($f['date'])) }}</small>
                            </div>
                        </div>
                        <div class="d-flex gap-2 ms-2">
                            <button type="button" class="btn btn-sm btn-light border" onclick="alert('Downloading {{ $f['title'] }}...');">
                                <i class="bi bi-download"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-light border text-danger" onclick="if(confirm('Delete {{ $f['title'] }}?')) alert('File deleted.');">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </div>
                @empty
                    @include('partials.empty-state', [
                        'title' => 'No documents uploaded',
                        'message' => 'Upload past lab reports and scans to share with your doctors.'
                    ])
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right Column: Avatar & Password Management -->
    <div class="col-lg-5">
        <!-- Patient Mini Profile Card -->
        <div class="card border-0 shadow-sm p-4 text-center mb-4 bg-white">
            <img src="{{ $patient['avatar'] }}" alt="{{ $patient['name'] }}" class="rounded-circle shadow mx-auto mb-3" style="width: 100px; height: 100px; object-fit: cover;">
            <h5 class="fw-bold text-dark mb-1">{{ $patient['name'] }}</h5>
            <span class="badge bg-danger-subtle text-danger fw-bold mb-3 px-3 py-1">Blood: {{ $patient['blood_group'] }}</span>

            <div class="d-flex justify-content-around py-2 border-top border-bottom small text-secondary">
                <div>
                    <span class="text-muted d-block">Age</span>
                    <strong class="text-dark">{{ $patient['age'] }} yrs</strong>
                </div>
                <div class="vr"></div>
                <div>
                    <span class="text-muted d-block">Gender</span>
                    <strong class="text-dark">{{ $patient['gender'] }}</strong>
                </div>
                <div class="vr"></div>
                <div>
                    <span class="text-muted d-block">Member Since</span>
                    <strong class="text-dark">2025</strong>
                </div>
            </div>
        </div>

        <!-- Change Password Card -->
        <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
            <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">
                <i class="bi bi-shield-lock text-hms me-2"></i>Change Password
            </h5>

            <form method="POST" action="#">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label small fw-semibold">Current Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required>
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="new_password" class="form-label small fw-semibold">New Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control @error('new_password') is-invalid @enderror" id="new_password" name="new_password" required>
                    <small class="text-muted" style="font-size:0.75rem;">Minimum 8 characters</small>
                    @error('new_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="new_password_confirmation" class="form-label small fw-semibold">Confirm New Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-key me-1"></i> Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
