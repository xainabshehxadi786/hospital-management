<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // Get the patient profile, or create an empty one if it is missing
        $patient = $user->patient()->firstOrCreate([]);

        // All appointments of this patient, newest first (with doctor and doctor's user)
        $appointments = $patient->appointments()
            ->with('doctor.user')
            ->latest()
            ->get();

        // Numbers for the three stat cards at the top
        $patientStats = [
            // Upcoming = approved and the date is today or later
            'upcoming_appointments'  => $appointments
                ->where('status', 'approved')
                ->filter(fn ($a) => $a->appointment_date->gte(today()))
                ->count(),

            'completed_appointments' => $appointments->where('status', 'completed')->count(),

            // Pending requests are counted separately, not as upcoming
            'pending_requests'       => $appointments->where('status', 'pending')->count(),
        ];

        // Latest 5 appointments, shaped exactly as the Blade table expects
        $myAppointments = $appointments->take(5)->map(fn ($a) => [
            'id'           => 'APT-' . str_pad($a->id, 4, '0', STR_PAD_LEFT),
            'numeric_id'   => $a->id,
            'doctor_name'  => $a->doctor?->user?->name ?? 'N/A',
            'specialty'    => $a->doctor?->specialty ?? '',
            'doctor_photo' => $a->doctor?->photo_url,
            'date'         => $a->appointment_date->toDateString(),
            'time'         => $a->time_slot,
            'status'       => $a->status,
        ])->all();

        return view('patient.dashboard', compact('user', 'patient', 'patientStats', 'myAppointments'));
    }
}