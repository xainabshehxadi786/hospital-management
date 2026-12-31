@extends('layouts.public')

@section('title', 'About Us - MediCare Hospital')

@section('content')
<!-- About Hero -->
<div class="bg-hms py-5 text-white">
    <div class="container text-center">
        <span class="badge bg-hms-accent text-white px-3 py-1 rounded-pill mb-2">Our Legacy</span>
        <h1 class="fw-bold mb-2">About MediCare Hospital</h1>
        <p class="lead text-white-50 mx-auto mb-0" style="max-width: 650px;">
            Over two decades of compassionate medical service, pioneering clinical innovation, and unwavering patient dedication.
        </p>
    </div>
</div>

<div class="container py-5">
    <!-- Story & Mission -->
    <div class="row align-items-center g-5 mb-5">
        <div class="col-lg-6">
            <span class="badge bg-hms-light text-hms fw-bold px-3 py-2 rounded-pill mb-2">Our Story</span>
            <h2 class="fw-bold text-dark mb-3">Serving Our Community with Heart & Medical Precision</h2>
            <p class="text-secondary" style="line-height: 1.8;">
                Founded in 2001, MediCare Hospital has grown from a humble community health post into a regional tertiary healthcare facility spanning 500 beds, 12 specialized clinical departments, and advanced intensive care units.
            </p>
            <p class="text-secondary" style="line-height: 1.8;">
                Our mission is to deliver comprehensive, high-quality healthcare that is accessible, ethical, and patient-centered. We believe in treating not merely symptoms, but whole individuals and families with warmth, respect, and dignity.
            </p>

            <div class="row g-3 mt-2">
                <div class="col-sm-6">
                    <div class="p-3 border rounded-3 bg-light">
                        <div class="stat-card-icon primary mb-2" style="width: 40px; height: 40px; font-size: 1.1rem;">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Our Mission</h6>
                        <small class="text-muted">Deliver world-class medicine with transparent and patient-first values.</small>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 border rounded-3 bg-light">
                        <div class="stat-card-icon accent mb-2" style="width: 40px; height: 40px; font-size: 1.1rem;">
                            <i class="bi bi-eye"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Our Vision</h6>
                        <small class="text-muted">Be the premier clinical care and medical research hub in the region.</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="position-relative">
                <img src="https://images.unsplash.com/photo-1586773860418-d37222d8fce3?auto=format&fit=crop&w=700&q=80" alt="Hospital Building" class="rounded-4 shadow-lg img-fluid border border-4 border-white">
            </div>
        </div>
    </div>

    <!-- Core Values -->
    <div class="my-5 py-4 border-top border-bottom">
        <div class="text-center mb-5">
            <span class="badge bg-light text-dark border fw-bold px-3 py-2 rounded-pill mb-2">Hospital Pillars</span>
            <h2 class="fw-bold text-dark">Our Guiding Principles</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 h-100 text-center bg-white">
                    <div class="stat-card-icon primary mx-auto mb-3">
                        <i class="bi bi-heart-fill"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Compassion</h5>
                    <p class="text-muted small mb-0">Empathetic bedside care listening to patient needs with genuine humanity.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 h-100 text-center bg-white">
                    <div class="stat-card-icon accent mx-auto mb-3">
                        <i class="bi bi-award-fill"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Excellence</h5>
                    <p class="text-muted small mb-0">Commitment to the highest clinical benchmarks and continuous staff training.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 h-100 text-center bg-white">
                    <div class="stat-card-icon info mx-auto mb-3">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Integrity</h5>
                    <p class="text-muted small mb-0">Transparent billing, ethical consultations, and patient data confidentiality.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 h-100 text-center bg-white">
                    <div class="stat-card-icon warning mx-auto mb-3">
                        <i class="bi bi-cpu-fill"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Innovation</h5>
                    <p class="text-muted small mb-0">State-of-the-art robotic surgery, digital records, and telemedicine infrastructure.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Hospital Leadership Team -->
    <div class="my-5">
        <div class="text-center mb-5">
            <span class="badge bg-hms-light text-hms fw-bold px-3 py-2 rounded-pill mb-2">Administration</span>
            <h2 class="fw-bold text-dark">Hospital Leadership & Directors</h2>
            <p class="text-muted">Led by experienced healthcare executives and academic department heads.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center p-4 bg-white">
                    <img src="https://images.unsplash.com/photo-1537368910025-700350fe46c7?auto=format&fit=crop&w=300&q=80" alt="CEO" class="rounded-circle shadow mx-auto mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                    <h5 class="fw-bold text-dark mb-1">Dr. Hamza Raza</h5>
                    <small class="text-hms fw-bold text-uppercase d-block mb-2" style="font-size: 0.75rem;">Chief Executive Officer</small>
                    <p class="text-muted small mb-0">25+ years in hospital management and health systems leadership.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center p-4 bg-white">
                    <img src="https://images.unsplash.com/photo-1594824813627-24bf54c601f2?auto=format&fit=crop&w=300&q=80" alt="Chief Medical Officer" class="rounded-circle shadow mx-auto mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                    <h5 class="fw-bold text-dark mb-1">Dr. Ayesha Khan, MBBS, FCPS</h5>
                    <small class="text-hms-accent fw-bold text-uppercase d-block mb-2" style="font-size: 0.75rem;">Chief Medical Officer</small>
                    <p class="text-muted small mb-0">Leading clinical governance, patient safety protocols, and quality audits.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center p-4 bg-white">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80" alt="Superintendent" class="rounded-circle shadow mx-auto mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                    <h5 class="fw-bold text-dark mb-1">David Sterling, MHA</h5>
                    <small class="text-hms fw-bold text-uppercase d-block mb-2" style="font-size: 0.75rem;">Director of Operations</small>
                    <p class="text-muted small mb-0">Overseeing hospital facility logistics, emergency preparedness, and OPD.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
