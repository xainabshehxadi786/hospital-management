<?php

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $patient = $user->patient;

        $appointments = $patient
            ? $patient->appointments()->with('doctor.user')->latest()->get()
            : collect();

        $patientStats = [
            'upcoming_appointments' => $appointments->where('status', 'approved')->count(),
            'completed_appointments' => $appointments->where('status', 'completed')->count(),
            'pending_requests' => $appointments->where('status', 'pending')->count(),
        ];

        return view('patient.dashboard', compact(
            'user',
            'patient',
            'appointments',
            'patientStats'
        ));
    }
}

