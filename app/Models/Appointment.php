<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_date',
        'time_slot',
        'symptoms',
        'status',
        'rejection_reason',
    ];

    // Appointment belongs to Patient
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    // Appointment belongs to Doctor
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    // Appointment has many medical files
    public function medicalFiles(): HasMany
    {
        return $this->hasMany(MedicalFile::class);
    }
}

