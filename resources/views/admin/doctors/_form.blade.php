{{-- 
  MediCare HMS - Shared Doctor Form Partial
  Reused across admin/doctors/create.blade.php and admin/doctors/edit.blade.php
--}}
@php
    $doctor = $doctor ?? null;
    $specialtiesList = [
        'Cardiology', 'Pediatrics', 'Orthopedics', 'Neurology', 
        'Dermatology', 'General Surgery', 'Internal Medicine', 
        'Gynecology & Obstetrics', 'Ophthalmology', 'Psychiatry'
    ];
    $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $selectedDays = old('available_days', $doctor['available_days'] ?? ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday']);
@endphp

@csrf

<div class="row g-4">
    <!-- Left Column: Personal & Professional Details -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">
                <i class="bi bi-person-lines-fill text-hms me-2"></i>Professional Information
            </h5>

            <div class="row g-3">
                <!-- Doctor Full Name -->
                <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold">Doctor Full Name <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $doctor['name'] ?? '') }}" 
                           placeholder="e.g. Dr. Alexander Reed" 
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Professional Email -->
                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold">Hospital / Professional Email <span class="text-danger">*</span></label>
                    <input type="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           value="{{ old('email', $doctor['email'] ?? '') }}" 
                           placeholder="doctor@medicare.org" 
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
<<<<<<< HEAD
=======
                                @if (!$doctor)
                    <!-- Login Password (sirf naya doctor banate waqt) -->
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold">Login Password <span class="text-danger">*</span></label>
                        <input type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               id="password" name="password" minlength="8" required>
                        <small class="text-muted">Minimum 8 characters</small>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="8" required>
                    </div>
                @endif
>>>>>>> origin/staging

                <!-- Contact Phone -->
                <div class="col-md-6">
                    <label for="phone" class="form-label fw-semibold">Contact Phone Number <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control @error('phone') is-invalid @enderror" 
                           id="phone" 
                           name="phone" 
                           value="{{ old('phone', $doctor['phone'] ?? '') }}" 
                           placeholder="+1 (555) 000-0000" 
                           required>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Specialty Select -->
                <div class="col-md-6">
                    <label for="specialty" class="form-label fw-semibold">Department / Specialty <span class="text-danger">*</span></label>
                    <select class="form-select @error('specialty') is-invalid @enderror" id="specialty" name="specialty" required>
                        <option value="">Select Specialty</option>
                        @foreach ($specialtiesList as $spec)
                            <option value="{{ $spec }}" {{ old('specialty', $doctor['specialty'] ?? '') == $spec ? 'selected' : '' }}>
                                {{ $spec }}
                            </option>
                        @endforeach
                    </select>
                    @error('specialty')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Qualifications -->
                <div class="col-md-6">
                    <label for="qualification" class="form-label fw-semibold">Medical Qualifications <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control @error('qualification') is-invalid @enderror" 
                           id="qualification" 
                           name="qualification" 
                           value="{{ old('qualification', $doctor['qualification'] ?? '') }}" 
                           placeholder="e.g. MBBS, MD (Cardiology), FCPS" 
                           required>
                    <small class="text-muted">Separate multiple degrees with commas</small>
                    @error('qualification')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Experience Years -->
                <div class="col-md-3">
                    <label for="experience_years" class="form-label fw-semibold">Experience <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" 
                               class="form-control @error('experience_years') is-invalid @enderror" 
                               id="experience_years" 
                               name="experience_years" 
                               min="0" 
                               max="60" 
                               value="{{ old('experience_years', $doctor['experience_years'] ?? 8) }}" 
                               required>
                        <span class="input-group-text">Years</span>
                    </div>
                    @error('experience_years')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Consultation Fee -->
                <div class="col-md-3">
                    <label for="consultation_fee" class="form-label fw-semibold">Fee ($) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" 
                               class="form-control @error('consultation_fee') is-invalid @enderror" 
                               id="consultation_fee" 
                               name="consultation_fee" 
                               min="0" 
                               step="5" 
                               value="{{ old('consultation_fee', $doctor['consultation_fee'] ?? 150) }}" 
                               required>
                    </div>
                    @error('consultation_fee')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Doctor Biography -->
                <div class="col-12">
                    <label for="bio" class="form-label fw-semibold">Doctor Biography & Clinical Focus</label>
                    <textarea class="form-control @error('bio') is-invalid @enderror" 
                              id="bio" 
                              name="bio" 
                              rows="4" 
                              placeholder="Write a brief professional overview, clinical expertise, research interests, and bedside philosophy...">{{ old('bio', $doctor['bio'] ?? '') }}</textarea>
                    @error('bio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Schedule & Availability Card -->
        <div class="card border-0 shadow-sm p-4 mt-4">
            <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">
                <i class="bi bi-calendar3 text-hms me-2"></i>Consultation Schedule & Timings
            </h5>

            <div class="row g-3">
                <!-- Available Days (Checkboxes) -->
                <div class="col-12">
                    <label class="form-label fw-semibold d-block">Available Consultation Days <span class="text-danger">*</span></label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($daysOfWeek as $day)
                            <div class="form-check form-check-inline border rounded p-2 px-3 bg-light">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="day_{{ $day }}" 
                                       name="available_days[]" 
                                       value="{{ $day }}"
                                       {{ in_array($day, (array)$selectedDays) ? 'checked' : '' }}>
                                <label class="form-check-label fw-medium text-dark" for="day_{{ $day }}">{{ $day }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Shift Timings -->
                <div class="col-md-6">
                    <label for="shift_start" class="form-label fw-semibold">Shift Start Time</label>
                    <input type="time" class="form-control" id="shift_start" name="shift_start" value="{{ old('shift_start', $doctor['shift_start'] ?? '09:00') }}">
                </div>
                <div class="col-md-6">
                    <label for="shift_end" class="form-label fw-semibold">Shift End Time</label>
                    <input type="time" class="form-control" id="shift_end" name="shift_end" value="{{ old('shift_end', $doctor['shift_end'] ?? '17:00') }}">
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Photo & Verification Uploads -->
    <div class="col-lg-4">
        <!-- Photo Upload with Live JS Preview -->
        <div class="card border-0 shadow-sm p-4 mb-4 text-center">
            <h6 class="fw-bold text-dark mb-3 text-start">Doctor Photo</h6>

            <div class="d-flex flex-column align-items-center mb-3">
                <div class="img-preview-box mb-2" id="photoPreviewContainer">
                    <img id="doctorPhotoPreview" 
                         src="{{ $doctor['photo'] ?? 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=150&q=80' }}" 
                         alt="Doctor Preview">
                </div>
                <small class="text-muted">Accepts JPG, PNG (Max: 2MB)</small>
            </div>

            <div class="mb-2">
                <input type="file" 
                       class="form-control form-control-sm @error('photo') is-invalid @enderror" 
                       id="doctorPhotoInput" 
                       name="photo" 
                       accept="image/*" 
                       onchange="previewDoctorPhoto(this)">
                @error('photo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Verification Documents -->
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h6 class="fw-bold text-dark mb-2">Medical License & Verification</h6>
            <p class="text-muted small mb-3">Upload medical council registration, board certifications, or national ID in PDF format.</p>

            <div class="mb-3">
                <label for="verification_document" class="form-label small fw-semibold">License Document (PDF, DOCX)</label>
                <input type="file" 
                       class="form-control form-control-sm @error('verification_document') is-invalid @enderror" 
                       id="verification_document" 
                       name="verification_document" 
                       accept=".pdf,.doc,.docx">
                @error('verification_document')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @if (!empty($doctor['verification_file']))
                <div class="p-2 bg-light rounded border d-flex align-items-center justify-content-between small">
                    <div class="d-flex align-items-center gap-2 text-truncate">
                        <i class="bi bi-file-earmark-pdf-fill text-danger fs-5"></i>
                        <span class="text-truncate">{{ $doctor['verification_file'] }}</span>
                    </div>
                    <span class="badge bg-success-subtle text-success">Verified</span>
                </div>
            @endif
        </div>

        <!-- Submit & Cancel Buttons -->
        <div class="card border-0 shadow-sm p-3">
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-hms py-2 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i> {{ $buttonText ?? 'Save Doctor Profile' }}
                </button>
                <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary">
                    Cancel & Return
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Small pure JavaScript for instant image preview --}}
<script>
    function previewDoctorPhoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('doctorPhotoPreview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
