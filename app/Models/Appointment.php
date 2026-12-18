<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id', 'doctor_id', 'appointment_date', 'time_slot',
        'symptoms', 'status', 'rejection_reason',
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
}