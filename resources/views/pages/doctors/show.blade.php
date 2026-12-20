@extends('layouts.public')

@section('title', $doctor->user->name . ' - ' . $doctor->specialty . ' - MediCare Hospital')

@section('content')
@php
    $allDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $availableDays = $doctor->available_days ?? [];
    $bookUrl = route('patient.appointments.create') . '?doctor_id=' . $doctor->id;
@endphp

<!-- Doctor Profile Hero Banner -->
<section class="bg-hms-dark text-white py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-3 text-center text-md-start">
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
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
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
            <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
                <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">
                    <i class="bi bi-clock-history text-hms me-2"></i>Clinic Consultation Schedule
                </h5>

                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <tbody>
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
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-grid mt-4">
                    <a href="{{ $bookUrl }}" class="btn btn-hms btn-lg">
                        <i class="bi bi-calendar-check me-1"></i> Select Time Slot & Book
                    </a>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4 bg-light">
                <h6 class="fw-bold text-dark mb-2">Hospital Assistance</h6>
                <p class="text-muted small mb-3">For questions about appointments or test preparation, contact the {{ $doctor->specialty }} department desk:</p>
                <div class="d-flex align-items-center gap-2 mb-2 text-dark small fw-medium">
                    <i class="bi bi-telephone-inbound text-hms"></i> {{ $doctor->phone }}
                </div>
                <div class="d-flex align-items-center gap-2 text-dark small fw-medium">
                    <i class="bi bi-envelope text-hms"></i> {{ $doctor->user->email }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection