<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientController extends Controller
{
    // Sirf wo patients jinhon ny is doctor sy appointment li
    public function index(Request $request): View
    {
        $doctor = auth()->user()->doctor ?? abort(403, 'Doctor profile not found.');
        $id = $doctor->id;

        $query = Patient::with('user')
            ->whereHas('appointments', fn ($q) => $q->where('doctor_id', $id))
            ->withCount(['appointments as total_visits' => fn ($q) => $q->where('doctor_id', $id)])
            ->withMax(['appointments as last_visit' => fn ($q) => $q->where('doctor_id', $id)], 'appointment_date');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('phone', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));

                if (preg_match('/^PAT-?(\d+)$/i', $search, $m)) {
                    $q->orWhere('id', (int) $m[1] - 1000);
                }
            });
        }

        $patients = $query->orderByDesc('last_visit')->paginate(10)->withQueryString()
            ->through(function ($p) use ($id) {
                $visits = $p->appointments()->where('doctor_id', $id)
                    ->orderByDesc('appointment_date')->get();

                return [
                    'id'              => $p->code,
                    'numeric_id'      => $p->id,
                    'name'            => $p->user->name,
                    'age'             => $p->age ?? '-',
                    'gender'          => $p->gender ?: '-',
                    'phone'           => $p->phone ?: 'N/A',
                    'blood_group'     => $p->blood_group ?: '-',
                    'total_visits'    => $p->total_visits,
                    'last_visit'      => $p->last_visit,
                    'primary_concern' => $visits->first()?->symptoms ?: 'No notes recorded',
                    'avatar'          => $p->avatar_url,
                    // History modal ky liye
                    'history'         => $visits->map(fn ($a) => [
                        'date'  => $a->appointment_date->format('M d, Y'),
                        'title' => $a->symptoms ?: 'Consultation',
                        'note'  => ucfirst($a->status) . ($a->prescription ? ' • Rx: ' . $a->prescription : ''),
                    ])->values()->all(),
                ];
            });

        return view('doctor.patients.index', compact('patients'));
    }
}