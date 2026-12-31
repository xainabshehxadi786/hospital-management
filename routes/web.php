<?php

use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\PatientController as AdminPatientController;
use App\Http\Controllers\Doctor\AppointmentController as DoctorAppointmentController;
use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;
use App\Http\Controllers\Doctor\PatientController as DoctorPatientController;
use App\Http\Controllers\Doctor\ProfileController as DoctorProfileController;
use App\Http\Controllers\MedicalFileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Patient\AppointmentController as PatientAppointmentController;
use App\Http\Controllers\Patient\DashboardController as PatientDashboardController;
use App\Http\Controllers\Patient\ProfileController as PatientProfileController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - MediCare Hospital Management System
|--------------------------------------------------------------------------
*/

// ------------------------- Public Website -------------------------
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/doctors', [PageController::class, 'doctors'])->name('public.doctors.index');
Route::get('/doctors/{doctor}', [PageController::class, 'doctorShow'])->name('public.doctors.show');
Route::get('/about', fn () => view('pages.about'))->name('about');
Route::get('/contact', fn () => view('pages.contact'))->name('contact');
Route::post('/contact', [PageController::class, 'contactSend'])->name('contact.send');
// ------------------------- Role-based redirect -------------------------
// Breeze sends users here after login/register; we redirect to the right panel by role
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }
    if ($user->hasRole('doctor')) {
        return redirect()->route('doctor.dashboard');
    }

    return redirect()->route('patient.dashboard');
})->middleware('auth')->name('dashboard');

// ------------------------- Module 1: Admin -------------------------
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Doctors (full CRUD): index, create, store, edit, update, destroy
    Route::resource('doctors', DoctorController::class)->except('show');

    // Patients
    Route::get('/patients', [AdminPatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/{patient}', [AdminPatientController::class, 'show'])->name('patients.show');
    
    // Appointments
    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{appointment}', [AdminAppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{appointment}/approve', [AdminAppointmentController::class, 'approve'])->name('appointments.approve');
    Route::post('/appointments/{appointment}/reject', [AdminAppointmentController::class, 'reject'])->name('appointments.reject');
        Route::delete('/appointments/{appointment}', [AdminAppointmentController::class, 'destroy'])->name('appointments.destroy');
});

// Medical file download (the controller itself checks who is allowed to download)
Route::get('/files/{file}', [MedicalFileController::class, 'download'])
    ->middleware('auth')->name('files.download');

// ------------------------- Module 2: Doctor -------------------------
Route::middleware(['auth', 'doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/', [DoctorDashboardController::class, 'index'])->name('dashboard');

    Route::get('/appointments', [DoctorAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{appointment}', [DoctorAppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{appointment}/accept', [DoctorAppointmentController::class, 'accept'])->name('appointments.accept');
    Route::post('/appointments/{appointment}/decline', [DoctorAppointmentController::class, 'decline'])->name('appointments.decline');
    Route::post('/appointments/{appointment}/complete', [DoctorAppointmentController::class, 'complete'])->name('appointments.complete');
    Route::post('/appointments/{appointment}/notes', [DoctorAppointmentController::class, 'notes'])->name('appointments.notes');

    Route::get('/patients', [DoctorPatientController::class, 'index'])->name('patients.index');

    Route::get('/profile', [DoctorProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [DoctorProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [DoctorProfileController::class, 'password'])->name('profile.password');
});

// ------------------------- Module 3: Patient -------------------------
// The patient role is named 'user' (Spatie's built-in role middleware)
Route::middleware(['auth', 'role:user'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/', [PatientDashboardController::class, 'index'])->name('dashboard');

    // Appointments ('create' must stay above '{appointment}' so "create" is not treated as an ID)
    Route::get('/appointments', [PatientAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [PatientAppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [PatientAppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{appointment}', [PatientAppointmentController::class, 'show'])->name('appointments.show');
    Route::get('/appointments/{appointment}/edit', [PatientAppointmentController::class, 'edit'])->name('appointments.edit');
    Route::put('/appointments/{appointment}', [PatientAppointmentController::class, 'update'])->name('appointments.update');

    Route::delete('/appointments/{appointment}', [PatientAppointmentController::class, 'cancel'])->name('appointments.cancel');
        Route::post('/appointments/{appointment}/files', [PatientAppointmentController::class, 'attachFiles'])->name('appointments.files');

    // Profile, medical files and password
    Route::get('/profile', [PatientProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [PatientProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [PatientProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/files', [PatientProfileController::class, 'storeFile'])->name('profile.files.store');
    Route::delete('/profile/files/{file}', [PatientProfileController::class, 'destroyFile'])->name('profile.files.destroy');
});

// ------------------------- Breeze profile (password/delete) -------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';