@extends('layouts.public')

@section('title', 'Patient Registration - MediCare Hospital')

@section('content')
<div class="auth-split-wrapper">
    <div class="auth-split-card">
        <div class="row g-0">
            <!-- Left Branding Banner -->
            <div class="col-lg-5 auth-sidebar-banner d-none d-lg-flex">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <span class="d-inline-flex align-items-center justify-content-center bg-white text-hms rounded-3 p-2" style="width: 42px; height: 42px;">
                            <i class="bi bi-hospital fs-4"></i>
                        </span>
                        <div>
                            <span class="fw-bold text-white fs-4 d-block lh-1">MediCare</span>
                            <small class="text-white-50 text-uppercase fw-semibold" style="font-size:0.65rem; letter-spacing:0.1em;">Health System</small>
                        </div>
                    </div>

                    <h3 class="fw-bold text-white mb-3">Join MediCare Hospital</h3>
                    <p class="text-white-50 small mb-4" style="line-height: 1.6;">
                        Create your patient portal account in seconds to manage clinical bookings, health documents, and prescriptions effortlessly.
                    </p>

                    <ul class="list-unstyled d-flex flex-column gap-3 text-white-50 small mb-0">
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-hms-accent"></i>
                            <span class="text-white">Instant Doctor Appointment Scheduling</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-hms-accent"></i>
                            <span class="text-white">Direct Access to Lab & Diagnostic Scans</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-hms-accent"></i>
                            <span class="text-white">Personalized Medical History Charts</span>
                        </li>
                    </ul>
                </div>

                <div class="pt-4 border-top border-white border-opacity-10 text-white-50 small">
                    Already a registered patient? Sign in to your dashboard.
                </div>
            </div>

            <!-- Right Registration Form -->
            <div class="col-lg-7 p-4 p-md-5">
                <div class="mb-4">
                    <span class="badge bg-hms-light text-hms fw-bold px-3 py-1 rounded-pill mb-2">New Patient</span>
                    <h2 class="fw-bold text-dark mb-1">Create Account</h2>
                    <p class="text-muted small">Please complete the form below to register with MediCare</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Full Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" 
                                   class="form-control border-start-0 @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   placeholder="Your full name"
                                   required 
                                   autofocus 
                                   autocomplete="name">
                        </div>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small">Email Address <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email" 
                                   class="form-control border-start-0 @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   placeholder="sarah@example.com" 
                                   required 
                                   autocomplete="username">
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                            <input type="password" 
                                   class="form-control border-start-0 @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="••••••••" 
                                   required 
                                   autocomplete="new-password">
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold small">Confirm Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-shield-lock"></i></span>
                            <input type="password" 
                                   class="form-control border-start-0 @error('password_confirmation') is-invalid @enderror" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   placeholder="••••••••" 
                                   required 
                                   autocomplete="new-password">
                        </div>
                        @error('password_confirmation')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-hms btn-lg py-2">
                            <i class="bi bi-person-check me-1"></i> Complete Registration
                        </button>
                    </div>

                    <!-- Already Registered Link -->
                    <div class="text-center small text-secondary">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="text-hms fw-bold text-decoration-none">Log in here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
