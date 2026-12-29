@extends('layouts.patient')

@section('title', 'Edit Appointment')
@section('page-title', 'Edit Appointment')

@section('content')
@include('partials.page-header', [
    'title' => 'Edit Appointment',
    'subtitle' => 'Change the doctor, date, time slot or symptoms for this appointment.',
    'breadcrumbs' => ['Dashboard' => route('patient.dashboard'), 'My Appointments' => route('patient.appointments.index'), 'Edit' => '#']
])

<div class="card border-0 shadow-sm p-4">
    <form method="POST" action="{{ route('patient.appointments.update', $appointment) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="doctor_id" class="form-label fw-semibold">Doctor</label>
            <select name="doctor_id" id="doctor_id" class="form-select @error('doctor_id') is-invalid @enderror">
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected(old('doctor_id', $appointment->doctor_id) == $doctor->id)>
                        {{ $doctor->user->name }} — {{ $doctor->specialty }}
                    </option>
                @endforeach
            </select>
            @error('doctor_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="appointment_date" class="form-label fw-semibold">Date</label>
            <input type="date" name="appointment_date" id="appointment_date"
                   class="form-control @error('appointment_date') is-invalid @enderror"
                   value="{{ old('appointment_date', $appointment->appointment_date->toDateString()) }}"
                   min="{{ today()->toDateString() }}">
            @error('appointment_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="time_slot" class="form-label fw-semibold">Time Slot</label>
            <select name="time_slot" id="time_slot" class="form-select @error('time_slot') is-invalid @enderror">
                @foreach ($timeSlots as $slot)
                    <option value="{{ $slot }}" @selected(old('time_slot', $appointment->time_slot) === $slot)>
                        {{ $slot }}
                    </option>
                @endforeach
            </select>
            @error('time_slot')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="symptoms" class="form-label fw-semibold">Symptoms</label>
            <textarea name="symptoms" id="symptoms" rows="4"
                      class="form-control @error('symptoms') is-invalid @enderror">{{ old('symptoms', $appointment->symptoms) }}</textarea>
            @error('symptoms')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-hms">Update Appointment</button>
            <a href="{{ route('patient.appointments.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
