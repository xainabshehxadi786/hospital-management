<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Patient Portal') - MediCare Hospital</title>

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
<body>

    <div class="panel-wrapper">
        <!-- Mobile Sidebar Backdrop -->
        <div class="sidebar-backdrop" id="patientSidebarBackdrop" onclick="togglePatientSidebar()"></div>

        <!-- Patient Sidebar -->
        <aside class="sidebar" id="patientSidebar">
            <div class="sidebar-header">
                <a href="{{ route('patient.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <span class="d-inline-flex align-items-center justify-content-center bg-hms text-white rounded-3 p-2" style="width: 36px; height: 36px;">
                        <i class="bi bi-hospital"></i>
                    </span>
                    <div>
                        <span class="fw-bold text-dark fs-5 tracking-tight d-block leading-none">MediCare</span>
                        <small class="text-hms fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.08em;">Patient Portal</small>
                    </div>
                </a>
            </div>

            <ul class="sidebar-menu">
                <li class="nav-item mb-1">
                    <span class="px-3 text-uppercase text-muted fw-bold" style="font-size: 0.68rem; letter-spacing: 0.08em;">Patient Services</span>
                </li>

                <!-- My Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('patient.dashboard') }}" class="sidebar-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2"></i>
                        <span>My Dashboard</span>
                    </a>
                </li>

                <!-- Book Appointment -->
                <li class="nav-item">
                    <a href="{{ route('patient.appointments.create') }}" class="sidebar-link {{ request()->routeIs('patient.appointments.create') ? 'active' : '' }}">
                        <i class="bi bi-calendar-plus"></i>
                        <span>Book Appointment</span>
                    </a>
                </li>

                <!-- My Appointments -->
                <li class="nav-item">
                    <a href="{{ route('patient.appointments.index') }}" class="sidebar-link {{ request()->routeIs('patient.appointments.index') || request()->routeIs('patient.appointments.show') ? 'active' : '' }}">
                        <i class="bi bi-calendar2-range"></i>
                        <span>My Appointments</span>
                    </a>
                </li>

                <!-- My Profile -->
                <li class="nav-item">
                    <a href="{{ route('patient.profile') }}" class="sidebar-link {{ request()->routeIs('patient.profile') ? 'active' : '' }}">
                        <i class="bi bi-person-badge"></i>
                        <span>My Profile & Records</span>
                    </a>
                </li>

                <li class="nav-item mt-4 mb-1">
                    <span class="px-3 text-uppercase text-muted fw-bold" style="font-size: 0.68rem; letter-spacing: 0.08em;">Navigation & Portals</span>
                </li>

                <!-- View Website -->
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="sidebar-link text-hms fw-medium" target="_blank">
                        <i class="bi bi-globe2 text-hms"></i>
                        <span>View Website</span>
                    </a>
                </li>

                <!-- Demo Switchers -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                        <i class="bi bi-shield-lock"></i>
                        <span>Admin Portal</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('doctor.dashboard') }}" class="sidebar-link">
                        <i class="bi bi-heart-pulse"></i>
                        <span>Doctor Portal</span>
                    </a>
                </li>
            </ul>

            <!-- Sidebar Patient Mini Card -->
            <div class="p-3 border-top bg-light">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=80&q=80" alt="Patient" class="rounded-circle" style="width: 38px; height: 38px; object-fit: cover;">
                        <div class="lh-1">
                          <span class="d-block fw-bold text-dark small">{{ auth()->user()->name }}</span>
                            <span class="d-block fw-bold text-dark small">{{ auth()->user()->name }}</span>
<small class="text-muted" style="font-size: 0.72rem;">
    Blood: {{ auth()->user()->patient?->blood_group ?? 'N/A' }} | Age: {{ auth()->user()->patient?->age ?? 'N/A' }}
</small>
                        </div>
                    </div>
                    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary" title="Exit">
                        <i class="bi bi-box-arrow-right"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="panel-main">
            <!-- Topbar -->
            <header class="topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-light d-lg-none p-1 px-2 border" type="button" onclick="togglePatientSidebar()">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                    <div>
                        <h1 class="h6 mb-0 fw-bold text-dark">@yield('page-title', 'Patient Portal')</h1>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('patient.appointments.create') }}" class="btn btn-sm btn-hms d-none d-sm-inline-flex align-items-center gap-1">
                        <i class="bi bi-plus-circle"></i>
                        <span>Book Appointment</span>
                    </a>

                    <!-- Patient Profile Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-light d-flex align-items-center gap-2 border px-2 py-1 rounded-pill" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=80&q=80" alt="Patient" class="rounded-circle" style="width: 28px; height: 28px; object-fit: cover;">
                         <span class="fw-semibold small d-none d-md-inline text-dark">{{ auth()->user()->name }}</span>
                            <i class="bi bi-chevron-down small text-muted"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="{{ route('patient.dashboard') }}"><i class="bi bi-grid me-2"></i>My Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('patient.profile') }}"><i class="bi bi-person-badge me-2"></i>My Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('patient.appointments.index') }}"><i class="bi bi-calendar-event me-2"></i>Appointments</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="{{ route('login') }}">
                                    <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Panel Content -->
            <main class="panel-content">
                @include('partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap 5.3 JS Bundle via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Sidebar Mobile Toggle Script -->
    <script>
        function togglePatientSidebar() {
            const sidebar = document.getElementById('patientSidebar');
            const backdrop = document.getElementById('patientSidebarBackdrop');
            if (sidebar && backdrop) {
                sidebar.classList.toggle('show');
                backdrop.classList.toggle('show');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
