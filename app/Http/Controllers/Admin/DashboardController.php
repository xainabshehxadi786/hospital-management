<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // 4 stat cards
        $stats = [
            'total_doctors'        => Doctor::count(),
            'total_patients'       => Patient::count(),
            'total_appointments'   => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
        ];

        // Sab sy nayi 6 appointments
        $recentAppointments = Appointment::with(['patient.user', 'doctor.user'])
            ->latest()->take(6)->get()
            ->map(fn ($a) => $a->toRow());

        // Specialty ky hisab sy appointments (top 4)
        $specialtyStats = Appointment::join('doctors', 'appointments.doctor_id', '=', 'doctors.id')
            ->select('doctors.specialty', DB::raw('count(*) as total'))
            ->groupBy('doctors.specialty')
            ->orderByDesc('total')
            ->take(4)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentAppointments', 'specialtyStats'));
    }
}