<?php
use App\Http\Controllers\Patient\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\PageController;

<<<<<<< HEAD
=======

>>>>>>> origin/staging
/*
|--------------------------------------------------------------------------
| Web Routes - MediCare Hospital Management System
|--------------------------------------------------------------------------
*/

// ------------------------- Public Website -------------------------
<<<<<<< HEAD
Route::get('/', fn () => view('home'))->name('home');
Route::get('/doctors', fn () => view('pages.doctors.index'))->name('public.doctors.index');
Route::get('/doctors/{id}', fn ($id = 1) => view('pages.doctors.show', ['id' => $id]))->name('public.doctors.show');
=======
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/doctors', [PageController::class, 'doctors'])->name('public.doctors.index');
Route::get('/doctors/{doctor}', [PageController::class, 'doctorShow'])->name('public.doctors.show');
>>>>>>> origin/staging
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

<<<<<<< HEAD
    // Doctors
    Route::get('/doctors', fn () => view('admin.doctors.index'))->name('doctors.index');
    Route::get('/doctors/create', fn () => view('admin.doctors.create'))->name('doctors.create');
    Route::get('/doctors/{id}/edit', fn ($id = 1) => view('admin.doctors.edit', ['id' => $id]))->name('doctors.edit');

    // Patients
    Route::get('/patients', fn () => view('admin.patients.index'))->name('patients.index');
    Route::get('/patients/{id}', fn ($id = 1) => view('admin.patients.show', ['id' => $id]))->name('patients.show');

    // Appointments
=======
    // Doctors (asal CRUD): index, create, store, edit, update, destroy
    Route::resource('doctors', DoctorController::class)->except('show');

    // Patients (abhi frontend, aglay steps ma controller banay ga)
    Route::get('/patients', fn () => view('admin.patients.index'))->name('patients.index');
    Route::get('/patients/{id}', fn ($id = 1) => view('admin.patients.show', ['id' => $id]))->name('patients.show');

    // Appointments (abhi frontend)
>>>>>>> origin/staging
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
// Patient ka role 'user' hai (Spatie ka built-in role middleware)
Route::middleware(['auth', 'role:user'])->prefix('patient')->name('patient.')->group(function () {
<<<<<<< HEAD
   Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
=======
    Route::get('/', fn () => view('patient.dashboard'))->name('dashboard');
>>>>>>> origin/staging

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