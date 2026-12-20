<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    private function doctor(): Doctor
    {
        return auth()->user()->doctor ?? abort(403, 'Doctor profile not found.');
    }

    // Sirf apni appointment par kaam karne do
    private function own(Appointment $appointment): void
    {
        abort_unless($appointment->doctor_id === $this->doctor()->id, 403);
    }

    // List: patient name/phone search + status filter + pagination
    public function index(Request $request): View
    {
        $query = Appointment::with(['patient.user', 'doctor.user'])
            ->withCount('medicalFiles')
            ->where('doctor_id', $this->doctor()->id);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('patient', fn ($p) => $p->where('phone', 'like', "%{$search}%"))
                  ->orWhereHas('patient.user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $appointments = $query->orderByDesc('appointment_date')->orderByDesc('id')
            ->paginate(10)->withQueryString()
            ->through(fn ($a) => $a->toRow() + ['attached_files_count' => $a->medical_files_count]);

        return view('doctor.appointments.index', compact('appointments'));
    }

    // Detail: patient ki info, files, clinical notes
    public function show(Appointment $appointment): View
    {
        $this->own($appointment);
        $appointment->load(['patient.user', 'doctor.user', 'medicalFiles']);

        $detail = $appointment->toDetail();
        $detail['patient'] += [
            'allergies'    => 'Not recorded',
            'chronic'      => 'Not recorded',
            'total_visits' => Appointment::where('doctor_id', $appointment->doctor_id)
                ->where('patient_id', $appointment->patient_id)->count(),
        ];

        return view('doctor.appointments.show', ['appointment' => $detail]);
    }

    // Pending -> Approved
    public function accept(Appointment $appointment): RedirectResponse
    {
        $this->own($appointment);

        if ($appointment->status !== 'pending') {
            return back()->with('error', 'Only pending appointments can be accepted.');
        }

        $appointment->update(['status' => 'approved']);

        return back()->with('success', "Appointment {$appointment->code} accepted.");
    }

    // Pending -> Rejected
    public function decline(Appointment $appointment): RedirectResponse
    {
        $this->own($appointment);

        if ($appointment->status !== 'pending') {
            return back()->with('error', 'Only pending appointments can be declined.');
        }

        $appointment->update([
            'status'           => 'rejected',
            'rejection_reason' => 'Declined by the doctor.',
        ]);

        return back()->with('success', "Appointment {$appointment->code} declined.");
    }

    // Approved -> Completed
    public function complete(Appointment $appointment): RedirectResponse
    {
        $this->own($appointment);

        if ($appointment->status !== 'approved') {
            return back()->with('error', 'Only approved appointments can be completed.');
        }

        $appointment->update(['status' => 'completed']);

        return back()->with('success', "Consultation {$appointment->code} marked as completed.");
    }

    // Clinical notes aur prescription save karna
    public function notes(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->own($appointment);

        $data = $request->validate([
            'clinical_notes' => ['nullable', 'string', 'max:5000'],
            'prescription'   => ['nullable', 'string', 'max:2000'],
        ]);

        $appointment->update($data);

        return back()->with('success', 'Clinical record saved.');
    }
}