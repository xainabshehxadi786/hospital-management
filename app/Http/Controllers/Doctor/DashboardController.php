<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Login wala doctor (users table sy doctors table ka profile)
        $doctor = auth()->user()->doctor ?? abort(403, 'Doctor profile not found.');
        $today = today();

        $base = Appointment::where('doctor_id', $doctor->id);

        $doctorStats = [
            'today_appointments' => (clone $base)->whereDate('appointment_date', $today)
                ->whereNotIn('status', ['rejected', 'cancelled'])->count(),
            'total_patients' => (clone $base)->distinct()->count('patient_id'),
            'upcoming_appointments' => (clone $base)->whereDate('appointment_date', '>', $today)
                ->whereIn('status', ['pending', 'approved'])->count(),
            'completed_consultations' => (clone $base)->where('status', 'completed')->count(),
        ];

        // Aaj ki appointments (waqt ky hisab sy)
        $todayAppointments = Appointment::with(['patient.user', 'doctor.user'])
            ->where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $today)
            ->whereNotIn('status', ['rejected', 'cancelled'])
            ->get()
            ->sortBy(fn ($a) => strtotime(\Illuminate\Support\Str::before($a->time_slot, ' - ')))
            ->map(fn ($a) => $a->toRow() + ['type' => 'In-Person'])
            ->values();

        // Aanay wali appointments
        $upcomingAppointments = Appointment::with(['patient.user', 'doctor.user'])
            ->where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', '>', $today)
            ->whereIn('status', ['pending', 'approved'])
            ->orderBy('appointment_date')
            ->take(8)->get()
            ->map(fn ($a) => $a->toRow());

        return view('doctor.dashboard', compact('doctorStats', 'todayAppointments', 'upcomingAppointments'));
    }
}