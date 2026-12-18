

@extends('layouts.patient')

@section('title', 'Patient Dashboard')
@section('page-title', 'Patient Health Center')

@section('content')

<div class="container-fluid">

    {{-- Welcome Section --}}
    <div class="mb-4">
        <h3>Welcome, {{ $user->name }}!</h3>
        <p class="text-muted">
            Manage your appointments and health information.
        </p>
    </div>

    {{-- Statistics --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Upcoming Appointments</h6>
                <h2>{{ $patientStats['upcoming_appointments'] }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Completed Appointments</h6>
                <h2>{{ $patientStats['completed_appointments'] }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Pending Requests</h6>
                <h2>{{ $patientStats['pending_requests'] }}</h2>
            </div>
        </div>

    </div>

    {{-- Appointments Table --}}
    <div class="card shadow-sm p-3">

        <h5 class="mb-3">My Appointments</h5>

        @if($appointments->count() > 0)

            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($appointments as $appointment)
                            <tr>
                                <td>
                                    {{ $appointment->doctor?->user?->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $appointment->appointment_date }}
                                </td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else

            <p class="text-muted">
                You have no appointments yet.
            </p>

        @endif

    </div>

</div>

@endsection
