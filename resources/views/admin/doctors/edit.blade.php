@extends('layouts.admin')

@section('title', 'Edit Doctor Profile')
@section('page-title', 'Update Medical Specialist')

@section('content')
@php
    // Database ka doctor form ky format ma badal rahy hain
    $doctorData = [
        'id'               => $doctor->id,
        'name'             => $doctor->user->name,
        'email'            => $doctor->user->email,
        'phone'            => $doctor->phone,
        'specialty'        => $doctor->specialty,
        'qualification'    => $doctor->qualification,
        'experience_years' => $doctor->experience_years,
        'consultation_fee' => (float) $doctor->consultation_fee,
        'available_days'   => $doctor->available_days ?? [],
        'shift_start'      => substr($doctor->shift_start ?? '', 0, 5),
        'shift_end'        => substr($doctor->shift_end ?? '', 0, 5),
        'bio'              => $doctor->bio,
        'photo'            => $doctor->photo_url,
        'verification_file' => $doctor->verification_document ? basename($doctor->verification_document) : null,
    ];
@endphp

@include('partials.page-header', [
    'title' => 'Edit Doctor: ' . $doctorData['name'],
    'subtitle' => 'Update clinical details, consulting fees, working shifts, and bio.',
    'breadcrumbs' => ['Dashboard' => route('admin.dashboard'), 'Doctors' => route('admin.doctors.index'), 'Edit' => '#']
])

<form method="POST" action="{{ route('admin.doctors.update', $doctor) }}" enctype="multipart/form-data">
    @method('PUT')
    @include('admin.doctors._form', [
        'doctor' => $doctorData,
        'buttonText' => 'Update Doctor Profile'
    ])
</form>
@endsection