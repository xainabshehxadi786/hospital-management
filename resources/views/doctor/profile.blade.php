@extends('layouts.doctor')

@section('title', 'My Profile')
@section('page-title', 'Doctor Profile & Practice Settings')

@section('content')
{{-- DUMMY DATA: replace with controller data later --}}
@php
    $doctor = [
        'name' => 'Dr. Alexander Reed',
        'email' => 'alex.reed@medicare.org',
        'phone' => '+1 (555) 234-5678',
        'specialty' => 'Cardiology',
        'qualification' => 'MBBS, MD (Cardiology), FACC',
        'experience_years' => 12,
        'consultation_fee' => 150,
        'shift_start' => '09:00',
        'shift_end' => '17:00',
        'available_days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
        'bio' => 'Senior Consultant Cardiologist with over a decade of clinical experience in interventional cardiology, cardiac rehabilitation, echocardiography, and preventive cardiovascular wellness. Fellow of the American College of Cardiology.',
        'photo' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=300&q=80',
    ];

    $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $selectedDays = old('available_days', $doctor['available_days']);
@endphp

<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'Doctor Profile & Clinical Preferences',
    'subtitle' => 'Update your professional credentials, consultation schedule, and portal security.',
    'breadcrumbs' => ['Dashboard' => route('doctor.dashboard'), 'My Profile' => '#']
])

<div class="row g-4">
    <!-- Left Column: Profile Edit Form -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">
                <i class="bi bi-person-lines-fill text-hms me-2"></i>Personal & Medical Credentials
            </h5>

            <form method="POST" action="#" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- Photo with Live Preview -->
                    <div class="col-12 d-flex flex-column flex-sm-row align-items-center gap-4 mb-2 p-3 bg-light rounded-3">
                        <div class="img-preview-box shadow-sm" style="width: 100px; height: 100px;">
                            <img id="doctorSelfPhotoPreview" src="{{ $doctor['photo'] }}" alt="{{ $doctor['name'] }}">
                        </div>
                        <div class="flex-grow-1">
                            <label for="doctorPhotoUpload" class="form-label fw-semibold small mb-1">Update Doctor Portrait</label>
                            <input type="file" class="form-control form-control-sm @error('photo') is-invalid @enderror" id="doctorPhotoUpload" name="photo" accept="image/*" onchange="previewDoctorSelfPhoto(this)">
                            <small class="text-muted">Recommended: Professional headshot, square aspect ratio, max 2MB.</small>
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Name -->
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Doctor Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $doctor['name']) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email (Read-only or editable) -->
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Hospital Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $doctor['email']) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">Direct Phone <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $doctor['phone']) }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Specialty -->
                    <div class="col-md-6">
                        <label for="specialty" class="form-label fw-semibold">Medical Specialty <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('specialty') is-invalid @enderror" id="specialty" name="specialty" value="{{ old('specialty', $doctor['specialty']) }}" required>
                        @error('specialty')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Qualification -->
                    <div class="col-md-8">
                        <label for="qualification" class="form-label fw-semibold">Qualifications & Fellowships <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('qualification') is-invalid @enderror" id="qualification" name="qualification" value="{{ old('qualification', $doctor['qualification']) }}" required>
                        @error('qualification')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Experience Years -->
                    <div class="col-md-4">
                        <label for="experience_years" class="form-label fw-semibold">Experience (Years) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('experience_years') is-invalid @enderror" id="experience_years" name="experience_years" value="{{ old('experience_years', $doctor['experience_years']) }}" required>
                        @error('experience_years')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Consultation Timings & Days -->
                    <div class="col-12 mt-4">
                        <h6 class="fw-bold text-dark mb-2">Available Consultation Days</h6>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach ($daysOfWeek as $day)
                                <div class="form-check form-check-inline border rounded p-2 px-3 bg-light">
                                    <input class="form-check-input" type="checkbox" id="profile_day_{{ $day }}" name="available_days[]" value="{{ $day }}" {{ in_array($day, (array)$selectedDays) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-medium text-dark" for="profile_day_{{ $day }}">{{ $day }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="shift_start" class="form-label fw-semibold">Clinic Shift Start</label>
                        <input type="time" class="form-control" id="shift_start" name="shift_start" value="{{ old('shift_start', $doctor['shift_start']) }}">
                    </div>

                    <div class="col-md-6">
                        <label for="shift_end" class="form-label fw-semibold">Clinic Shift End</label>
                        <input type="time" class="form-control" id="shift_end" name="shift_end" value="{{ old('shift_end', $doctor['shift_end']) }}">
                    </div>

                    <!-- Bio -->
                    <div class="col-12">
                        <label for="bio" class="form-label fw-semibold">Doctor Bio & Patient Guidance</label>
                        <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio" rows="4">{{ old('bio', $doctor['bio']) }}</textarea>
                        @error('bio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn btn-hms px-4">
                            <i class="bi bi-check-circle me-1"></i> Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Column: Change Password Card -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">
                <i class="bi bi-shield-lock text-hms me-2"></i>Change Password
            </h5>

            <form method="POST" action="#">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label fw-semibold small">Current Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required>
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">New Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                    <small class="text-muted" style="font-size:0.75rem;">Minimum 8 characters with numbers & symbols</small>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label fw-semibold small">Confirm New Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-key me-1"></i> Update Password
                    </button>
                </div>
            </form>
        </div>

        <!-- Clinic Security Guidelines Card -->
        <div class="card border-0 shadow-sm p-4 bg-light">
            <h6 class="fw-bold text-dark mb-2">Hospital Policy Notice</h6>
            <p class="text-muted small mb-0">
                Any modifications to medical license credentials or consulting departments will trigger a routine compliance review by the Medical Superintendent before publishing to public directories.
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function previewDoctorSelfPhoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('doctorSelfPhotoPreview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection
