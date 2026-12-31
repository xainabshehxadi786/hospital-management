@extends('layouts.public')

@section('title', 'Contact & Emergency - MediCare Hospital')

@section('content')
<!-- Contact Hero -->
<div class="bg-hms py-5 text-white">
    <div class="container text-center">
        <span class="badge bg-hms-accent text-white px-3 py-1 rounded-pill mb-2">Get in Touch</span>
        <h1 class="fw-bold mb-2">Contact MediCare Hospital</h1>
        <p class="lead text-white-50 mx-auto mb-0" style="max-width: 600px;">
            Have questions about outpatient appointments, medical billing, or emergency admissions? Our help desk is here 24/7.
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <!-- Left Column: Contact Form -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4 p-md-5 bg-white">
                <h3 class="fw-bold text-dark mb-2">Send Us an Inquiry</h3>
                <p class="text-muted small mb-4">Fill out the form below and our medical coordination team will respond within 24 hours.</p>
                
                 @include('partials.alerts')
                <form method="POST" action="{{ route('contact.send') }}">
                    @csrf

                    <div class="row g-3">
                        <!-- Full Name -->
                        <div class="col-md-6">
                            <label for="contact_name" class="form-label fw-semibold">Your Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="contact_name" name="name" value="{{ old('name') }}" placeholder="John Doe" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label for="contact_email" class="form-label fw-semibold">Your Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="contact_email" name="email" value="{{ old('email') }}" placeholder="john@example.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="col-md-6">
                            <label for="contact_phone" class="form-label fw-semibold">Phone Number</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="contact_phone" name="phone" value="{{ old('phone') }}" placeholder="+1 (555) 000-0000">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Department / Subject -->
                        <div class="col-md-6">
                            <label for="contact_subject" class="form-label fw-semibold">Subject / Department <span class="text-danger">*</span></label>
                            <select class="form-select @error('subject') is-invalid @enderror" id="contact_subject" name="subject" required>
                                <option value="">Choose inquiry type...</option>
                                <option value="General Outpatient Inquiry" {{ old('subject') == 'General Outpatient Inquiry' ? 'selected' : '' }}>General Outpatient Inquiry</option>
                                <option value="Appointment Rescheduling" {{ old('subject') == 'Appointment Rescheduling' ? 'selected' : '' }}>Appointment Rescheduling</option>
                                <option value="Diagnostic Lab Report" {{ old('subject') == 'Diagnostic Lab Report' ? 'selected' : '' }}>Diagnostic Lab Report</option>
                                <option value="Billing & Health Insurance" {{ old('subject') == 'Billing & Health Insurance' ? 'selected' : '' }}>Billing & Health Insurance</option>
                                <option value="Feedback / Complaint" {{ old('subject') == 'Feedback / Complaint' ? 'selected' : '' }}>Feedback / Complaint</option>
                            </select>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Message -->
                        <div class="col-12">
                            <label for="contact_message" class="form-label fw-semibold">Your Message <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('message') is-invalid @enderror" id="contact_message" name="message" rows="5" placeholder="Describe your question or requirement in detail..." required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-hms btn-lg px-5">
                                <i class="bi bi-send me-1"></i> Send Message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Column: Location & Emergency Info -->
        <div class="col-lg-5">
            <!-- Emergency Card -->
            <div class="card border-0 shadow-sm p-4 bg-danger text-white mb-4 rounded-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="bg-white text-danger rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="bi bi-telephone-inbound-fill fs-5"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">Emergency? Call Directly</h5>
                        <small class="text-white-50">Immediate ambulance & trauma triage</small>
                    </div>
                </div>
                <h3 class="fw-bold mb-0">+92 300 0000000</h3>
            </div>

            <!-- Hospital Contact Details -->
            <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
                <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">Hospital Contacts</h5>
                
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0 small">
                    <li class="d-flex align-items-start gap-3">
                        <i class="bi bi-geo-alt-fill text-hms fs-5 mt-n1"></i>
                        <div>
                            <strong class="d-block text-dark">Main Medical Campus</strong>
                            <span class="text-secondary">Skardu Gilgit Baltistan, Pakistan</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-3">
                        <i class="bi bi-envelope-fill text-hms fs-5 mt-n1"></i>
                        <div>
                            <strong class="d-block text-dark">General Inquiries</strong>
                            <span class="text-secondary">info@medicare-hospital.org</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-3">
                        <i class="bi bi-clock-fill text-hms fs-5 mt-n1"></i>
                        <div>
                            <strong class="d-block text-dark">Visiting & Reception Hours</strong>
                            <span class="text-secondary">OPD Clinics: Mon – Sat (08:00 AM – 08:00 PM)</span>
                            <span class="d-block text-success fw-semibold">Emergency & Inpatient: Open 24/7</span>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Interactive Map Placeholder -->
            <div class="card border-0 shadow-sm overflow-hidden bg-light">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-map text-hms me-2"></i>Campus Location Map</h6>
                </div>
                <div class="p-4 text-center d-flex flex-column align-items-center justify-content-center bg-light" style="min-height: 200px;">
                    <div class="stat-card-icon primary mb-2" style="width: 50px; height: 50px;">
                        <i class="bi bi-pin-map-fill fs-4"></i>
                    </div>
                    <strong class="text-dark">MediCare Hospital Main Tower</strong>
                    <span class="text-muted small">Near Main Bazaar, Skardu</span>
                    <a href="https://maps.google.com" target="_blank" class="btn btn-sm btn-outline-primary mt-3">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Open in Google Maps
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
