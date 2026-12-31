<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class AppointmentController extends Controller
{
    // List: status, doctor aur date filter + pagination
    public function index(Request $request): View
    {
        $query = Appointment::with(['patient.user', 'doctor.user']);
                // Search: patient ya doctor ka naam, patient ka phone, ya "APT-1003" jaisa code
        if ($search = trim($request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('patient.user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('patient', fn ($p) => $p->where('phone', 'like', "%{$search}%"))
                  ->orWhereHas('doctor.user', fn ($d) => $d->where('name', 'like', "%{$search}%"));

                if (preg_match('/^APT-?(\d+)$/i', $search, $m)) {
                    $q->orWhere('id', (int) $m[1] - 1000);
                }
            });
        }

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
        // Appointment delete (is ki attached medical files bhi saaf ho jati hain)
    public function destroy(Appointment $appointment): RedirectResponse
    {
        $code = $appointment->code;

        foreach ($appointment->medicalFiles as $file) {
            Storage::disk('local')->delete($file->file_path);   // private disk sy file hatao
            $file->delete();                                    // database ki row hatao
        }

        $appointment->delete();

        return redirect()->route('admin.appointments.index')
            ->with('success', "Appointment {$code} deleted.");
    }
}