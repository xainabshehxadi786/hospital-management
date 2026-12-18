<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'MediCare Hospital - Compassionate & Quality Healthcare')</title>

    <!-- Bootstrap 5.3 CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons via CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- MediCare HMS Theme CSS -->
    <link rel="stylesheet" href="{{ asset('css/hms.css') }}">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Top Emergency Bar -->
    <div class="bg-hms-dark text-white py-1 small d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-telephone-fill text-hms-accent me-1"></i> 24/7 Emergency: <strong>+1 (800) 555-0199</strong></span>
                <span><i class="bi bi-geo-alt-fill text-hms-accent me-1"></i> 742 Evergreen Terrace, Medical District</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-clock-fill text-hms-accent me-1"></i> Mon - Sun: 24 Hours Open</span>
                <!-- Quick Demo Portal Switcher -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-light dropdown-toggle py-0 px-2 small" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-badge me-1"></i> Demo Portals
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm small">
                        <li><h6 class="dropdown-header">Switch Portal Preview</h6></li>
                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-shield-lock me-2 text-primary"></i>Admin Portal</a></li>
                        <li><a class="dropdown-item" href="{{ route('doctor.dashboard') }}"><i class="bi bi-heart-pulse me-2 text-success"></i>Doctor Portal</a></li>
                        <li><a class="dropdown-item" href="{{ route('patient.dashboard') }}"><i class="bi bi-person-circle me-2 text-info"></i>Patient Portal</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm py-3">
        <div class="container">
            <!-- Brand Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="d-inline-flex align-items-center justify-content-center bg-hms text-white rounded-3 p-2" style="width: 40px; height: 40px;">
                    <i class="bi bi-hospital fs-5"></i>
                </span>
                <div>
                    <span class="fw-bold text-hms fs-4 tracking-tight d-block leading-none">MediCare</span>
                    <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.1em;">Hospital & Medical Center</small>
                </div>
            </a>

            <!-- Mobile Navbar Toggle -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublicNav" aria-controls="navbarPublicNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Nav Links -->
            <div class="collapse navbar-collapse" id="navbarPublicNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-medium">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active text-hms fw-bold' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.doctors.*') ? 'active text-hms fw-bold' : '' }}" href="{{ route('public.doctors.index') }}">Find Doctors</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active text-hms fw-bold' : '' }}" href="{{ route('about') }}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active text-hms fw-bold' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>

                <!-- Action & Auth Buttons -->
                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    <a href="{{ route('patient.appointments.create') }}" class="btn btn-hms d-inline-flex align-items-center gap-2">
                        <i class="bi bi-calendar-check"></i>
                        <span>Book Appointment</span>
                    </a>

                    @auth
                        <!-- Authenticated User Dropdown -->
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle text-hms"></i>
                                <span>{{ Auth::user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li><a class="dropdown-item" href="{{ route('patient.dashboard') }}"><i class="bi bi-grid me-2"></i>My Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('patient.profile') }}"><i class="bi bi-person me-2"></i>My Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <!-- Guest Auth Links -->
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary">Log in</a>
                        <a href="{{ route('register') }}" class="btn btn-hms-accent">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="flex-grow-1">
        <div class="container mt-3">
            @include('partials.alerts')
        </div>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer mt-auto">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center bg-white text-hms rounded-3 p-2" style="width: 38px; height: 38px;">
                            <i class="bi bi-hospital fs-5"></i>
                        </span>
                        <span class="fw-bold text-white fs-4">MediCare</span>
                    </div>
                    <p class="text-light-50 small mb-3">
                        Providing premier healthcare services with state-of-the-art medical technology and internationally accredited medical specialists.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width:34px;height:34px;padding:4px;"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width:34px;height:34px;padding:4px;"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width:34px;height:34px;padding:4px;"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width:34px;height:34px;padding:4px;"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h6 class="text-white fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('public.doctors.index') }}">Find Doctors</a></li>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('contact') }}">Contact & Location</a></li>
                        <li><a href="{{ route('patient.appointments.create') }}">Book Appointment</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold mb-3">Medical Departments</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('public.doctors.index') }}?specialty=Cardiology">Cardiology & Heart Care</a></li>
                        <li><a href="{{ route('public.doctors.index') }}?specialty=Neurology">Neurology & Brain Sciences</a></li>
                        <li><a href="{{ route('public.doctors.index') }}?specialty=Pediatrics">Pediatrics & Child Health</a></li>
                        <li><a href="{{ route('public.doctors.index') }}?specialty=Orthopedics">Orthopedics & Joint Clinic</a></li>
                        <li><a href="{{ route('public.doctors.index') }}?specialty=Dermatology">Dermatology & Skin</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold mb-3">Emergency & Hours</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-telephone-inbound text-hms-accent mt-1"></i>
                            <div>
                                <span class="d-block text-white fw-medium">Emergency Hotline</span>
                                <span>+1 (800) 555-0199</span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-envelope text-hms-accent mt-1"></i>
                            <div>
                                <span class="d-block text-white fw-medium">Email Support</span>
                                <span>support@medicare-hospital.org</span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-geo-alt text-hms-accent mt-1"></i>
                            <div>
                                <span class="d-block text-white fw-medium">Main Campus</span>
                                <span>742 Evergreen Terrace, Medical District</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <p class="mb-0 text-white-50">© {{ date('Y') }} MediCare Hospital Management System. All rights reserved.</p>
                <div class="d-flex gap-3 text-white-50 small">
                    <a href="#">Privacy Policy</a>
                    <span>•</span>
                    <a href="#">Terms of Service</a>
                    <span>•</span>
                    <a href="#">Patient Rights</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 JS Bundle via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
