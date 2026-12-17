<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    protected $fillable = [
        'user_id', 'phone', 'specialty', 'qualification', 'experience_years',
        'consultation_fee', 'available_days', 'shift_start', 'shift_end',
        'bio', 'photo', 'verification_document',
    ];

    // available_days DB ma JSON hai, PHP ma array ban jata hai
    protected $casts = [
        'available_days' => 'array',
    ];

    // Doctor ka login account
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Ek doctor ki bohat si appointments
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
    // $doctor->photo_url se photo ka poora link milta hai
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }

        return 'https://ui-avatars.com/api/?background=0b6fa4&color=fff&size=150&name='
            . urlencode($this->user->name ?? 'Doctor');
    }
}
