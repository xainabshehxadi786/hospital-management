<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    // Time slots a patient can choose from (also used for validation)
    private const TIME_SLOTS = [
        '09:00 AM - 09:30 AM',
        '09:30 AM - 10:00 AM',
        '10:30 AM - 11:00 AM',
        '11:30 AM - 12:00 PM',
        '02:00 PM - 02:30 PM',
        '02:30 PM - 03:00 PM',
        '03:30 PM - 04:00 PM',
        '04:30 PM - 05:00 PM',
    ];

    // ---------- BOOKING FORM ----------
    public function create(Request $request): View
    {
        // Doctors from the database, shaped the way the Blade view expects
        $doctors = Doctor::with('user')->get()->map(fn ($d) => [
            'id'            => $d->id,
            'name'          => $d->user->name,
            'specialty'     => $d->specialty,
            'qualification' => $d->qualification,
            'fee'           => '$' . number_format($d->consultation_fee),
            'days'          => collect($d->available_days ?? [])->map(fn ($day) => substr($day, 0, 3))->implode(', '),
            'photo'         => $d->photo_url,
        ])->values();

        // Doctor chosen on the public doctors page (?doctor_id=...), otherwise the first one
        $preselectedDoctorId = (int) $request->query('doctor_id', $doctors->first()['id'] ?? 0);
        $selectedDoctor      = $doctors->firstWhere('id', $preselectedDoctorId) ?? $doctors->first();
        $timeSlots           = self::TIME_SLOTS;

        return view('patient.appointments.create', compact(
            'doctors', 'preselectedDoctorId', 'selectedDoctor', 'timeSlots'
        ));
    }

    // ---------- SAVE ----------
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'doctor_id'        => ['required', 'exists:doctors,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot'        => ['required', Rule::in(self::TIME_SLOTS)],
            'symptoms'         => ['required', 'string', 'max:2000'],
            'medical_files'    => ['nullable', 'array', 'max:5'],
            'medical_files.*'  => ['file', 'mimes:pdf,jpg,jpeg,png,docx', 'max:5120'],
        ]);

        $doctor  = Doctor::with('user')->findOrFail($data['doctor_id']);
        $patient = $this->patient();

        // 1. Is the doctor available on the chosen weekday?
        $day = Carbon::parse($data['appointment_date'])->format('l');
        if (! in_array($day, $doctor->available_days ?? [])) {
            return back()->withInput()->withErrors([
                'appointment_date' => "{$doctor->user->name} is not available on {$day}s. Available days: "
                    . implode(', ', $doctor->available_days ?? []),
            ]);
        }

        // 2. Is this time slot already taken by another pending/approved appointment?
        $taken = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $data['appointment_date'])
            ->where('time_slot', $data['time_slot'])
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($taken) {
            return back()->withInput()->withErrors([
                'time_slot' => 'This time slot is already booked. Please choose another one.',
            ]);
        }

        // 3. Save the appointment and its files together in one transaction
        $appointment = DB::transaction(function () use ($request, $data, $patient) {
            $appointment = $patient->appointments()->create([
                'doctor_id'        => $data['doctor_id'],
                'appointment_date' => $data['appointment_date'],
                'time_slot'        => $data['time_slot'],
                'symptoms'         => $data['symptoms'],
                'status'           => 'pending',
            ]);

            // Files go to the public disk, the same disk the admin side reads from
            foreach ($request->file('medical_files', []) as $file) {
                $appointment->medicalFiles()->create([
                    'patient_id'    => $patient->id,
                    'file_path'     => $file->store('medical-files', 'public'),
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }

            return $appointment;
        });

        return redirect()->route('patient.dashboard')
            ->with('success', "Appointment {$appointment->code} submitted. You will be notified once it is approved.");
    }

    // ---------- helpers ----------
    private function patient()
    {
        return auth()->user()->patient()->firstOrCreate([]);
    }
}