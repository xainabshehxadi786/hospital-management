<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id', 'doctor_id', 'appointment_date', 'time_slot',
        'symptoms', 'status', 'rejection_reason','clinical_notes', 'prescription'
        
    ];

    protected $casts = [
        'appointment_date' => 'date',
    ];

    // Appointment kis patient ki hai
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    // Appointment kis doctor ky sath hai
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    // Is appointment ki medical files
    public function medicalFiles(): HasMany
    {
        return $this->hasMany(MedicalFile::class);
    }
    // Display code, jaisy "APT-1001"
public function getCodeAttribute(): string
{
    return 'APT-' . (1000 + $this->id);
}

// Appointments list ki aik row
public function toRow(): array
{
    return [
        'id'             => $this->code,
        'numeric_id'     => $this->id,
        'patient_name'   => $this->patient->user->name,
        'patient_phone'  => $this->patient->phone ?: 'N/A',
        'patient_avatar' => $this->patient->avatar_url,
        'doctor_name'    => $this->doctor->user->name,
        'specialty'      => $this->doctor->specialty,
        'date'           => $this->appointment_date->toDateString(),
        'time'           => $this->time_slot,
        'reason'         => $this->symptoms ?: 'No symptoms provided',
        'status'         => $this->status,
        'fee'            => '$' . number_format($this->doctor->consultation_fee),
    ];
}

// Appointment detail page ka poora data
public function toDetail(): array
{
    return [
        'id'                => $this->code,
        'numeric_id'        => $this->id,
        'status'            => $this->status,
        'created_at'        => $this->created_at->toDateTimeString(),
        'scheduled_date'    => $this->appointment_date->toDateString(),
        'scheduled_time'    => $this->time_slot,
        'consultation_type' => 'In-Person Consultation (' . $this->doctor->specialty . ' Department)',
        'fee'               => '$' . number_format($this->doctor->consultation_fee, 2),
        'reason'            => $this->symptoms ?: 'No symptoms provided',
        'rejection_reason'  => $this->rejection_reason,
        'clinical_notes'    => $this->clinical_notes,
        'prescription'      => $this->prescription,

        'patient' => [
            'id'          => $this->patient->code,
            'numeric_id'  => $this->patient->id,
            'name'        => $this->patient->user->name,
            'avatar'      => $this->patient->avatar_url,
            'email'       => $this->patient->user->email,
            'phone'       => $this->patient->phone ?: 'N/A',
            'age'         => $this->patient->age ?? '-',
            'gender'      => $this->patient->gender ?: '-',
            'blood_group' => $this->patient->blood_group ?: '-',
        ],

        'doctor' => [
            'id'            => $this->doctor->id,
            'name'          => $this->doctor->user->name,
            'avatar'        => $this->doctor->photo_url,
            'specialty'     => $this->doctor->specialty,
            'qualification' => $this->doctor->qualification,
            'department'    => $this->doctor->specialty,
            'phone'         => $this->doctor->phone,
        ],

        'files' => $this->medicalFiles->map(fn ($f) => $f->toRow())->all(),
    ];
}
}