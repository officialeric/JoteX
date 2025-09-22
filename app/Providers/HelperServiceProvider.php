<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Helpers\CurrencyHelper;

class HelperServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register global helper functions
        if (!function_exists('formatTSH')) {
            function formatTSH($amount, $decimals = 0) {
                return CurrencyHelper::formatTSH($amount, $decimals);
            }
        }

        if (!function_exists('currencySymbol')) {
            function currencySymbol() {
                return CurrencyHelper::symbol();
            }
        }
    }
}
