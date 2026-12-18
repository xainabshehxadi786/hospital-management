@extends('layouts.public')

<<<<<<< HEAD
@section('title', 'Dr. Alexander Reed - Cardiology Specialist - MediCare Hospital')

@section('content')
{{-- DUMMY DATA: replace with controller data later --}}
@php
    $doctor = [
        'id' => 1,
        'name' => 'Dr. Alexander Reed',
        'specialty' => 'Cardiology & Heart Care',
        'department' => 'Department of Cardiovascular Diseases',
        'qualification' => 'MBBS (Hons), MD (Cardiology), FACC, FSCAI',
        'experience' => '12+ Years Clinical Practice',
        'consultation_fee' => '$150.00',
        'rating' => '4.9 / 5.0 (124 Verified Reviews)',
        'photo' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=600&q=80',
        'phone' => '+1 (555) 234-5678',
        'email' => 'alex.reed@medicare.org',
        'room' => 'OPD Clinic #304, Medical Wing A',
        
        'bio' => 'Dr. Alexander Reed is an internationally trained Consultant Interventional Cardiologist with over 12 years of specialized medical practice. He completed his advanced fellowship in coronary interventions and structural heart therapies at Johns Hopkins Medicine. Dr. Reed has performed more than 2,000 successful cardiac interventions and takes an evidence-based, compassionate approach to heart wellness and preventative care.',
        
        'education' => [
            ['degree' => 'Doctor of Medicine (MD) in Cardiology', 'institution' => 'Johns Hopkins School of Medicine', 'year' => '2014'],
            ['degree' => 'Fellow of the American College of Cardiology (FACC)', 'institution' => 'American College of Cardiology', 'year' => '2016'],
            ['degree' => 'Bachelor of Medicine & Bachelor of Surgery (MBBS)', 'institution' => 'University of Illinois College of Medicine', 'year' => '2010'],
        ],

        'schedule' => [
            ['day' => 'Monday', 'hours' => '09:00 AM - 05:00 PM', 'status' => 'Available'],
            ['day' => 'Tuesday', 'hours' => '09:00 AM - 05:00 PM', 'status' => 'Available'],
            ['day' => 'Wednesday', 'hours' => '09:00 AM - 01:00 PM', 'status' => 'Morning Shift'],
            ['day' => 'Thursday', 'hours' => '09:00 AM - 05:00 PM', 'status' => 'Available'],
            ['day' => 'Friday', 'hours' => '09:00 AM - 04:00 PM', 'status' => 'Available'],
            ['day' => 'Saturday', 'hours' => 'Emergency On-Call Only', 'status' => 'On-Call'],
            ['day' => 'Sunday', 'hours' => 'Closed', 'status' => 'Off-Duty'],
        ],

        'expertise' => [
            'Coronary Angioplasty & Stenting',
            'Preventative Cardiovascular Screenings',
            'Echocardiography & Doppler Imaging',
            'Hypertension & Lipid Disorders',
            'Heart Failure Management',
            'Pacemaker & ICD Follow-ups',
        ]
    ];
=======
@section('title', $doctor->user->name . ' - ' . $doctor->specialty . ' - MediCare Hospital')

@section('content')
@php
    $allDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $availableDays = $doctor->available_days ?? [];
    $bookUrl = route('patient.appointments.create') . '?doctor_id=' . $doctor->id;
>>>>>>> origin/staging
@endphp

<!-- Doctor Profile Hero Banner -->
<section class="bg-hms-dark text-white py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-3 text-center text-md-start">
<<<<<<< HEAD
                <img src="{{ $doctor['photo'] }}" alt="{{ $doctor['name'] }}" class="rounded-4 shadow-lg border border-3 border-white img-fluid" style="max-height: 250px; object-fit: cover;">
            </div>
            <div class="col-md-6">
                <span class="badge bg-hms-accent text-white px-3 py-1 rounded-pill mb-2">{{ $doctor['specialty'] }}</span>
                <h1 class="fw-bold mb-1">{{ $doctor['name'] }}</h1>
                <p class="text-white-50 mb-2">{{ $doctor['qualification'] }}</p>
                <div class="d-flex flex-wrap gap-3 small text-white-50 mb-3">
                    <span><i class="bi bi-geo-alt-fill text-hms-accent me-1"></i>{{ $doctor['room'] }}</span>
                    <span><i class="bi bi-briefcase-fill text-hms-accent me-1"></i>{{ $doctor['experience'] }}</span>
                    <span><i class="bi bi-star-fill text-warning me-1"></i>{{ $doctor['rating'] }}</span>
                </div>
                <div class="fw-bold fs-5 text-hms-light">
                    Consultation Fee: <span class="text-white">{{ $doctor['consultation_fee'] }}</span>
                </div>
            </div>
            <div class="col-md-3 text-center text-md-end">
                <a href="{{ route('patient.appointments.create') }}?doctor_id={{ $doctor['id'] }}" class="btn btn-hms-accent btn-lg px-4 shadow d-inline-flex align-items-center gap-2">
                    <i class="bi bi-calendar2-check-fill"></i>
                    <span>Book Appointment</span>
                </a>
                <small class="d-block text-white-50 mt-2">Instant online confirmation</small>
=======
                <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->user->name }}" class="rounded-4 shadow-lg border border-3 border-white img-fluid" style="max-height: 250px; object-fit: cover;">
            </div>
            <div class="col-md-6">
                <span class="badge bg-hms-accent text-white px-3 py-1 rounded-pill mb-2">{{ $doctor->specialty }}</span>
                <h1 class="fw-bold mb-1">{{ $doctor->user->name }}</h1>
                <p class="text-white-50 mb-2">{{ $doctor->qualification }}</p>
                <div class="d-flex flex-wrap gap-3 small text-white-50 mb-3">
                    <span><i class="bi bi-briefcase-fill text-hms-accent me-1"></i>{{ $doctor->experience_years }} Years Experience</span>
                    <span><i class="bi bi-clock-fill text-hms-accent me-1"></i>{{ $doctor->shift_label }}</span>
                </div>
                <div class="fw-bold fs-5 text-hms-light">
                    Consultation Fee: <span class="text-white">${{ number_format($doctor->consultation_fee, 2) }}</span>
                </div>
            </div>
            <div class="col-md-3 text-center text-md-end">
                <a href="{{ $bookUrl }}" class="btn btn-hms-accent btn-lg px-4 shadow d-inline-flex align-items-center gap-2">
                    <i class="bi bi-calendar2-check-fill"></i>
                    <span>Book Appointment</span>
                </a>
>>>>>>> origin/staging
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
<<<<<<< HEAD
        <!-- Left Column: Biography & Education -->
        <div class="col-lg-7">
            <!-- About Doctor -->
            <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
                <h4 class="fw-bold text-dark mb-3 border-bottom pb-2">
                    <i class="bi bi-person-lines-fill text-hms me-2"></i>About {{ $doctor['name'] }}
                </h4>
                <p class="text-secondary" style="line-height: 1.8;">
                    {{ $doctor['bio'] }}
                </p>

                <h5 class="fw-bold text-dark mt-4 mb-3">Clinical Specialties & Areas of Focus</h5>
                <div class="row g-2">
                    @foreach ($doctor['expertise'] as $item)
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2 p-2 bg-light rounded-3 small">
                                <i class="bi bi-check-circle-fill text-hms"></i>
                                <span class="fw-medium text-dark">{{ $item }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Education & Credentials -->
            <div class="card border-0 shadow-sm p-4 bg-white">
                <h4 class="fw-bold text-dark mb-3 border-bottom pb-2">
                    <i class="bi bi-mortarboard-fill text-hms me-2"></i>Education & Fellowships
                </h4>
                <div class="d-flex flex-column gap-3">
                    @foreach ($doctor['education'] as $edu)
                        <div class="d-flex align-items-start gap-3 p-3 bg-light rounded-3">
                            <div class="stat-card-icon primary" style="width: 44px; height: 44px; font-size: 1.25rem;">
                                <i class="bi bi-award"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0">{{ $edu['degree'] }}</h6>
                                <span class="text-secondary small">{{ $edu['institution'] }}</span>
                                <small class="text-muted d-block mt-1">Conferred in {{ $edu['year'] }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Column: Clinic Timings & Booking Card -->
        <div class="col-lg-5">
            <!-- Consultation Timings Table -->
=======
        <!-- Left Column: About -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
                <h4 class="fw-bold text-dark mb-3 border-bottom pb-2">
                    <i class="bi bi-person-lines-fill text-hms me-2"></i>About {{ $doctor->user->name }}
                </h4>
                <p class="text-secondary" style="line-height: 1.8;">
                    {{ $doctor->bio ?: 'Biography will be added soon.' }}
                </p>
            </div>
        </div>

        <!-- Right Column: Schedule & Contact -->
        <div class="col-lg-5">
>>>>>>> origin/staging
            <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
                <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">
                    <i class="bi bi-clock-history text-hms me-2"></i>Clinic Consultation Schedule
                </h5>

                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <tbody>
<<<<<<< HEAD
                            @foreach ($doctor['schedule'] as $sched)
                                <tr>
                                    <td class="fw-semibold text-dark py-2">{{ $sched['day'] }}</td>
                                    <td class="text-muted small py-2">{{ $sched['hours'] }}</td>
                                    <td class="text-end py-2">
                                        @if ($sched['status'] == 'Available')
                                            <span class="badge bg-success-subtle text-success small">Open</span>
                                        @elseif ($sched['status'] == 'Morning Shift')
                                            <span class="badge bg-info-subtle text-info small">Morning</span>
                                        @else
                                            <span class="badge bg-light text-muted border small">{{ $sched['status'] }}</span>
                                        @endif
                                    </td>
=======
                            @foreach ($allDays as $day)
                                <tr>
                                    <td class="fw-semibold text-dark py-2">{{ $day }}</td>
                                    @if (in_array($day, $availableDays))
                                        <td class="text-muted small py-2">{{ $doctor->shift_label }}</td>
                                        <td class="text-end py-2"><span class="badge bg-success-subtle text-success small">Open</span></td>
                                    @else
                                        <td class="text-muted small py-2">Closed</td>
                                        <td class="text-end py-2"><span class="badge bg-light text-muted border small">Off-Duty</span></td>
                                    @endif
>>>>>>> origin/staging
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-grid mt-4">
<<<<<<< HEAD
                    <a href="{{ route('patient.appointments.create') }}?doctor_id={{ $doctor['id'] }}" class="btn btn-hms btn-lg">
=======
                    <a href="{{ $bookUrl }}" class="btn btn-hms btn-lg">
>>>>>>> origin/staging
                        <i class="bi bi-calendar-check me-1"></i> Select Time Slot & Book
                    </a>
                </div>
            </div>

<<<<<<< HEAD
            <!-- Clinic Contact & Inquiries Card -->
            <div class="card border-0 shadow-sm p-4 bg-light">
                <h6 class="fw-bold text-dark mb-2">Hospital Assistance</h6>
                <p class="text-muted small mb-3">For urgent questions regarding prescriptions or test preparation, contact the cardiology department desk:</p>
                <div class="d-flex align-items-center gap-2 mb-2 text-dark small fw-medium">
                    <i class="bi bi-telephone-inbound text-hms"></i> {{ $doctor['phone'] }}
                </div>
                <div class="d-flex align-items-center gap-2 text-dark small fw-medium">
                    <i class="bi bi-envelope text-hms"></i> {{ $doctor['email'] }}
=======
            <div class="card border-0 shadow-sm p-4 bg-light">
                <h6 class="fw-bold text-dark mb-2">Hospital Assistance</h6>
                <p class="text-muted small mb-3">For questions about appointments or test preparation, contact the {{ $doctor->specialty }} department desk:</p>
                <div class="d-flex align-items-center gap-2 mb-2 text-dark small fw-medium">
                    <i class="bi bi-telephone-inbound text-hms"></i> {{ $doctor->phone }}
                </div>
                <div class="d-flex align-items-center gap-2 text-dark small fw-medium">
                    <i class="bi bi-envelope text-hms"></i> {{ $doctor->user->email }}
>>>>>>> origin/staging
                </div>
            </div>
        </div>
    </div>
</div>
<<<<<<< HEAD
@endsection
=======
@endsection
>>>>>>> origin/staging
