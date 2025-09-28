<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Product;
use App\Models\Client;
use App\Models\AccountsPayable;
use App\Models\InventoryPurchase;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportsController extends Controller
{
    /**
     * Display reports dashboard
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Display profit and loss report
     */
    public function profitLoss(Request $request)
    {
        // Get date range from request or default to current month
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Convert to Carbon instances for calculations
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        // REVENUE CALCULATIONS (Commission + Discounts)
        $revenue = $this->calculateRevenue($start, $end);
        
        // OPERATING EXPENSES
        $operatingExpenses = $this->calculateOperatingExpenses($start, $end);

        // NET PROFIT/LOSS (Revenue - Operating Expenses, no COGS for middleman business)
        $netProfit = $revenue['total'] - $operatingExpenses['total'];
        $netProfitMargin = $revenue['total'] > 0 ? ($netProfit / $revenue['total']) * 100 : 0;

        // ADDITIONAL METRICS
        $metrics = $this->calculateAdditionalMetrics($start, $end);

        return view('reports.profit-loss', compact(
            'startDate',
            'endDate',
            'revenue',
            'operatingExpenses',
            'netProfit',
            'netProfitMargin',
            'metrics'
        ));
    }

    /**
     * Calculate revenue breakdown
     */
    private function calculateRevenue($start, $end)
    {
        // Get all invoices in the date range
        $invoices = Invoice::whereBetween('invoice_date', [$start, $end])
            ->with(['order.supplier'])
            ->get();

        $revenue = [
            'total' => 0,
            'paid' => 0,
            'outstanding' => 0,
            'commission' => 0,  // Track commission separately
            'discounts' => 0,   // Track discounts separately
            'by_product' => [],
            'by_client' => [],
            'invoice_count' => $invoices->count(),
            'details' => []
        ];

        foreach ($invoices as $invoice) {
            // For middleman business, revenue is only commission + discount (not total sales)
            // Get commission from the order directly to ensure accuracy
            $commission = $invoice->order->total_commission ?? 0;
            $discount = $invoice->order->discount ?? 0;
            $invoiceRevenue = $commission + $discount;
            
            // Add to totals
            $revenue['total'] += $invoiceRevenue;
            $revenue['commission'] += $commission;  // Track commission
            $revenue['discounts'] += $discount;     // Track discount
            $revenue['paid'] += ($invoice->payment_status == 'paid') ? $invoiceRevenue : 0;
            $revenue['outstanding'] += ($invoice->payment_status != 'paid') ? $invoiceRevenue : 0;

            // Revenue by item (replacing product-based system)
            $itemName = $invoice->order->item_name ?? 'Unknown Item';
            if (!isset($revenue['by_product'][$itemName])) {
                $revenue['by_product'][$itemName] = [
                    'quantity' => 0,
                    'revenue' => 0
                ];
            }
            $revenue['by_product'][$itemName]['quantity'] += $invoice->order->total_quantity ?? 0;
            $revenue['by_product'][$itemName]['revenue'] += $invoiceRevenue;

            // Revenue by client
            $clientName = $invoice->order->client->name ?? 'Unknown Client';
            if (!isset($revenue['by_client'][$clientName])) {
                $revenue['by_client'][$clientName] = 0;
            }
            $revenue['by_client'][$clientName] += $invoiceRevenue;

            $revenue['details'][] = [
                'invoice_number' => $invoice->invoice_number,
                'client' => $clientName,
                'date' => $invoice->invoice_date,
                'amount' => $invoice->total_amount,
                'status' => $invoice->payment_status
            ];
        }

        // Sort by revenue
        arsort($revenue['by_product']);
        arsort($revenue['by_client']);

        return $revenue;
    }

    /**
     * Calculate Cost of Goods Sold
     */
    private function calculateCOGS($start, $end)
    {
        $cogs = [
            'total' => 0,
            'inventory_purchases' => 0,
            'direct_costs' => 0,
            'by_product' => [],
            'details' => []
        ];

        // Get inventory purchases in the period
        $inventoryPurchases = InventoryPurchase::whereBetween('purchase_date', [$start, $end])
            ->with(['product', 'supplier'])
            ->get();

        foreach ($inventoryPurchases as $purchase) {
            $cogs['inventory_purchases'] += $purchase->total_cost;
            $cogs['total'] += $purchase->total_cost;

            $productName = $purchase->product->name;
            if (!isset($cogs['by_product'][$productName])) {
                $cogs['by_product'][$productName] = 0;
            }
            $cogs['by_product'][$productName] += $purchase->total_cost;

            $cogs['details'][] = [
                'type' => 'Inventory Purchase',
                'description' => $purchase->product->name,
                'supplier' => $purchase->supplier->name,
                'date' => $purchase->purchase_date,
                'amount' => $purchase->total_cost
            ];
        }

        // Get direct cost expenses (expenses related to production/delivery)
        $directCostExpenses = Expense::whereBetween('date', [$start, $end])
            ->whereIn('category', ['production', 'delivery', 'materials'])
            ->get();

        foreach ($directCostExpenses as $expense) {
            $cogs['direct_costs'] += $expense->amount;
            $cogs['total'] += $expense->amount;

            $cogs['details'][] = [
                'type' => 'Direct Cost',
                'description' => $expense->description,
                'category' => $expense->category,
                'date' => $expense->date,
                'amount' => $expense->amount
            ];
        }

        arsort($cogs['by_product']);

        return $cogs;
    }

    /**
     * Calculate operating expenses
     */
    private function calculateOperatingExpenses($start, $end)
    {
        $expenses = [
            'total' => 0,
            'by_category' => [],
            'details' => []
        ];

        // Get all operating expenses (excluding direct costs already counted in COGS)
        $operatingExpenses = Expense::whereBetween('date', [$start, $end])
            ->whereNotIn('category', ['production', 'delivery', 'materials'])
            ->get();

        foreach ($operatingExpenses as $expense) {
            $expenses['total'] += $expense->amount;

            // Group by category
            $category = ucwords($expense->category);
            if (!isset($expenses['by_category'][$category])) {
                $expenses['by_category'][$category] = 0;
            }
            $expenses['by_category'][$category] += $expense->amount;

            $expenses['details'][] = [
                'description' => $expense->description,
                'category' => $category,
                'date' => $expense->date,
                'amount' => $expense->amount
            ];
        }

        // Add accounts payable that were paid in this period
        $paidPayables = AccountsPayable::whereHas('payments', function($query) use ($start, $end) {
            $query->whereBetween('payment_date', [$start, $end]);
        })->with(['payments' => function($query) use ($start, $end) {
            $query->whereBetween('payment_date', [$start, $end]);
        }, 'supplier'])->get();

        foreach ($paidPayables as $payable) {
            foreach ($payable->payments as $payment) {
                $expenses['total'] += $payment->amount;

                $category = 'Supplier Payments';
                if (!isset($expenses['by_category'][$category])) {
                    $expenses['by_category'][$category] = 0;
                }
                $expenses['by_category'][$category] += $payment->amount;

                $expenses['details'][] = [
                    'description' => $payable->description . ' - ' . $payable->supplier->name,
                    'category' => $category,
                    'date' => $payment->payment_date,
                    'amount' => $payment->amount
                ];
            }
        }

        arsort($expenses['by_category']);

        return $expenses;
    }

    /**
     * Calculate additional business metrics
     */
    private function calculateAdditionalMetrics($start, $end)
    {
        return [
            'total_orders' => Order::whereBetween('created_at', [$start, $end])->count(),
            'completed_orders' => Order::whereBetween('created_at', [$start, $end])
                ->where('status', 'complete')->count(),
            'average_order_value' => $this->calculateAverageOrderValue($start, $end),
            'top_selling_products' => $this->getTopSellingProducts($start, $end),
            'customer_acquisition' => $this->getNewCustomers($start, $end),
            'payment_collection_rate' => $this->calculatePaymentCollectionRate($start, $end)
        ];
    }

    /**
     * Calculate average order value (based on commission + discount earned)
     */
    private function calculateAverageOrderValue($start, $end)
    {
        $orders = Order::whereBetween('created_at', [$start, $end])
            ->where('status', 'complete')
            ->get();

        if ($orders->count() === 0) {
            return 0;
        }

        $totalValue = $orders->sum(function($order) {
            return ($order->total_commission ?? 0) + ($order->discount ?? 0);
        });

        return $totalValue / $orders->count();
    }

    /**
     * Get top selling items (by commission earned) in period
     */
    private function getTopSellingProducts($start, $end)
    {
        return DB::table('orders')
            ->whereBetween('orders.created_at', [$start, $end])
            ->where('orders.status', 'complete')
            ->select('orders.item_name as name',
                     DB::raw('SUM(orders.total_quantity) as total_quantity'),
                     DB::raw('SUM(orders.total_commission + COALESCE(orders.discount, 0)) as total_revenue'))
            ->groupBy('orders.item_name')
            ->orderBy('total_revenue', 'desc')
            ->limit(5)
            ->get();
    }

    /**
     * Calculate payment collection rate (percentage of invoiced amount collected)
     */
    private function calculatePaymentCollectionRate($start, $end)
    {
        $invoices = Invoice::whereBetween('invoice_date', [$start, $end])->get();

        if ($invoices->count() === 0) {
            return 0;
        }

        $totalInvoiced = $invoices->sum('total_amount');
        $totalCollected = $invoices->sum('paid_amount');

        return $totalInvoiced > 0 ? ($totalCollected / $totalInvoiced) * 100 : 0;
    }

    /**
     * Get new customers acquired in period
     */
    private function getNewCustomers($start, $end)
    {
        return Client::whereBetween('created_at', [$start, $end])->count();
    }
}
