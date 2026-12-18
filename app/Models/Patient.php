<?php
<<<<<<< HEAD
=======

>>>>>>> origin/staging
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    protected $fillable = [
<<<<<<< HEAD
        'user_id',
        'phone',
        'age',
        'dob',
        'gender',
        'blood_group',
        'address',
        'emergency_contact',
=======
        'user_id', 'phone', 'age', 'dob', 'gender',
        'blood_group', 'address', 'emergency_contact',
    ];

    protected $casts = [
        'dob' => 'date',
>>>>>>> origin/staging
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function medicalFiles(): HasMany
    {
        return $this->hasMany(MedicalFile::class);
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> origin/staging
