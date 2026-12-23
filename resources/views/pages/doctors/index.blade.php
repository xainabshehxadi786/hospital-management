@extends('layouts.public')

@section('title', 'Find Doctors & Specialists - MediCare Hospital')

@section('content')
<!-- Header Banner -->
<div class="bg-hms py-5 text-white">
    <div class="container text-center">
        <h1 class="fw-bold mb-2">Find a Medical Specialist</h1>
        <p class="lead text-white-50 mx-auto mb-0" style="max-width: 600px;">
            Browse our directory of board-certified physicians, view consultation schedules, and book your visit online.
        </p>
    </div>
</div>

<div class="container py-5">
    <!-- Search & Filter Bar -->
    <div class="card border-0 shadow-sm p-3 mb-5">
        <form method="GET" action="{{ route('public.doctors.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by doctor name or qualification..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="specialty" class="form-select">
                    <option value="">All Specialties</option>
                    @foreach ($specialtiesList as $spec)
                        <option value="{{ $spec }}" {{ request('specialty') == $spec ? 'selected' : '' }}>{{ $spec }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-hms flex-grow-1">
                    <i class="bi bi-funnel me-1"></i> Apply Filter
                </button>
                <a href="{{ route('public.doctors.index') }}" class="btn btn-outline-secondary" title="Reset Filters"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>

    <!-- Doctor Cards Grid -->
    <div class="row g-4 mb-4">
        @forelse ($doctors as $doc)
            <div class="col-md-6 col-lg-4">
                <div class="card card-hover border-0 shadow-sm h-100 bg-white overflow-hidden">
                    <div class="position-relative">
                        <img src="{{ $doc['photo'] }}" alt="{{ $doc['name'] }}" class="card-img-top" style="height: 250px; object-fit: cover;">
                        <span class="position-absolute bottom-0 start-0 m-3 badge bg-hms text-white shadow-sm">
                            {{ $doc['specialty'] }}
                        </span>
                    </div>

                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="fw-bold text-dark mb-1">{{ $doc['name'] }}</h5>
                        <p class="text-muted small mb-3">{{ $doc['qualification'] }}</p>

                        <div class="p-2 bg-light rounded-3 mb-3 small">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Experience:</span>
                                <strong class="text-dark">{{ $doc['experience'] }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Consultation Fee:</span>
                                <strong class="text-hms">{{ $doc['fee'] }}</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Shift Timings:</span>
                                <span class="text-secondary small fw-medium text-end">{{ $doc['timings'] }}</span>
                            </div>
                        </div>

                        <div class="mt-auto d-flex gap-2">
                            <a href="{{ route('public.doctors.show', $doc['id']) }}" class="btn btn-outline-secondary flex-grow-1 btn-sm">
                                View Profile
                            </a>
                            <a href="{{ route('patient.appointments.create') }}?doctor_id={{ $doc['id'] }}" class="btn btn-hms flex-grow-1 btn-sm">
                                <i class="bi bi-calendar-plus me-1"></i> Book Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                @include('partials.empty-state', [
                    'title' => 'No doctors match your criteria',
                    'message' => 'Please adjust your search terms or specialty filter.'
                ])
            </div>
        @endforelse
    </div>

    <!-- Asal pagination -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 pt-3 border-top">
        <small class="text-muted">
            Showing {{ $doctors->firstItem() ?? 0 }} to {{ $doctors->lastItem() ?? 0 }} of {{ $doctors->total() }} doctors
        </small>
        {{ $doctors->links() }}
    </div>
</div>
@endsection