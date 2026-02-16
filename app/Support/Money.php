<?php

namespace App\Support;

class Money
{
    /**
     * Format amount with Moroccan Dirham currency symbol.
     *
     * @param float|int $amount
     * @param int $decimals
     * @return string
     */
    public static function formatMad($amount, int $decimals = 2): string
    {
        return number_format((float) $amount, $decimals, '.', ' ') . ' MAD';
    }
}
