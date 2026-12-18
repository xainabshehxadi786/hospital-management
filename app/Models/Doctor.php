<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'specialty',
        'qualification',
        'experience_years',
        'consultation_fee',
        'available_days',
        'shift_start',
        'shift_end',
        'bio',
        'photo',
        'verification_document',
    ];

    // Doctor belongs to User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Doctor has many appointments
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
