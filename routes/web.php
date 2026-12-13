<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - MediCare Hospital Management System
|--------------------------------------------------------------------------
*/

// =========================================================================
// TEMPORARY preview routes: Frontend Blade Prototype & Viva Demo
// Closures returning views with dummy data, fully named for bidirectional linking
// =========================================================================

// -------------------------------------------------------------------------
// Public Website Routes
// -------------------------------------------------------------------------
Route::get('/', fn () => view('home'))->name('home');
Route::get('/doctors', fn () => view('pages.doctors.index'))->name('public.doctors.index');
Route::get('/doctors/{id}', fn ($id = 1) => view('pages.doctors.show', ['id' => $id]))->name('public.doctors.show');
Route::get('/about', fn () => view('pages.about'))->name('about');
Route::get('/contact', fn () => view('pages.contact'))->name('contact');

// -------------------------------------------------------------------------
// Module 1: Admin Portal Routes (/admin)
// -------------------------------------------------------------------------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => view('admin.dashboard'))->name('dashboard');
    
    // Doctor Management
    Route::get('/doctors', fn () => view('admin.doctors.index'))->name('doctors.index');
    Route::get('/doctors/create', fn () => view('admin.doctors.create'))->name('doctors.create');
    Route::get('/doctors/{id}/edit', fn ($id = 1) => view('admin.doctors.edit', ['id' => $id]))->name('doctors.edit');
    
    // Patient Management
    Route::get('/patients', fn () => view('admin.patients.index'))->name('patients.index');
    Route::get('/patients/{id}', fn ($id = 1) => view('admin.patients.show', ['id' => $id]))->name('patients.show');
    
    // Appointment Management
    Route::get('/appointments', fn () => view('admin.appointments.index'))->name('appointments.index');
    Route::get('/appointments/{id}', fn ($id = 1) => view('admin.appointments.show', ['id' => $id]))->name('appointments.show');
});

// -------------------------------------------------------------------------
// Module 2: Doctor Portal Routes (/doctor)
// -------------------------------------------------------------------------
Route::prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/', fn () => view('doctor.dashboard'))->name('dashboard');
    
    // Doctor Appointments
    Route::get('/appointments', fn () => view('doctor.appointments.index'))->name('appointments.index');
    Route::get('/appointments/{id}', fn ($id = 1) => view('doctor.appointments.show', ['id' => $id]))->name('appointments.show');
    Route::get('/appointments/create', fn () => view('patient.appointments.create'))->name('appointments.create');
    
    // Doctor Patients
    Route::get('/patients', fn () => view('doctor.patients.index'))->name('patients.index');
    
    // Doctor Profile Settings
    Route::get('/profile', fn () => view('doctor.profile'))->name('profile');
});

// -------------------------------------------------------------------------
// Module 3: Patient Portal Routes (/patient)
// -------------------------------------------------------------------------
Route::prefix('patient')->name('patient.')->group(function () {
    Route::get('/', fn () => view('patient.dashboard'))->name('dashboard');
    
    // Patient Appointments
    Route::get('/appointments', fn () => view('patient.appointments.index'))->name('appointments.index');
    Route::get('/appointments/create', fn () => view('patient.appointments.create'))->name('appointments.create');
    Route::get('/appointments/{id}', fn ($id = 1) => view('patient.appointments.show', ['id' => $id]))->name('appointments.show');
    
    // Patient Profile & Records
    Route::get('/profile', fn () => view('patient.profile'))->name('profile');
});

// -------------------------------------------------------------------------
// Existing Breeze Auth & User Routes (Do NOT modify or delete)
// -------------------------------------------------------------------------
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
