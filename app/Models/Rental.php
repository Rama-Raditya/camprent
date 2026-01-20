<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'equipment_id',
        'start_date',
        'end_date',
        'return_date',
        'quantity',
        'total_price',
        'security_deposit',
        'fine',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'return_date' => 'date',
        'total_price' => 'decimal:2',
        'security_deposit' => 'decimal:2',
        'fine' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function calculateTotalPrice()
    {
        $days = $this->start_date->diffInDays($this->end_date) + 1;
        $this->total_price = $this->equipment->price_per_day * $days * $this->quantity;
        $this->save();
    }

    public function calculateFine()
    {
        if ($this->return_date && $this->return_date->gt($this->end_date)) {
            $daysLate = $this->return_date->diffInDays($this->end_date);
            $dailyFine = $this->equipment->price_per_day * 0.1; // 10% dari harga sewa per hari
            $this->fine = $dailyFine * $daysLate * $this->quantity;
            $this->save();
        }
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'paid']);
    }
}