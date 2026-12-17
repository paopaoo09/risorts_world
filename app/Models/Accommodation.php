<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Accommodation extends Model
{
    protected $primaryKey = 'accommodation_id';

    protected $fillable = [
        'accommodation_name', 
        'accommodation_type',
        'description', 
        'capacity', 
        'price_per_night', 
        'availability_status'
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'accommodation_id', 'accommodation_id');
    }

    public function scopeAvailableForStay(
        Builder $query,
        ?string $checkIn = null,
        ?string $checkOut = null,
        ?int $guests = null,
    ): Builder {
        return $query
            ->whereRaw('LOWER(accommodation_type) = ?', ['room'])
            ->whereRaw('LOWER(availability_status) = ?', ['available'])
            ->when($guests !== null, fn (Builder $query) => $query->where('capacity', '>=', $guests))
            ->when($checkIn && $checkOut, function (Builder $query) use ($checkIn, $checkOut) {
                $query->whereDoesntHave('reservations', function (Builder $query) use ($checkIn, $checkOut) {
                    $query->whereDate('check_in_date', '<', $checkOut)
                        ->whereDate('check_out_date', '>', $checkIn)
                        ->whereRaw('LOWER(reservation_status) NOT IN (?, ?, ?, ?)', [
                            'denied',
                            'declined',
                            'cancelled',
                            'canceled',
                        ]);
                });
            });
    }

    public function imagePath(): string
    {
        $name = mb_strtolower($this->accommodation_name);

        if (str_contains($name, 'family')) {
            return 'images/RFamily.jpg';
        }

        if (str_contains($name, 'deluxe')) {
            return 'images/RDeluxe.jpg';
        }

        if (str_contains($name, 'standard')) {
            return 'images/RStandard.jpg';
        }

        return 'images/RStandard.jpg';
    }
}
