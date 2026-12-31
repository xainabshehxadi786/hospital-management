<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Portal') - MediCare Hospital</title>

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
        <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

        <!-- Admin Sidebar -->
        <aside class="sidebar" id="adminSidebar">
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <span class="d-inline-flex align-items-center justify-content-center bg-hms text-white rounded-3 p-2" style="width: 36px; height: 36px;">
                        <i class="bi bi-shield-lock-fill"></i>
                    </span>
                    <div>
                        <span class="fw-bold text-dark fs-5 tracking-tight d-block leading-none">MediCare</span>
                        <small class="text-hms fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.08em;">{{ auth()->user()->name }}</small>
                    </div>
                </a>
            </div>

            <ul class="sidebar-menu">
                <li class="nav-item mb-1">
                    <span class="px-3 text-uppercase text-muted fw-bold" style="font-size: 0.68rem; letter-spacing: 0.08em;">Core Management</span>
                </li>

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <!-- Doctors -->
                <li class="nav-item">
                    <a href="{{ route('admin.doctors.index') }}" class="sidebar-link {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge"></i>
                        <span>Doctors</span>
                    </a>
                </li>

                <!-- Patients -->
                <li class="nav-item">
                    <a href="{{ route('admin.patients.index') }}" class="sidebar-link {{ request()->routeIs('admin.patients.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i>
                        <span>Patients</span>
                    </a>
                </li>

                <!-- Appointments -->
                <li class="nav-item">
                    <a href="{{ route('admin.appointments.index') }}" class="sidebar-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-event"></i>
                        <span>Appointments</span>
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

               
            </ul>

            <!-- Sidebar Footer / Logout -->
            <div class="p-3 border-top bg-light">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <img src="https://ui-avatars.com/api/?background=0b6fa4&color=fff&name={{ urlencode(auth()->user()->name) }}"
                            alt="{{ auth()->user()->name }}"
                            class="rounded-circle"
                            style="width: 38px; height: 38px; object-fit: cover;">
                        <div class="lh-1">
                            <span class="d-block fw-bold text-dark small">{{ auth()->user()->name }}</span>
                            <small class="text-muted" style="font-size: 0.72rem;">{{ auth()->user()->email }}</small>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Sign Out">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="panel-main">
            <!-- Topbar -->
            <header class="topbar">
                <div class="d-flex align-items-center gap-3">
                    <!-- Mobile Hamburger Button -->
                    <button class="btn btn-light d-lg-none p-1 px-2 border" type="button" onclick="toggleSidebar()">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                    <!-- Page Title / Breadcrumb context -->
                    <div class="d-none d-sm-block">
                        <h1 class="h6 mb-0 fw-bold text-dark">@yield('page-title', 'Hospital Administration')</h1>
                    </div>
                </div>

                <!-- Topbar Actions -->
                <div class="d-flex align-items-center gap-3">
                    <!-- Notifications Dropdown -->
                    <!-- Notifications Dropdown (pending appointments) -->
                    <div class="dropdown">
                        <button class="btn btn-light rounded-circle position-relative p-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell text-secondary"></i>
                            @if ($pendingCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">{{ $pendingCount }}</span>
                            @endif
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="width: 300px;">
                            <li><h6 class="dropdown-header fw-bold">Pending Appointment Requests</h6></li>
                            @forelse ($latestPending as $p)
                                <li>
                                    <a class="dropdown-item d-flex align-items-start gap-2 py-2" href="{{ route('admin.appointments.show', $p) }}">
                                        <i class="bi bi-calendar-plus text-primary mt-1"></i>
                                        <div class="lh-sm">
                                            <div class="small fw-semibold">{{ $p->patient->user->name }}</div>
                                            <small class="text-muted">with {{ $p->doctor->user->name }} • {{ $p->appointment_date->format('M d') }}</small>
                                        </div>
                                    </a>
                                </li>
                            @empty
                                <li><span class="dropdown-item-text small text-muted">No pending requests.</span></li>
                            @endforelse
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-center small text-hms fw-medium" href="{{ route('admin.appointments.index') }}?status=pending">View All Requests</a></li>
                        </ul>
                    </div>
                    <!-- Admin Profile Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-light d-flex align-items-center gap-2 border px-2 py-1 rounded-pill" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://ui-avatars.com/api/?background=0b6fa4&color=fff&name={{ urlencode(auth()->user()->name) }}"
                                alt="{{ auth()->user()->name }}"
                                class="rounded-circle"
                                style="width: 28px; height: 28px; object-fit: cover;">
                            <span class="fw-semibold small d-none d-md-inline text-dark">Admin</span>
                            <i class="bi bi-chevron-down small text-muted"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-globe me-2"></i>Visit Website</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                                    </button>
                                </form>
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
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (sidebar && backdrop) {
                sidebar.classList.toggle('show');
                backdrop.classList.toggle('show');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
