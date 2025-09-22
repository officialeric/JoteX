<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Product;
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
        $totalProducts = Product::count();
        $totalSuppliers = Supplier::count();

        // Order statistics
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $completedOrders = Order::where('status', 'complete')->count();

        // Financial statistics
        $totalRevenue = Invoice::sum('total_amount');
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

        // Monthly statistics
        $currentMonth = Carbon::now()->startOfMonth();
        $monthlyRevenue = Invoice::where('invoice_date', '>=', $currentMonth)->sum('total_amount');
        $monthlyExpenses = Expense::where('date', '>=', $currentMonth)->sum('amount');
        $monthlyOrders = Order::where('created_at', '>=', $currentMonth)->count();

        // Calculate net profit (simplified)
        $grossIncome = $totalRevenue;
        $netProfit = $grossIncome - $totalExpenses;

        return view('dashboard.index', compact(
            'totalClients',
            'totalProducts',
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
