<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = [
        'user_id', 'item_id', 'rental_code', 'quantity',
        'start_date', 'end_date', 'duration_days', 'total_price',
        'notes', 'status', 'provider_status', 'provider_notes',
        'provider_approved_at', 'delivery_status', 'delivery_estimate_days',
        'delivery_notes', 'shipped_at', 'return_proof_image', 'return_notes',
        'provider_return_notes', 'return_submitted_at', 'provider_return_confirmed_at',
        'admin_notes', 'approved_at', 'returned_at'
    ];

    protected $casts = [
        'start_date'  => 'date',
        'end_date'    => 'date',
        'approved_at' => 'datetime',
        'provider_approved_at' => 'datetime',
        'shipped_at' => 'datetime',
        'return_submitted_at' => 'datetime',
        'provider_return_confirmed_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending'   => '<span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>',
            'approved'  => '<span class="badge bg-info">Disetujui</span>',
            'active'    => '<span class="badge bg-success">Sedang Dipinjam</span>',
            'returned'  => '<span class="badge bg-secondary">Dikembalikan</span>',
            'rejected'  => '<span class="badge bg-danger">Ditolak</span>',
            'cancelled' => '<span class="badge bg-dark">Dibatalkan</span>',
            default     => '<span class="badge bg-light">-</span>',
        };
    }

    public static function generateCode()
    {
        return 'RNT-' . strtoupper(uniqid());
    }
}
