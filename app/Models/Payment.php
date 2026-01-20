<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_id',
        'payment_type',
        'amount',
        'payment_method',
        'transaction_id',
        'status',
        'payment_details',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_details' => 'array',
        'paid_at' => 'datetime',
    ];

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    public function markAsPaid()
    {
        $this->status = 'success';
        $this->paid_at = now();
        $this->save();

        // Update rental status based on payment type
        $rental = $this->rental;
        
        if ($this->payment_type === 'payment') {
            $rental->status = 'paid';
        } elseif ($this->payment_type === 'deposit') {
            if ($rental->status === 'paid') {
                $rental->status = 'ready_for_pickup';
            }
        } elseif ($this->payment_type === 'fine') {
            $rental->status = 'completed';
        }
        
        $rental->save();
    }
}