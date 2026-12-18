<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalFile extends Model
{
    protected $fillable = [
        'patient_id',
        'appointment_id',
        'file_path',
        'original_name',
    ];

    // Medical file belongs to Patient
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    // Medical file belongs to Appointment
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}

