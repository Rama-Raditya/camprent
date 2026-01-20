<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model
{
    use HasFactory;

    protected $table = 'equipments'; // Tambahkan baris ini

    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'description',
        'price_per_day',
        'stock',
        'image',
        'is_available',
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
        'is_available' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function getAvailableStock($startDate, $endDate): int
    {
        $rentedStock = Rental::where('equipment_id', $this->id)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($query) use ($startDate, $endDate) {
                        $query->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
            })
            ->whereIn('status', ['paid', 'ready_for_pickup', 'on_rent'])
            ->sum('quantity');

        return max(0, $this->stock - $rentedStock);
    }

    public function isAvailableForDates($startDate, $endDate, $quantity = 1): bool
    {
        return $this->getAvailableStock($startDate, $endDate) >= $quantity;
    }
}