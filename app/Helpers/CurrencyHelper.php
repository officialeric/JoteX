<?php

namespace App\Helpers;

class CurrencyHelper
{
    /**
     * Format amount as Tanzanian Shillings
     */
    public static function formatTSH($amount, $decimals = 0)
    {
        return 'TSH ' . number_format($amount, $decimals, '.', ',');
    }

    /**
     * Get currency symbol
     */
    public static function symbol()
    {
        return 'TSH';
    }

    /**
     * Format for JavaScript display
     */
    public static function formatForJS($amount)
    {
        return number_format($amount, 0, '.', ',');
    }
}
