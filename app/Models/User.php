<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['email_verified_at' => 'datetime', 'password' => 'hashed'];

    public function karyawan()
    {
        return $this->hasOne(Karyawan::class);
    }

    public function isOwner(): bool    { return $this->role === 'owner'; }
    public function isAccounting(): bool { return $this->role === 'accounting'; }
    public function isKaryawan(): bool { return $this->role === 'karyawan'; }
}
