@extends('layouts.public')

@section('title', 'Reset Password - MediCare Hospital')

@section('content')
<div class="auth-split-wrapper">
    <div class="auth-split-card" style="max-width: 580px;">
        <div class="p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="d-inline-flex align-items-center justify-content-center bg-hms text-white rounded-3 p-3 mb-3 shadow-sm" style="width: 50px; height: 50px;">
                    <i class="bi bi-key-fill fs-4"></i>
                </span>
                <h3 class="fw-bold text-dark mb-1">Forgot Your Password?</h3>
                <p class="text-muted small">
                    No problem. Enter your registered email address below and our hospital system will send you a password reset link.
                </p>
            </div>

            <!-- Session Status Alert -->
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show small mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-4">
                    <label for="email" class="form-label fw-semibold small">Registered Email Address <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                        <input type="email" 
                               class="form-control border-start-0 @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               placeholder="your-email@example.com" 
                               required 
                               autofocus>
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-hms btn-lg py-2">
                        <i class="bi bi-envelope-paper me-1"></i> Email Password Reset Link
                    </button>
                </div>

                <!-- Back to Login -->
                <div class="text-center small">
                    <a href="{{ route('login') }}" class="text-decoration-none text-muted">
                        <i class="bi bi-arrow-left me-1"></i> Back to Login
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
