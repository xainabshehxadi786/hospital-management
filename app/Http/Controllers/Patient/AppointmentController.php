<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // Available time slots
    private function timeSlots(): array
    {
        return [
            '09:00 AM - 09:30 AM',
            '09:30 AM - 10:00 AM',
            '10:30 AM - 11:00 AM',
            '11:30 AM - 12:00 PM',
            '02:00 PM - 02:30 PM',
            '02:30 PM - 03:00 PM',
            '03:30 PM - 04:00 PM',
            '04:30 PM - 05:00 PM',
        ];
    }

    // Show appointment booking form
    public function create(Request $request)
    {
        $doctors = Doctor::with('user')->get()->map(function ($doctor) {
            return [
                'id' => $doctor->id,
                'name' => $doctor->user->name ?? 'Doctor',
                'specialty' => $doctor->specialty,
                'qualification' => $doctor->qualification,
                'fee' => '$' . number_format($doctor->consultation_fee),
                'days' => implode(', ', $doctor->available_days ?? []),
                'photo' => $doctor->photo_url,
            ];
        });

        $timeSlots = $this->timeSlots();

        $preselectedDoctorId = $request->query('doctor_id')
            ?? ($doctors->first()['id'] ?? null);

        $selectedDoctor = $doctors->firstWhere(
            'id',
            (int) $preselectedDoctorId
        ) ?? $doctors->first();

        return view('patient.appointments.create', compact(
            'doctors',
            'timeSlots',
            'preselectedDoctorId',
            'selectedDoctor'
        ));
    }

    // Save appointment
    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot' => [
                'required',
                'in:' . implode(',', $this->timeSlots())
            ],
            'symptoms' => ['required', 'string', 'max:2000'],
        ]);

        $patient = $request->user()->patient;

        if (!$patient) {
            return redirect()
                ->route('patient.profile')
                ->with('error', 'Please complete your patient profile first.');
        }

        Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $validated['doctor_id'],
            'appointment_date' => $validated['appointment_date'],
            'time_slot' => $validated['time_slot'],
            'symptoms' => $validated['symptoms'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('patient.appointments.index')
            ->with('success', 'Appointment booked successfully!');
    }

    // Show patient's appointments
    public function index(Request $request)
    {
        $patient = $request->user()->patient;

        $appointments = $patient
            ? $patient->appointments()
                ->with('doctor.user')
                ->latest()
                ->get()
            : collect();

        return view('patient.appointments.index', compact('appointments'));
    }

    // Show appointment details
    public function show(Request $request, Appointment $appointment)
    {
        $patient = $request->user()->patient;

        // Patient can only view their own appointment
        abort_unless(
            $patient && $appointment->patient_id == $patient->id,
            404
        );

        $appointment->load([
            'doctor.user',
            'medicalFiles'
        ]);

        $doctor = $appointment->doctor;

        $appointmentDetails = [
            'id' => 'APT-' . $appointment->id,
            'status' => $appointment->status,
            'booked_on' => $appointment->created_at?->toDateTimeString(),
            'scheduled_date' => $appointment->appointment_date?->format('Y-m-d'),
            'scheduled_time' => $appointment->time_slot,
            'venue' => 'Hospital / Clinic',
            'fee' => '$' . number_format(
                $doctor?->consultation_fee ?? 0,
                2
            ),

            'doctor' => [
                'name' => $doctor?->user?->name ?? 'Doctor',
                'specialty' => $doctor?->specialty ?? 'Not specified',
                'qualification' => $doctor?->qualification ?? 'Not specified',
                'phone' => $doctor?->phone ?? 'Not available',
                'email' => $doctor?->user?->email ?? 'Not available',
                'photo' => $doctor?->photo_url
                    ?? 'https://ui-avatars.com/api/?name=Doctor',
            ],

            'symptoms' => $appointment->symptoms,

            'files' => $appointment->medicalFiles->map(function ($file) {
                return [
                    'name' => $file->original_name,
                    'size' => 'Uploaded file',
                    'date' => $file->created_at?->format('Y-m-d') ?? '',
                ];
            })->toArray(),

            'clinical_notes' => null,
            'prescription' => null,
        ];

        return view('patient.appointments.show', [
            'appointment' => $appointmentDetails
        ]);
    }
}
