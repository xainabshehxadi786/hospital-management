<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
<<<<<<< HEAD
    // User has one patient profile
public function patient()
{
    return $this->hasOne(Patient::class);
}

// User has one doctor profile
public function doctor()
{
    return $this->hasOne(Doctor::class);
}
=======
        // User agar doctor hai to uska doctor profile
    public function doctor(): HasOne
    {
        return $this->hasOne(Doctor::class);
    }

    // User agar patient hai to uska patient profile
    public function patient(): HasOne
    {
        return $this->hasOne(Patient::class);
    }
>>>>>>> origin/staging
}
