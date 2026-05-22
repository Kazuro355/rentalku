<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderApplication extends Model
{
    protected $fillable = [
        'user_id',
        'store_name',
        'store_description',
        'experience',
        'terms',
        'status',
        'admin_notes',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
