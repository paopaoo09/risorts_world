<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;

final class ReservationTotal
{
    private const MAXIMUM = 99_999_999.99;

    public static function assertFits(float $total, string $field): void
    {
        if (is_finite($total) && round($total, 2) <= self::MAXIMUM) {
            return;
        }

        throw ValidationException::withMessages([
            $field => 'The calculated reservation total is too high to save. Please choose a shorter stay or fewer add-ons.',
        ]);
    }
}
