<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientController extends Controller
{
    // List: search + blood group filter + pagination
    public function index(Request $request): View
    {
        $query = Patient::with('user')->withCount('appointments');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('phone', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });

                // "PAT-1003" likh kar bhi dhoondh saken
                if (preg_match('/^PAT-?(\d+)$/i', $search, $m)) {
                    $q->orWhere('id', (int) $m[1] - 1000);
                }
            });
        }

        if ($request->filled('blood_group')) {
            $query->where('blood_group', $request->blood_group);
        }

        $patients = $query->latest()->paginate(10)->withQueryString()
            ->through(fn ($p) => $p->toRow());

        return view('admin.patients.index', compact('patients'));
    }

    // Aik patient ki file: profile, appointment history, medical files
    public function show(Patient $patient): View
    {
        $patient->load(['user', 'appointments.doctor.user', 'medicalFiles']);

        $appointmentHistory = $patient->appointments
            ->sortByDesc('appointment_date')
            ->map(fn ($a) => [
                'id'        => $a->code,
                'doctor'    => $a->doctor->user->name,
                'specialty' => $a->doctor->specialty,
                'date'      => $a->appointment_date->toDateString(),
                'time'      => $a->time_slot,
                'reason'    => $a->symptoms ?: 'No symptoms provided',
                'status'    => $a->status,
            ])->values();

        $medicalFiles = $patient->medicalFiles->map(fn ($f) => $f->toRow());

        return view('admin.patients.show', [
            'patient'            => $patient->toProfile(),
            'appointmentHistory' => $appointmentHistory,
            'medicalFiles'       => $medicalFiles,
        ]);
    }
}