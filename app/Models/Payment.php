<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'rental_id', 'amount', 'method', 'proof_image', 'status', 'notes', 'verified_at'
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }
}
