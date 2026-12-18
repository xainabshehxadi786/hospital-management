@extends('layouts.public')

@section('title', 'MediCare Hospital - Caring for Life, Leading in Healthcare')

@section('content')
{{-- DUMMY DATA: replace with controller data later --}}
@php
    $departments = [
        [
            'name' => 'Cardiology & Heart Care',
            'desc' => 'Comprehensive cardiac diagnostics, interventional catheterization, ECG and heart failure management.',
            'icon' => 'bi-heart-pulse-fill',
            'color' => '#0b6fa4'
        ],
        [
            'name' => 'Neurology & Brain Sciences',
            'desc' => 'Specialized care for neurological disorders, stroke rehabilitation, MRI imaging, and spine health.',
            'icon' => 'bi-activity',
            'color' => '#084c6e'
        ],
        [
            'name' => 'Pediatrics & Neonatal Care',
            'desc' => 'Compassionate care for infants, children, and adolescents with 24/7 dedicated neonatal ICU.',
            'icon' => 'bi-emoji-smile-fill',
            'color' => '#1fb59a'
        ],
        [
            'name' => 'Orthopedics & Sports Medicine',
            'desc' => 'Joint replacements, arthroscopic surgery, fracture recovery, and specialized physical therapy.',
            'icon' => 'bi-person-walking',
            'color' => '#0ea5e9'
        ],
        [
            'name' => 'Dermatology & Skin Clinic',
            'desc' => 'Clinical diagnosis of skin conditions, cosmetic dermatology, and dermatologic laser treatments.',
            'icon' => 'bi-shield-plus',
            'color' => '#f59e0b'
        ],
        [
            'name' => 'Diagnostic Laboratory',
            'desc' => 'Fully automated digital pathology, radiology, CT scans, ultrasound, and blood diagnostics.',
            'icon' => 'bi-virus',
            'color' => '#8b5cf6'
        ],
    ];

<<<<<<< HEAD
    $featuredDoctors = [
        [
            'id' => 1,
            'name' => 'Dr. Alexander Reed',
            'specialty' => 'Cardiology',
            'qualification' => 'MBBS, MD (Cardiology), FACC',
            'experience' => '12 Years',
            'fee' => '$150',
            'rating' => '4.9 (124 reviews)',
            'photo' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=400&q=80',
        ],
        [
            'id' => 2,
            'name' => 'Dr. Emily Watson',
            'specialty' => 'Pediatrics',
            'qualification' => 'MBBS, DCH, FAAP',
            'experience' => '9 Years',
            'fee' => '$120',
            'rating' => '5.0 (98 reviews)',
            'photo' => 'https://images.unsplash.com/photo-1594824813627-24bf54c601f2?auto=format&fit=crop&w=400&q=80',
        ],
        [
            'id' => 3,
            'name' => 'Dr. Marcus Vance',
            'specialty' => 'Orthopedics',
            'qualification' => 'MBBS, MS (Ortho), FRCS',
            'experience' => '15 Years',
            'fee' => '$180',
            'rating' => '4.8 (152 reviews)',
            'photo' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=400&q=80',
        ],
        [
            'id' => 4,
            'name' => 'Dr. Sophia Patel',
            'specialty' => 'Neurology',
            'qualification' => 'MD, DM (Neurology), PhD',
            'experience' => '11 Years',
            'fee' => '$200',
            'rating' => '4.9 (88 reviews)',
            'photo' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=400&q=80',
        ],
    ];

=======
    
>>>>>>> origin/staging
    $testimonials = [
        [
            'quote' => 'Dr. Reed and the cardiac team provided phenomenal care during my treatment. The hospital staff was attentive, and booking follow-ups online made recovery seamless.',
            'author' => 'Sarah Jenkins',
            'role' => 'Cardiology Patient',
            'rating' => 5,
        ],
        [
            'quote' => 'Bringing my twins to Dr. Watson in the pediatrics clinic was the best decision. Kind, thorough, and highly professional medical team!',
            'author' => 'Michael Chen',
            'role' => 'Pediatrics Clinic Parent',
            'rating' => 5,
        ],
        [
            'quote' => 'Modern facilities, zero waiting time, and doctors who truly listen. The digital portal with test reports saved us multiple trips.',
            'author' => 'Robert Wilson',
            'role' => 'Orthopedics Patient',
            'rating' => 5,
        ],
    ];
@endphp

<!-- Section 1: Hero Banner -->
<section class="hero position-relative">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-hms-accent text-white px-3 py-2 rounded-pill fw-semibold mb-3">
                    <i class="bi bi-award-fill me-1"></i> Internationally Accredited Medical Center
                </span>
                <h1 class="display-4 fw-bold text-white mb-3 tracking-tight">
                    Compassionate Care, <br>
                    <span class="text-hms-light">Advanced Medicine.</span>
                </h1>
                <p class="lead text-white-50 mb-4" style="max-width: 580px;">
                    MediCare Hospital brings world-class medical specialists, state-of-the-art diagnostic labs, and 24/7 emergency response under one roof. Your wellness is our highest commitment.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('patient.appointments.create') }}" class="btn btn-hms-accent btn-lg px-4 d-inline-flex align-items-center gap-2 shadow">
                        <i class="bi bi-calendar-check-fill"></i>
                        <span>Book an Appointment</span>
                    </a>
                    <a href="{{ route('public.doctors.index') }}" class="btn btn-outline-light btn-lg px-4 d-inline-flex align-items-center gap-2">
                        <i class="bi bi-person-badge"></i>
                        <span>Find a Doctor</span>
                    </a>
                </div>

                <!-- Trust Metrics -->
                <div class="row g-4 mt-4 pt-3 border-top border-white border-opacity-10 text-white">
                    <div class="col-4">
                        <div class="h3 fw-bold text-white mb-0">150+</div>
                        <small class="text-white-50">Specialist Doctors</small>
                    </div>
                    <div class="col-4">
                        <div class="h3 fw-bold text-white mb-0">50K+</div>
                        <small class="text-white-50">Happy Patients</small>
                    </div>
                    <div class="col-4">
                        <div class="h3 fw-bold text-white mb-0">24/7</div>
                        <small class="text-white-50">Emergency Care</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 d-none d-lg-block">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=700&q=80" alt="Hospital Doctors" class="rounded-4 shadow-lg img-fluid border border-4 border-white">
                    <!-- Floating Quick Stats Badge -->
                    <div class="position-absolute bottom-0 start-0 translate-middle-y bg-white text-dark p-3 rounded-3 shadow-lg border d-flex align-items-center gap-3 ms-n3" style="margin-left: -20px;">
                        <div class="stat-card-icon accent" style="width: 44px; height: 44px;">
                            <i class="bi bi-shield-fill-check fs-4"></i>
                        </div>
                        <div>
                            <span class="d-block fw-bold fs-6">99.4% Success</span>
                            <small class="text-muted">Clinical Recovery Index</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 2: Quick Appointment Search Bar -->
<section class="container position-relative" style="margin-top: -35px; z-index: 10;">
    <div class="card border-0 shadow-lg p-3 p-md-4 rounded-4 bg-white">
        <form method="GET" action="{{ route('public.doctors.index') }}" class="row g-3 align-items-center">
            <div class="col-lg-4 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1"><i class="bi bi-heart-pulse text-hms me-1"></i>Select Department</label>
                <select name="specialty" class="form-select border-0 bg-light py-2">
                    <option value="">All Specialties</option>
                    <option value="Cardiology">Cardiology & Heart Care</option>
                    <option value="Neurology">Neurology & Brain Sciences</option>
                    <option value="Pediatrics">Pediatrics & Neonatal Care</option>
                    <option value="Orthopedics">Orthopedics & Joint Clinic</option>
                    <option value="Dermatology">Dermatology & Skin</option>
                </select>
            </div>
            <div class="col-lg-4 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1"><i class="bi bi-person text-hms me-1"></i>Doctor Name</label>
                <input type="text" name="search" class="form-control border-0 bg-light py-2" placeholder="Search doctor by name...">
            </div>
            <div class="col-lg-4 col-md-12 d-flex align-items-end">
                <button type="submit" class="btn btn-hms btn-lg w-100 py-2">
                    <i class="bi bi-search me-1"></i> Search Specialists
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Section 3: Services & Departments -->
<section class="py-5 mt-4">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-hms-light text-hms fw-bold px-3 py-2 rounded-pill mb-2">Clinical Excellence</span>
            <h2 class="fw-bold text-dark tracking-tight">Our Medical Specialties & Centers</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Equipped with cutting-edge medical equipment and world-renowned doctors dedicated to precision diagnoses and treatments.
            </p>
        </div>

        <div class="row g-4">
            @foreach ($departments as $dept)
                <div class="col-md-6 col-lg-4">
                    <div class="card card-hover h-100 p-4 border-0 shadow-sm bg-white">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3" style="width: 54px; height: 54px; background-color: {{ $dept['color'] }}15; color: {{ $dept['color'] }};">
                            <i class="bi {{ $dept['icon'] }} fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">{{ $dept['name'] }}</h5>
                        <p class="text-muted small mb-3 flex-grow-1" style="line-height: 1.6;">
                            {{ $dept['desc'] }}
                        </p>
                        <a href="{{ route('public.doctors.index') }}?specialty={{ urlencode(explode(' ', $dept['name'])[0]) }}" class="text-hms text-decoration-none fw-semibold small d-inline-flex align-items-center gap-1">
                            <span>Explore Department</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Section 4: Featured Doctors -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-3">
            <div>
                <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill mb-2">Expert Faculty</span>
                <h2 class="fw-bold text-dark mb-1">Meet Our Leading Doctors</h2>
                <p class="text-muted mb-0">Certified clinicians with extensive international credentials.</p>
            </div>
            <a href="{{ route('public.doctors.index') }}" class="btn btn-outline-primary d-inline-flex align-items-center gap-2">
                <span>View All Doctors</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach ($featuredDoctors as $doc)
                <div class="col-md-6 col-lg-3">
                    <div class="card card-hover border-0 shadow-sm h-100 overflow-hidden bg-white">
                        <img src="{{ $doc['photo'] }}" alt="{{ $doc['name'] }}" class="card-img-top" style="height: 240px; object-fit: cover;">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-light text-primary border small fw-semibold">{{ $doc['specialty'] }}</span>
<<<<<<< HEAD
                                <small class="text-warning fw-bold"><i class="bi bi-star-fill text-warning me-1"></i>{{ explode(' ', $doc['rating'])[0] }}</small>
=======
                                
>>>>>>> origin/staging
                            </div>
                            <h5 class="fw-bold text-dark mb-1">{{ $doc['name'] }}</h5>
                            <small class="text-muted mb-3 d-block">{{ $doc['qualification'] }}</small>

                            <div class="d-flex justify-content-between align-items-center py-2 border-top border-bottom small mb-3 text-secondary">
                                <span>Experience: <strong>{{ $doc['experience'] }}</strong></span>
                                <span>Fee: <strong class="text-hms">{{ $doc['fee'] }}</strong></span>
                            </div>

                            <div class="mt-auto d-grid gap-2">
                                <a href="{{ route('patient.appointments.create') }}?doctor_id={{ $doc['id'] }}" class="btn btn-hms btn-sm">
                                    <i class="bi bi-calendar2-check me-1"></i> Book Appointment
                                </a>
                                <a href="{{ route('public.doctors.show', $doc['id']) }}" class="btn btn-outline-secondary btn-sm">
                                    View Full Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Section 5: Why Choose MediCare Hospital -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge bg-hms-light text-hms fw-bold px-3 py-2 rounded-pill mb-2">Why Choose Us</span>
                <h2 class="fw-bold text-dark mb-3">Healthcare Designed Around You & Your Loved Ones</h2>
                <p class="text-muted mb-4" style="line-height: 1.7;">
                    At MediCare, we combine medical expertise with genuine empathy. From preventative screenings to complicated surgeries, our integrated medical records system ensures seamless continuity of care.
                </p>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="stat-card-icon primary" style="width: 44px; height: 44px; font-size: 1.25rem;">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Board-Certified</h6>
                                <small class="text-muted">Top-ranked doctors across all clinical disciplines.</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="stat-card-icon accent" style="width: 44px; height: 44px; font-size: 1.25rem;">
                                <i class="bi bi-lightning-charge"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">24/7 Rapid Response</h6>
                                <small class="text-muted">Fully staffed emergency & trauma care center.</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="stat-card-icon info" style="width: 44px; height: 44px; font-size: 1.25rem;">
                                <i class="bi bi-laptop"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Digital Patient Portal</h6>
                                <small class="text-muted">Book visits, review prescriptions & diagnostic files anytime.</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="stat-card-icon warning" style="width: 44px; height: 44px; font-size: 1.25rem;">
                                <i class="bi bi-heart"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Transparent Pricing</h6>
                                <small class="text-muted">Clear consultation rates with no hidden hospital charges.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=500&q=80" alt="Hospital Room" class="img-fluid rounded-4 shadow-sm mb-3">
                        <img src="https://images.unsplash.com/photo-1586773860418-d37222d8fce3?auto=format&fit=crop&w=500&q=80" alt="Laboratory" class="img-fluid rounded-4 shadow-sm">
                    </div>
                    <div class="col-6 pt-4">
                        <img src="https://images.unsplash.com/photo-1538108149393-fbbd81895907?auto=format&fit=crop&w=500&q=80" alt="Hospital Entrance" class="img-fluid rounded-4 shadow-sm mb-3">
                        <div class="card bg-hms text-white p-4 rounded-4 shadow-sm text-center">
                            <h3 class="fw-bold mb-1">25+</h3>
                            <p class="small text-white-50 mb-0">Years of Trusted Medical Service in Illinois</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 6: Testimonials -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-success-subtle text-success fw-bold px-3 py-2 rounded-pill mb-2">Patient Voices</span>
            <h2 class="fw-bold text-dark">What Our Patients Say</h2>
            <p class="text-muted">Real experiences from patients treated at MediCare Hospital.</p>
        </div>

        <div class="row g-4">
            @foreach ($testimonials as $t)
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm p-4 h-100 bg-white">
                        <div class="text-warning mb-3">
                            @for ($i = 0; $i < $t['rating']; $i++)
                                <i class="bi bi-star-fill"></i>
                            @endfor
                        </div>
                        <p class="text-secondary small mb-4 flex-grow-1" style="line-height: 1.7; font-style: italic;">
                            "{{ $t['quote'] }}"
                        </p>
                        <div class="d-flex align-items-center gap-3 border-top pt-3">
                            <div class="stat-card-icon primary" style="width: 40px; height: 40px; font-size: 1rem;">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0">{{ $t['author'] }}</h6>
                                <small class="text-muted">{{ $t['role'] }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Section 7: Footer CTA Banner -->
<section class="py-5 bg-hms text-white text-center position-relative">
    <div class="container position-relative" style="z-index: 2;">
        <h2 class="fw-bold display-6 mb-3">Need Immediate Medical Consultation?</h2>
        <p class="lead text-white-50 mb-4 mx-auto" style="max-width: 600px;">
            Book an appointment online in under 2 minutes, or call our 24/7 emergency dispatch hotline.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="{{ route('patient.appointments.create') }}" class="btn btn-hms-accent btn-lg px-4 shadow">
                <i class="bi bi-calendar-plus me-1"></i> Book Online Now
            </a>
            <a href="tel:18005550199" class="btn btn-outline-light btn-lg px-4">
                <i class="bi bi-telephone-fill me-1"></i> Call +1 (800) 555-0199
            </a>
        </div>
    </div>
</section>
@endsection
