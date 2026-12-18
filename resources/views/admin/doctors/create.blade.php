@extends('layouts.admin')

@section('title', 'Add New Doctor')
@section('page-title', 'Add Medical Specialist')

@section('content')
<!-- Page Header Partial -->
@include('partials.page-header', [
    'title' => 'Register New Doctor',
    'subtitle' => 'Create doctor credentials, configure clinic specialty, fees, and consultation time slots.',
    'breadcrumbs' => ['Dashboard' => route('admin.dashboard'), 'Doctors' => route('admin.doctors.index'), 'Add Doctor' => '#']
])

<<<<<<< HEAD
<form method="POST" action="#" enctype="multipart/form-data">
=======
<form method="POST" action="{{ route('admin.doctors.store') }}" enctype="multipart/form-data">
>>>>>>> origin/staging
    @include('admin.doctors._form', [
        'doctor' => null,
        'buttonText' => 'Create & Register Doctor'
    ])
</form>
@endsection
