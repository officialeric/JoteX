<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfitLoss extends Model
{
    // This model doesn't need a table, it's just for calculations
    
    /**
     * Calculate total commission from orders within date range.
     */
    public static function getTotalCommission($startDate = null, $endDate = null)
    {
        $query = Order::where('status', 'complete');
        
        if ($startDate) {
            $query->whereDate('completed_at', '>=', $startDate);
        }
        
        if ($endDate) {
            $query->whereDate('completed_at', '<=', $endDate);
        }
        
        return $query->sum('total_commission');
    }
    
    /**
     * Calculate total discount given to clients within date range.
     */
    public static function getTotalDiscount($startDate = null, $endDate = null)
    {
        $query = Order::where('status', 'complete');
        
        if ($startDate) {
            $query->whereDate('completed_at', '>=', $startDate);
        }
        
        if ($endDate) {
            $query->whereDate('completed_at', '<=', $endDate);
        }
        
        return $query->sum('discount');
    }
    
    /**
     * Calculate total expenses within date range.
     */
    public static function getTotalExpenses($startDate = null, $endDate = null)
    {
        $query = Expense::query();
        
        if ($startDate) {
            $query->whereDate('expense_date', '>=', $startDate);
        }
        
        if ($endDate) {
            $query->whereDate('expense_date', '<=', $endDate);
        }
        
        return $query->sum('amount');
    }
    
    /**
     * Calculate net profit: (total commission + total discount) - total expenses
     */
    public static function getNetProfit($startDate = null, $endDate = null)
    {
        $totalCommission = self::getTotalCommission($startDate, $endDate);
        $totalDiscount = self::getTotalDiscount($startDate, $endDate);
        $totalExpenses = self::getTotalExpenses($startDate, $endDate);
        
        return ($totalCommission + $totalDiscount) - $totalExpenses;
    }
    
    /**
     * Get detailed profit and loss report.
     */
    public static function getDetailedReport($startDate = null, $endDate = null)
    {
        return [
            'total_commission' => self::getTotalCommission($startDate, $endDate),
            'total_discount' => self::getTotalDiscount($startDate, $endDate),
            'total_expenses' => self::getTotalExpenses($startDate, $endDate),
            'net_profit' => self::getNetProfit($startDate, $endDate),
            'gross_income' => self::getTotalCommission($startDate, $endDate) + self::getTotalDiscount($startDate, $endDate),
        ];
    }
}
