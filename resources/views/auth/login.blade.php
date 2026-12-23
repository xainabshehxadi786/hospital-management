@extends('layouts.public')

@section('title', 'Sign In - MediCare Hospital')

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

                    <h3 class="fw-bold text-white mb-3">Your Health, Digitally Connected.</h3>
                    <p class="text-white-50 small mb-4" style="line-height: 1.6;">
                        Sign in to consult with your doctors, view upcoming appointments, and access certified lab reports.
                    </p>

                    <ul class="list-unstyled d-flex flex-column gap-3 text-white-50 small mb-0">
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-hms-accent"></i>
                            <span class="text-white">24/7 Access to Diagnostic Results</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-hms-accent"></i>
                            <span class="text-white">Seamless Appointment Management</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-hms-accent"></i>
                            <span class="text-white">Private & HIPAA-Compliant Security</span>
                        </li>
                    </ul>
                </div>

                <div class="pt-4 border-top border-white border-opacity-10 text-white-50 small">
                    Need emergency care? Call <strong class="text-white">+1 (800) 555-0199</strong>
                </div>
            </div>

            <!-- Right Login Form -->
            <div class="col-lg-7 p-4 p-md-5">
                <div class="mb-4">
                    <span class="badge bg-hms-light text-hms fw-bold px-3 py-1 rounded-pill mb-2">Member Access</span>
                    <h2 class="fw-bold text-dark mb-1">Sign in to MediCare</h2>
                    <p class="text-muted small">Please enter your credentials to access your dashboard</p>
                </div>

                <!-- Session Status Flash Alert -->
                @if (session('status'))
                    <div class="alert alert-info alert-dismissible fade show small mb-4" role="alert">
                        <i class="bi bi-info-circle-fill me-1"></i> {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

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
                                   placeholder="name@example.com" 
                                   required 
                                   autofocus 
                                   autocomplete="username">
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="password" class="form-label fw-semibold small mb-0">Password <span class="text-danger">*</span></label>
                            @if (Route::has('password.request'))
                                <a class="small text-hms text-decoration-none" href="{{ route('password.request') }}">
                                    Forgot password?
                                </a>
                            @endif
                        </div>
                        <div class="input-group mt-1">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                            <input type="password" 
                                   class="form-control border-start-0 @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="••••••••" 
                                   required 
                                   autocomplete="current-password">
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                        <label class="form-check-label small text-secondary" for="remember_me">Remember this device</label>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-hms btn-lg py-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Log in
                        </button>
                    </div>

                    <!-- Register Link -->
                    <div class="text-center small text-secondary">
                        Don't have a patient account yet? 
                        <a href="{{ route('register') }}" class="text-hms fw-bold text-decoration-none">Register here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
