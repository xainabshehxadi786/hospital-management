<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalFile extends Model
{
    protected $fillable = [
<<<<<<< HEAD
        'patient_id',
        'appointment_id',
        'file_path',
        'original_name',
    ];

    // Medical file belongs to Patient
=======
        'patient_id', 'appointment_id', 'file_path', 'original_name',
    ];

>>>>>>> origin/staging
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

<<<<<<< HEAD
    // Medical file belongs to Appointment
=======
>>>>>>> origin/staging
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
<<<<<<< HEAD
}

=======
}
>>>>>>> origin/staging
