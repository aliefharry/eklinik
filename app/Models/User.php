<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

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
        'username',
        'email',
        'password',
        'last_login',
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

    protected $dates = ['last_login']; // optional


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

    public function is_active(): bool
    {
        return (bool) $this->is_active;
    }

    public function detail()
    {
        return $this->hasOne(UserDetail::class);
    }

    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }


    public function getAccountIdAttribute()
{
    // Gender
    $gender = strtolower($this->detail->gender ?? 'U'); // U = Unknown
    $genderCode = strtoupper(substr($gender, 0, 1));

    // Tahun 2 digit
    $year = $this->created_at ? $this->created_at->format('y') : '00';

    // ID user, padded 4 digit
    $idPadded = str_pad($this->id, 4, '0', STR_PAD_LEFT);

    return "{$genderCode}-{$year}{$idPadded}";
}
}
