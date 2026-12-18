<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\PatientController as AdminPatientController;
use App\Http\Controllers\MedicalFileController;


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
// Login/register ke baad Breeze yahin bhejta hai, yahan se role dekh kar sahi panel khulta hai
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

    // Doctors (asal CRUD): index, create, store, edit, update, destroy
    Route::resource('doctors', DoctorController::class)->except('show');

       // Patients
    Route::get('/patients', [AdminPatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/{patient}', [AdminPatientController::class, 'show'])->name('patients.show');

    // Appointments
    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{appointment}', [AdminAppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{appointment}/approve', [AdminAppointmentController::class, 'approve'])->name('appointments.approve');
    Route::post('/appointments/{appointment}/reject', [AdminAppointmentController::class, 'reject'])->name('appointments.reject');
});
// Medical file download (controller khud check karta hai ky kis ko haq hai)
Route::get('/files/{file}', [MedicalFileController::class, 'download'])
    ->middleware('auth')->name('files.download');

// ------------------------- Module 2: Doctor -------------------------
Route::middleware(['auth', 'doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/', fn () => view('doctor.dashboard'))->name('dashboard');

    Route::get('/appointments', fn () => view('doctor.appointments.index'))->name('appointments.index');
    Route::get('/appointments/{id}', fn ($id = 1) => view('doctor.appointments.show', ['id' => $id]))->name('appointments.show');

    Route::get('/patients', fn () => view('doctor.patients.index'))->name('patients.index');
    Route::get('/profile', fn () => view('doctor.profile'))->name('profile');
});

// ------------------------- Module 3: Patient -------------------------
// Patient ka role 'user' hai (Spatie ka built-in role middleware)
Route::middleware(['auth', 'role:user'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/', fn () => view('patient.dashboard'))->name('dashboard');

    Route::get('/appointments', fn () => view('patient.appointments.index'))->name('appointments.index');
    Route::get('/appointments/create', fn () => view('patient.appointments.create'))->name('appointments.create');
    Route::get('/appointments/{id}', fn ($id = 1) => view('patient.appointments.show', ['id' => $id]))->name('appointments.show');

    Route::get('/profile', fn () => view('patient.profile'))->name('profile');
});

// ------------------------- Breeze profile (password/delete) -------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';