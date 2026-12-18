<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    // List: status, doctor aur date filter + pagination
    public function index(Request $request): View
    {
        $query = Appointment::with(['patient.user', 'doctor.user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('doctor')) {
            $query->whereHas('doctor.user', fn ($q) => $q->where('name', $request->doctor));
        }
        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->date);
        }

        $appointments = $query->orderByDesc('appointment_date')->orderByDesc('id')
            ->paginate(10)->withQueryString()
            ->through(fn ($a) => $a->toRow());

        $doctorsList = User::role('doctor')->orderBy('name')->pluck('name');

        return view('admin.appointments.index', compact('appointments', 'doctorsList'));
    }

    // Detail page
    public function show(Appointment $appointment): View
    {
        $appointment->load(['patient.user', 'doctor.user', 'medicalFiles']);

        return view('admin.appointments.show', [
            'appointment' => $appointment->toDetail(),
        ]);
    }

    // Approve (sirf pending appointment)
    public function approve(Appointment $appointment): RedirectResponse
    {
        if ($appointment->status !== 'pending') {
            return back()->with('error', 'Only pending appointments can be approved.');
        }

        $appointment->update(['status' => 'approved']);

        return back()->with('success', "Appointment {$appointment->code} approved.");
    }

    // Reject (wajah likhna zaroori hai)
    public function reject(Request $request, Appointment $appointment): RedirectResponse
    {
        $data = $request->validate([
            'reject_reason' => ['required', 'string', 'max:500'],
        ]);

        if ($appointment->status !== 'pending') {
            return back()->with('error', 'Only pending appointments can be rejected.');
        }

        $appointment->update([
            'status'           => 'rejected',
            'rejection_reason' => $data['reject_reason'],
        ]);

        return back()->with('success', "Appointment {$appointment->code} rejected.");
    }
}