@extends('layouts.admin')

@section('title', 'Edit Doctor Profile')
@section('page-title', 'Update Medical Specialist')

@section('content')
<<<<<<< HEAD
{{-- DUMMY DATA: replace with controller data later --}}
@php
    $doctor = [
        'id' => 1,
        'name' => 'Dr. Alexander Reed',
        'email' => 'alex.reed@medicare.org',
        'phone' => '+1 (555) 234-5678',
        'specialty' => 'Cardiology',
        'qualification' => 'MBBS, MD (Cardiology), FACC',
        'experience_years' => 12,
        'consultation_fee' => 150,
        'available_days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
        'shift_start' => '09:00',
        'shift_end' => '17:00',
        'bio' => 'Senior Consultant Cardiologist with over a decade of clinical experience in interventional cardiology, cardiac rehabilitation, echocardiography, and preventive cardiovascular wellness. Fellow of the American College of Cardiology.',
        'photo' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=300&q=80',
        'verification_file' => 'Board_Certification_Cardiology_Reed.pdf'
    ];
@endphp

<!-- Page Header Partial -->
@include('partials.page-header', [
    'title' => 'Edit Doctor: ' . $doctor['name'],
    'subtitle' => 'Update clinical privileges, consulting fees, working shifts, and bio.',
    'breadcrumbs' => ['Dashboard' => route('admin.dashboard'), 'Doctors' => route('admin.doctors.index'), 'Edit' => '#']
])

<form method="POST" action="#" enctype="multipart/form-data">
    @method('PUT')
    @include('admin.doctors._form', [
        'doctor' => $doctor,
        'buttonText' => 'Update Doctor Profile'
    ])
</form>
@endsection
=======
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
>>>>>>> origin/staging
