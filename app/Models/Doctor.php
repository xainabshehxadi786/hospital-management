<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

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
    // "09:00 AM - 05:00 PM"
public function getShiftLabelAttribute(): string
{
    if (!$this->shift_start || !$this->shift_end) {
        return 'Timings not set';
    }

    return Carbon::parse($this->shift_start)->format('h:i A')
        . ' - ' . Carbon::parse($this->shift_end)->format('h:i A');
}

// "Mon, Tue, Wed (09:00 AM - 05:00 PM)"
public function getTimingsAttribute(): string
{
    $days = collect($this->available_days ?? [])
        ->map(fn ($d) => substr($d, 0, 3))
        ->implode(', ');

    return trim($days . ' (' . $this->shift_label . ')');
}

// Public pages ky cards ko jo array format chahiye wo yahan bana dety hain
public function toCard(): array
{
    return [
        'id'            => $this->id,
        'name'          => $this->user->name,
        'specialty'     => $this->specialty,
        'qualification' => $this->qualification,
        'experience'    => $this->experience_years . ' Years',
        'fee'           => '$' . number_format($this->consultation_fee),
        'timings'       => $this->timings,
        'photo'         => $this->photo_url,
    ];
}
}
