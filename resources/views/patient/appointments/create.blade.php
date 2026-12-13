@extends('layouts.patient')

@section('title', 'Book Appointment')
@section('page-title', 'Schedule a Doctor Visit')

@section('content')
{{-- DUMMY DATA: replace with controller data later --}}
@php
    $doctors = [
        [
            'id' => 1,
            'name' => 'Dr. Alexander Reed',
            'specialty' => 'Cardiology',
            'qualification' => 'MBBS, MD (Cardiology), FACC',
            'fee' => '$150.00',
            'days' => 'Mon, Tue, Wed, Thu, Fri',
            'photo' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=150&q=80',
        ],
        [
            'id' => 2,
            'name' => 'Dr. Emily Watson',
            'specialty' => 'Pediatrics',
            'qualification' => 'MBBS, DCH, FAAP',
            'fee' => '$120.00',
            'days' => 'Mon, Tue, Wed, Thu, Fri, Sat',
            'photo' => 'https://images.unsplash.com/photo-1594824813627-24bf54c601f2?auto=format&fit=crop&w=150&q=80',
        ],
        [
            'id' => 3,
            'name' => 'Dr. Marcus Vance',
            'specialty' => 'Orthopedics',
            'qualification' => 'MBBS, MS (Ortho), FRCS',
            'fee' => '$180.00',
            'days' => 'Tue, Thu, Sat',
            'photo' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=150&q=80',
        ],
        [
            'id' => 4,
            'name' => 'Dr. Sophia Patel',
            'specialty' => 'Neurology',
            'qualification' => 'MD, DM (Neurology), PhD',
            'fee' => '$200.00',
            'days' => 'Mon, Tue, Wed, Thu',
            'photo' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=150&q=80',
        ],
    ];

    $preselectedDoctorId = request('doctor_id', 1);
    $selectedDoctor = collect($doctors)->firstWhere('id', (int)$preselectedDoctorId) ?? $doctors[0];

    $timeSlots = [
        '09:00 AM - 09:30 AM',
        '09:30 AM - 10:00 AM',
        '10:30 AM - 11:00 AM',
        '11:30 AM - 12:00 PM',
        '02:00 PM - 02:30 PM',
        '02:30 PM - 03:00 PM',
        '03:30 PM - 04:00 PM',
        '04:30 PM - 05:00 PM',
    ];
@endphp

<!-- Page Header Component -->
@include('partials.page-header', [
    'title' => 'Book a Medical Appointment',
    'subtitle' => 'Select a specialist, choose your preferred time slot, and attach relevant lab or imaging records.',
    'breadcrumbs' => ['Dashboard' => route('patient.dashboard'), 'Book Appointment' => '#']
])

<form method="POST" action="#" enctype="multipart/form-data">
    @csrf

    <div class="row g-4">
        <!-- Left Column: Booking Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">
                    <i class="bi bi-calendar-event text-hms me-2"></i>Consultation Details
                </h5>

                <div class="row g-3">
                    <!-- Doctor Selection -->
                    <div class="col-12">
                        <label for="doctor_id" class="form-label fw-semibold">Choose Specialist Doctor <span class="text-danger">*</span></label>
                        <select class="form-select @error('doctor_id') is-invalid @enderror" id="doctor_id" name="doctor_id" required onchange="updateDoctorSidebarCard(this)">
                            @foreach ($doctors as $doc)
                                <option value="{{ $doc['id'] }}" 
                                        data-name="{{ $doc['name'] }}"
                                        data-specialty="{{ $doc['specialty'] }}"
                                        data-qualification="{{ $doc['qualification'] }}"
                                        data-fee="{{ $doc['fee'] }}"
                                        data-days="{{ $doc['days'] }}"
                                        data-photo="{{ $doc['photo'] }}"
                                        {{ old('doctor_id', $preselectedDoctorId) == $doc['id'] ? 'selected' : '' }}>
                                    {{ $doc['name'] }} — {{ $doc['specialty'] }} ({{ $doc['fee'] }})
                                </option>
                            @endforeach
                        </select>
                        @error('doctor_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Appointment Date -->
                    <div class="col-md-6">
                        <label for="appointment_date" class="form-label fw-semibold">Preferred Consultation Date <span class="text-danger">*</span></label>
                        <input type="date" 
                               class="form-control @error('appointment_date') is-invalid @enderror" 
                               id="appointment_date" 
                               name="appointment_date" 
                               value="{{ old('appointment_date', date('Y-m-d', strtotime('+1 day'))) }}" 
                               min="{{ date('Y-m-d') }}" 
                               required>
                        @error('appointment_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Time Slot Selection -->
                    <div class="col-md-6">
                        <label for="time_slot" class="form-label fw-semibold">Available Time Slot <span class="text-danger">*</span></label>
                        <select class="form-select @error('time_slot') is-invalid @enderror" id="time_slot" name="time_slot" required>
                            <option value="">Select a slot...</option>
                            @foreach ($timeSlots as $slot)
                                <option value="{{ $slot }}" {{ old('time_slot') == $slot ? 'selected' : '' }}>
                                    {{ $slot }}
                                </option>
                            @endforeach
                        </select>
                        @error('time_slot')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Reason / Symptoms -->
                    <div class="col-12">
                        <label for="symptoms" class="form-label fw-semibold">Reason for Visit / Symptoms Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('symptoms') is-invalid @enderror" 
                                  id="symptoms" 
                                  name="symptoms" 
                                  rows="4" 
                                  placeholder="Briefly describe your symptoms, duration, current medications, or the reason for this medical consultation..." 
                                  required>{{ old('symptoms') }}</textarea>
                        @error('symptoms')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Medical Files Upload Card with Preview -->
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold text-dark mb-2">
                    <i class="bi bi-paperclip text-hms me-2"></i>Attach Relevant Medical Records
                </h5>
                <p class="text-muted small mb-3">You can upload past prescriptions, blood test results, or diagnostic imaging scans (PDF, JPG, PNG). Maximum 5MB per file.</p>

                <div class="file-upload-dropzone mb-3" onclick="document.getElementById('medicalFilesInput').click()">
                    <i class="bi bi-cloud-arrow-up-fill fs-1 text-hms mb-2 d-block"></i>
                    <strong class="d-block text-dark">Click to browse or drop medical files here</strong>
                    <small class="text-muted">Supports multiple files</small>
                </div>

                <input type="file" 
                       class="d-none @error('medical_files.*') is-invalid @enderror" 
                       id="medicalFilesInput" 
                       name="medical_files[]" 
                       multiple 
                       accept=".pdf,.png,.jpg,.jpeg,.docx" 
                       onchange="displaySelectedFileNames(this)">

                @error('medical_files.*')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror

                <!-- Selected Files List Container -->
                <div id="selectedFilesList" class="d-flex flex-column gap-2"></div>
            </div>
        </div>

        <!-- Right Column: Doctor Info Card & Confirmation -->
        <div class="col-lg-4">
            <!-- Dynamic Doctor Overview Card -->
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">Selected Doctor Profile</h6>

                <div class="text-center mb-3">
                    <img id="sideDoctorPhoto" src="{{ $selectedDoctor['photo'] }}" alt="{{ $selectedDoctor['name'] }}" class="rounded-circle shadow-sm mb-2" style="width: 80px; height: 80px; object-fit: cover;">
                    <h6 class="fw-bold text-dark mb-0" id="sideDoctorName">{{ $selectedDoctor['name'] }}</h6>
                    <span class="badge bg-light text-primary border small mt-1" id="sideDoctorSpecialty">{{ $selectedDoctor['specialty'] }}</span>
                </div>

                <ul class="list-unstyled small mb-3 d-flex flex-column gap-2">
                    <li>
                        <span class="text-muted d-block">Qualifications:</span>
                        <strong class="text-dark" id="sideDoctorQualification">{{ $selectedDoctor['qualification'] }}</strong>
                    </li>
                    <li>
                        <span class="text-muted d-block">Consulting Days:</span>
                        <span class="text-dark fw-medium" id="sideDoctorDays">{{ $selectedDoctor['days'] }}</span>
                    </li>
                    <li class="border-top pt-2 mt-2 d-flex justify-content-between align-items-center">
                        <span class="text-muted">Consultation Fee:</span>
                        <strong class="text-hms fs-5" id="sideDoctorFee">{{ $selectedDoctor['fee'] }}</strong>
                    </li>
                </ul>

                <div class="p-2 bg-light rounded-3 small text-muted text-center">
                    Payment is handled securely at the hospital desk during registration.
                </div>
            </div>

            <!-- Submit Booking Button -->
            <div class="card border-0 shadow-sm p-4">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-hms btn-lg py-2">
                        <i class="bi bi-check2-circle me-1"></i> Confirm Appointment
                    </button>
                    <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-secondary">
                        Cancel & Return
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    // Update Doctor Sidebar info dynamically on select change
    function updateDoctorSidebarCard(select) {
        const option = select.options[select.selectedIndex];
        if (option) {
            document.getElementById('sideDoctorName').innerText = option.getAttribute('data-name');
            document.getElementById('sideDoctorSpecialty').innerText = option.getAttribute('data-specialty');
            document.getElementById('sideDoctorQualification').innerText = option.getAttribute('data-qualification');
            document.getElementById('sideDoctorFee').innerText = option.getAttribute('data-fee');
            document.getElementById('sideDoctorDays').innerText = option.getAttribute('data-days');
            document.getElementById('sideDoctorPhoto').src = option.getAttribute('data-photo');
        }
    }

    // Display selected file names with file icon & size
    function displaySelectedFileNames(input) {
        const container = document.getElementById('selectedFilesList');
        container.innerHTML = '';
        if (input.files && input.files.length > 0) {
            for (let i = 0; i < input.files.length; i++) {
                const file = input.files[i];
                const sizeKb = (file.size / 1024).toFixed(1);
                const fileRow = document.createElement('div');
                fileRow.className = 'p-2 border rounded bg-light d-flex align-items-center justify-content-between small';
                fileRow.innerHTML = `
                    <div class="d-flex align-items-center gap-2 text-truncate">
                        <i class="bi bi-file-earmark-check-fill text-success fs-5"></i>
                        <span class="fw-semibold text-dark text-truncate">${file.name}</span>
                        <span class="text-muted">(${sizeKb} KB)</span>
                    </div>
                    <span class="badge bg-success-subtle text-success">Ready</span>
                `;
                container.appendChild(fileRow);
            }
        }
    }
</script>
@endpush
@endsection
