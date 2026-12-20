<?php

use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Patient\DashboardController as PatientDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Patient\AppointmentController;
use App\Http\Controllers\Patient\ProfileController as PatientProfileController;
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

// ------------------------- Role-based redirect -------------------------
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
    Route::get('/', fn () => view('admin.dashboard'))->name('dashboard');

    Route::resource('doctors', DoctorController::class)->except('show');

    Route::get('/patients', fn () => view('admin.patients.index'))->name('patients.index');
    Route::get('/patients/{id}', fn ($id = 1) => view('admin.patients.show', ['id' => $id]))->name('patients.show');

    Route::get('/appointments', fn () => view('admin.appointments.index'))->name('appointments.index');
    Route::get('/appointments/{id}', fn ($id = 1) => view('admin.appointments.show', ['id' => $id]))->name('appointments.show');
});

// ------------------------- Module 2: Doctor -------------------------
Route::middleware(['auth', 'doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/', fn () => view('doctor.dashboard'))->name('dashboard');

    Route::get('/appointments', fn () => view('doctor.appointments.index'))->name('appointments.index');
    Route::get('/appointments/{id}', fn ($id = 1) => view('doctor.appointments.show', ['id' => $id]))->name('appointments.show');

    Route::get('/patients', fn () => view('doctor.patients.index'))->name('patients.index');
    Route::get('/profile', fn () => view('doctor.profile'))->name('profile');
});

// ------------------------- Module 3: Patient -------------------------
Route::middleware(['auth', 'role:user'])->prefix('patient')->name('patient.')->group(function () {

    Route::get('/', [PatientDashboardController::class, 'index'])->name('dashboard');

    // Patient Appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])
        ->name('appointments.index');

    Route::get('/appointments/create', [AppointmentController::class, 'create'])
        ->name('appointments.create');

    Route::post('/appointments', [AppointmentController::class, 'store'])
        ->name('appointments.store');

    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])
        ->name('appointments.show');

    // Patient Profile
   Route::get('/profile', [PatientProfileController::class, 'edit'])->name('profile');
Route::put('/profile', [PatientProfileController::class, 'update'])->name('profile.update');
Route::put('/profile/password', [PatientProfileController::class, 'updatePassword'])->name('profile.password');
Route::post('/profile/files', [PatientProfileController::class, 'storeFile'])->name('profile.files.store');
Route::delete('/profile/files/{file}', [PatientProfileController::class, 'destroyFile'])->name('profile.files.destroy');

    // Update Patient Profile
    Route::put('/profile', [PatientProfileController::class, 'update'])
        ->name('profile.update');
});

// ------------------------- Breeze Profile (password/delete) -------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';