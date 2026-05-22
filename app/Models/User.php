<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'address', 'nik', 'role',
        'store_name', 'store_description'
    ];

    protected $hidden = ['password', 'remember_token'];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function providerApplications()
    {
        return $this->hasMany(ProviderApplication::class);
    }

    public function items()
    {
        return $this->hasMany(Item::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isProvider()
    {
        return $this->role === 'provider';
    }
}
