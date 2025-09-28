<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\Expense;
use App\Models\AccountsPayable;
use App\Models\Supplier;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Show the dashboard.
     */
    public function index()
    {
        // Basic counts
        $totalClients = Client::count();
        $totalItems = Order::distinct('item_name')->count('item_name'); // Count distinct items ordered
        $totalSuppliers = Supplier::count();

        // Order statistics
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $completedOrders = Order::where('status', 'complete')->count();

        // Financial statistics - Middleman model: Revenue = Commission + Discounts from invoiced orders
        $totalRevenue = 0;
        $totalCommission = 0;
        $totalDiscounts = 0;
        
        // Calculate revenue from invoices (not just completed orders) for middleman business
        $invoices = Invoice::with('order')->get();
        foreach ($invoices as $invoice) {
            $orderCommission = $invoice->order->total_commission ?? 0;
            $orderDiscount = $invoice->order->discount ?? 0;
            $totalCommission += $orderCommission;
            $totalDiscounts += $orderDiscount;
        }
        $totalRevenue = $totalCommission + $totalDiscounts;
        
        $totalOutstandingReceivables = Invoice::where('payment_status', '!=', 'paid')->sum('outstanding_amount');
        $totalPaidInvoices = Invoice::where('payment_status', 'paid')->sum('total_amount');

        $totalExpenses = Expense::sum('amount');
        $totalPayables = AccountsPayable::sum('outstanding_amount');

        // Recent activity
        $recentOrders = Order::with(['client'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentInvoices = Invoice::with(['order.client'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Monthly statistics - Middleman model: Revenue = Commission + Discounts from invoiced orders
        $currentMonth = Carbon::now()->startOfMonth();
        $monthlyRevenue = 0;
        $monthlyCommission = 0;
        $monthlyDiscounts = 0;
        
        // Calculate monthly revenue from invoices created this month
        $monthlyInvoices = Invoice::with('order')
            ->whereBetween('invoice_date', [$currentMonth, Carbon::now()->endOfMonth()])
            ->get();
        
        foreach ($monthlyInvoices as $invoice) {
            $orderCommission = $invoice->order->total_commission ?? 0;
            $orderDiscount = $invoice->order->discount ?? 0;
            $monthlyCommission += $orderCommission;
            $monthlyDiscounts += $orderDiscount;
        }
        $monthlyRevenue = $monthlyCommission + $monthlyDiscounts;
        
        $monthlyExpenses = Expense::where('date', '>=', $currentMonth)->sum('amount');
        $monthlyOrders = Order::where('created_at', '>=', $currentMonth)->count();

        // Calculate net profit (Revenue - Expenses)
        $grossIncome = $totalRevenue;
        $netProfit = $grossIncome - $totalExpenses;

        return view('dashboard.index', compact(
            'totalClients',
            'totalItems',
            'totalSuppliers',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
            'totalRevenue',
            'totalOutstandingReceivables',
            'totalPaidInvoices',
            'totalExpenses',
            'totalPayables',
            'recentOrders',
            'recentInvoices',
            'monthlyRevenue',
            'monthlyExpenses',
            'monthlyOrders',
            'grossIncome',
            'netProfit'
        ));
    }
}
