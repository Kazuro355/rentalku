<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'address', 'nik', 'role'
    ];

    protected $hidden = ['password', 'remember_token'];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}
