<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    protected $fillable = [
        'user_id', 'phone', 'age', 'dob', 'gender',
        'blood_group', 'address', 'emergency_contact',
    ];

    protected $casts = [
        'dob' => 'date',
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
    // Display code, jaisy "PAT-1001"
public function getCodeAttribute(): string
{
    return 'PAT-' . (1000 + $this->id);
}

// Photo nahi hai to naam sy avatar
public function getAvatarUrlAttribute(): string
{
    return 'https://ui-avatars.com/api/?background=0b6fa4&color=fff&size=150&name='
        . urlencode($this->user->name ?? 'Patient');
}

// Patients list ki aik row (view ky format ma)
public function toRow(): array
{
    return [
        'id'                 => $this->code,
        'numeric_id'         => $this->id,
        'name'               => $this->user->name,
        'email'              => $this->user->email,
        'phone'              => $this->phone ?: 'N/A',
        'age'                => $this->age ?? '-',
        'gender'             => $this->gender ?: '-',
        'blood_group'        => $this->blood_group ?: '-',
        'registered_date'    => $this->created_at->toDateString(),
        'total_appointments' => $this->appointments_count ?? $this->appointments()->count(),
        'avatar'             => $this->avatar_url,
    ];
}

// Patient profile page ka poora data
public function toProfile(): array
{
    return $this->toRow() + [
        'dob'                => $this->dob?->toDateString() ?? 'Not provided',
        'emergency_contact'  => $this->emergency_contact ?: 'Not provided',
        'address'            => $this->address ?: 'Not provided',
        'allergies'          => 'Not recorded',
        'chronic_conditions' => 'Not recorded',
    ];
}
}