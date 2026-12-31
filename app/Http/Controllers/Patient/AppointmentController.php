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

    // ---------- LIST ----------
    public function index(): View
    {
        $appointments = $this->patient()->appointments()
            ->with('doctor.user')
            ->latest()
            ->paginate(10)
            ->through(fn ($a) => $this->row($a));

        return view('patient.appointments.index', compact('appointments'));
    }

    // ---------- BOOKING FORM ----------
    public function create(Request $request): View|RedirectResponse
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

        // Agar koi doctor hi nahi hai to booking page error dega, is liye pehle rok dein
        if ($doctors->isEmpty()) {
            return redirect()
                ->route('patient.dashboard')
                ->with('error', 'No doctors are available for booking yet.');
        }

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
            'medical_files.*'  => ['file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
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

        // 2. Is the selected slot inside the doctor's shift?
        if (! $this->slotWithinShift($doctor, $data['time_slot'])) {
            return back()->withInput()->withErrors([
                'time_slot' => 'This time slot is outside the doctor\'s shift ('
                    . Carbon::parse($doctor->shift_start)->format('h:i A') . ' - '
                    . Carbon::parse($doctor->shift_end)->format('h:i A')
                    . '). Please choose another one.',
            ]);
        }

        // 3. Is this time slot already taken by another pending/approved appointment?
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

        // 4. Save the appointment and its files together in one transaction
        $appointment = DB::transaction(function () use ($request, $data, $patient) {
            $appointment = $patient->appointments()->create([
                'doctor_id'        => $data['doctor_id'],
                'appointment_date' => $data['appointment_date'],
                'time_slot'        => $data['time_slot'],
                'symptoms'         => $data['symptoms'],
                'status'           => 'pending',
            ]);

            // Medical files private (local) disk par jati hain
            foreach ($request->file('medical_files', []) as $file) {
                $appointment->medicalFiles()->create([
                    'patient_id'    => $patient->id,
                    'file_path'     => $file->store('medical-files', 'local'),
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }

            return $appointment;
        });

        return redirect()->route('patient.appointments.show', $appointment)
            ->with('success', "Appointment {$appointment->code} submitted. You will be notified once it is approved.");
    }

    // ---------- DETAIL ----------
    public function show(Appointment $appointment): View
    {
        $this->authorizeAppointment($appointment);

        $appointment->load('doctor.user', 'medicalFiles');
        $doctor = $appointment->doctor;

        // Array shape that the show Blade view expects
        $details = [
            'id'               => $appointment->code,
            'numeric_id'       => $appointment->id,
            'status'           => $appointment->status,
            'booked_on'        => $appointment->created_at->toDateTimeString(),
            'scheduled_date'   => $appointment->appointment_date->toDateString(),
            'scheduled_time'   => $appointment->time_slot,
            'venue'            => ($doctor?->specialty ?? 'General') . ' OPD',
            'fee'              => '$' . number_format($doctor?->consultation_fee ?? 0),
            'symptoms'         => $appointment->symptoms,
            'rejection_reason' => $appointment->rejection_reason,
            'doctor'           => [
                'name'          => $doctor?->user?->name ?? 'N/A',
                'specialty'     => $doctor?->specialty ?? '',
                'qualification' => $doctor?->qualification ?? '',
                'phone'         => $doctor?->phone ?? '-',
                'email'         => $doctor?->user?->email ?? '-',
                'photo'         => $doctor?->photo_url,
            ],
            // MedicalFile::toRow() gives name, size, date and download url
            'files'            => $appointment->medicalFiles->map(fn ($f) => $f->toRow())->all(),
        ];

        return view('patient.appointments.show', ['appointment' => $details]);
    }

    // ---------- EDIT FORM ----------
    public function edit(Appointment $appointment): View|RedirectResponse
    {
        $this->authorizeAppointment($appointment);

        // Sirf pending/approved aur future appointment edit ho sakti hai
        if (! $this->canCancel($appointment)) {
            return redirect()->route('patient.appointments.index')
                ->with('error', 'This appointment can no longer be edited.');
        }

        $doctors   = Doctor::with('user')->get();
        $timeSlots = self::TIME_SLOTS;

        return view('patient.appointments.edit', compact('appointment', 'doctors', 'timeSlots'));
    }

    // ---------- UPDATE ----------
    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizeAppointment($appointment);

        if (! $this->canCancel($appointment)) {
            return redirect()->route('patient.appointments.index')
                ->with('error', 'This appointment can no longer be edited.');
        }

        $data = $request->validate([
            'doctor_id'        => ['required', 'exists:doctors,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot'        => ['required', Rule::in(self::TIME_SLOTS)],
            'symptoms'         => ['required', 'string', 'max:2000'],
        ]);

        $doctor = Doctor::with('user')->findOrFail($data['doctor_id']);

        // Doctor us din available hai?
        $day = Carbon::parse($data['appointment_date'])->format('l');
        if (! in_array($day, $doctor->available_days ?? [])) {
            return back()->withInput()->withErrors([
                'appointment_date' => "{$doctor->user->name} is not available on {$day}s. Available days: "
                    . implode(', ', $doctor->available_days ?? []),
            ]);
        }

        // Selected slot doctor ki shift ke andar hai?
        if (! $this->slotWithinShift($doctor, $data['time_slot'])) {
            return back()->withInput()->withErrors([
                'time_slot' => 'This time slot is outside the doctor\'s shift ('
                    . Carbon::parse($doctor->shift_start)->format('h:i A') . ' - '
                    . Carbon::parse($doctor->shift_end)->format('h:i A')
                    . '). Please choose another one.',
            ]);
        }

        // Slot kisi aur appointment ne to nahi liya? Apni appointment ko exclude karein
        $taken = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $data['appointment_date'])
            ->where('time_slot', $data['time_slot'])
            ->whereIn('status', ['pending', 'approved'])
            ->whereKeyNot($appointment->id)
            ->exists();

        if ($taken) {
            return back()->withInput()->withErrors([
                'time_slot' => 'This time slot is already booked. Please choose another one.',
            ]);
        }

        // Agar approved appointment ka doctor, date ya slot badla,
        // to dobara approval ke liye status pending kar dein
        $reschedule = $appointment->doctor_id != $data['doctor_id']
            || $appointment->appointment_date->toDateString() !== $data['appointment_date']
            || $appointment->time_slot !== $data['time_slot'];

        $appointment->update([
            'doctor_id'        => $data['doctor_id'],
            'appointment_date' => $data['appointment_date'],
            'time_slot'        => $data['time_slot'],
            'symptoms'         => $data['symptoms'],
            'status'           => $reschedule ? 'pending' : $appointment->status,
        ]);

        return redirect()->route('patient.appointments.show', $appointment)
            ->with('success', "Appointment {$appointment->code} updated.");
    }

    // ---------- CANCEL ----------
    public function cancel(Appointment $appointment): RedirectResponse
    {
        $this->authorizeAppointment($appointment);

        if (! $this->canCancel($appointment)) {
            return back()->with('error', 'This appointment can no longer be cancelled.');
        }

        // A cancelled appointment no longer blocks the time slot
        $appointment->update(['status' => 'cancelled']);

        return redirect()->route('patient.appointments.index')
            ->with('success', "Appointment {$appointment->code} cancelled.");
    }

    // Booking ky baad ma aur files attach karna
    public function attachFiles(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizeAppointment($appointment);

        if (! in_array($appointment->status, ['pending', 'approved'])) {
            return back()->with('error', 'Files can only be added to pending or approved appointments.');
        }

        // Aik appointment par maximum 5 files
        $remaining = 5 - $appointment->medicalFiles()->count();
        if ($remaining <= 0) {
            return back()->with('error', 'Maximum 5 files are allowed for one appointment.');
        }

        $request->validate([
            'medical_files'   => ['required', 'array', 'max:' . $remaining],
            'medical_files.*' => ['file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
        ]);

        foreach ($request->file('medical_files') as $file) {
            $appointment->medicalFiles()->create([
                'patient_id'    => $appointment->patient_id,
                'file_path'     => $file->store('medical-files', 'local'),
                'original_name' => $file->getClientOriginalName(),
            ]);
        }

        return back()->with('success', 'Files attached to your appointment.');
    }

    // ---------- helpers ----------
    // Slot ka start aur end dono doctor ki shift ke andar honay chahiyein
    private function slotWithinShift(Doctor $doctor, string $timeSlot): bool
    {
        if (! $doctor->shift_start || ! $doctor->shift_end) {
            return true;
        }

        [$slotStart, $slotEnd] = array_map('trim', explode('-', $timeSlot));

        $slotStart = Carbon::createFromFormat('h:i A', $slotStart)->format('H:i:s');
        $slotEnd   = Carbon::createFromFormat('h:i A', $slotEnd)->format('H:i:s');
        $shiftStart = Carbon::parse($doctor->shift_start)->format('H:i:s');
        $shiftEnd   = Carbon::parse($doctor->shift_end)->format('H:i:s');

        return $slotStart >= $shiftStart && $slotEnd <= $shiftEnd;
    }

    private function patient()
    {
        return auth()->user()->patient()->firstOrCreate([]);
    }

    // Make sure a patient can only view, edit or cancel their own appointments
    private function authorizeAppointment(Appointment $appointment): void
    {
        abort_unless($appointment->patient_id == $this->patient()->id, 403);
    }

    // Only pending/approved appointments that have not passed yet can be edited or cancelled
    private function canCancel(Appointment $appointment): bool
    {
        return in_array($appointment->status, ['pending', 'approved'])
            && $appointment->appointment_date->gte(today());
    }

    // Builds the array shape that the index Blade view expects
    private function row(Appointment $a): array
    {
        $doctor = $a->doctor;

        return [
            'id'           => $a->code,
            'numeric_id'   => $a->id,
            'doctor_name'  => $doctor?->user?->name ?? 'N/A',
            'specialty'    => $doctor?->specialty ?? '',
            'doctor_photo' => $doctor?->photo_url,
            'date'         => $a->appointment_date->toDateString(),
            'time'         => $a->time_slot,
            'venue'        => ($doctor?->specialty ?? 'General') . ' OPD',
            'fee'          => '$' . number_format($doctor?->consultation_fee ?? 0),
            'status'       => $a->status,
            'can_cancel'   => $this->canCancel($a),
        ];
    }
}
