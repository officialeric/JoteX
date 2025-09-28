@extends('layouts.dashboard')

@section('title', 'Reports Dashboard')

@section('content')
<div class="mb-8">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900">Reports Dashboard</h1>
        <p class="mt-1 text-sm text-gray-600">Comprehensive business analytics and financial reports</p>
    </div>
</div>

<!-- Quick Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- This Month Revenue -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">This Month Revenue</p>
                <p class="text-2xl font-semibold text-gray-900">
                    @php
                        // Calculate monthly revenue from invoices (not just completed orders)
                        $monthlyRevenue = 0;
                        $monthlyInvoices = \App\Models\Invoice::with('order')
                            ->whereBetween('invoice_date', [now()->startOfMonth(), now()->endOfMonth()])
                            ->get();
                        foreach ($monthlyInvoices as $invoice) {
                            $orderCommission = $invoice->order->total_commission ?? 0;
                            $orderDiscount = $invoice->order->discount ?? 0;
                            $monthlyRevenue += $orderCommission + $orderDiscount;
                        }
                    @endphp
                    TSH {{ number_format($monthlyRevenue) }}
                </p>
            </div>
        </div>
    </div>

    <!-- This Month Expenses -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">This Month Expenses</p>
                <p class="text-2xl font-semibold text-gray-900">
                    TSH {{ number_format(\App\Models\Expense::whereBetween('date', [now()->startOfMonth(), now()->endOfMonth()])->sum('amount')) }}
                </p>
            </div>
        </div>
    </div>

    <!-- Net Profit -->
    @php
        // Calculate monthly revenue from invoices (not just completed orders)
        $thisMonthRevenue = 0;
        $monthlyInvoices = \App\Models\Invoice::with('order')
            ->whereBetween('invoice_date', [now()->startOfMonth(), now()->endOfMonth()])
            ->get();
        foreach ($monthlyInvoices as $invoice) {
            $orderCommission = $invoice->order->total_commission ?? 0;
            $orderDiscount = $invoice->order->discount ?? 0;
            $thisMonthRevenue += $orderCommission + $orderDiscount;
        }
        $thisMonthExpenses = \App\Models\Expense::whereBetween('date', [now()->startOfMonth(), now()->endOfMonth()])->sum('amount');
        $netProfit = $thisMonthRevenue - $thisMonthExpenses;
    @endphp
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 {{ $netProfit >= 0 ? 'bg-blue-100' : 'bg-red-100' }} rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 {{ $netProfit >= 0 ? 'text-blue-600' : 'text-red-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Net Profit (This Month)</p>
                <p class="text-2xl font-semibold {{ $netProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    TSH {{ number_format($netProfit) }}
                </p>
            </div>
        </div>
    </div>

    <!-- Outstanding Receivables -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Outstanding Receivables</p>
                <p class="text-2xl font-semibold text-gray-900">
                    TSH {{ number_format(\App\Models\Invoice::sum('outstanding_amount')) }}
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Available Reports -->
<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-lg font-semibold text-gray-900 mb-6">Available Reports</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Profit & Loss Report -->
        <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition duration-200">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <h3 class="ml-3 text-lg font-medium text-gray-900">Profit & Loss</h3>
            </div>
            <p class="text-sm text-gray-600 mb-4">
                Comprehensive profit and loss analysis with revenue breakdown, cost of goods sold, operating expenses, and net profit calculations.
            </p>
            <div class="space-y-2 text-sm text-gray-500 mb-4">
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Revenue by product & client
                </div>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Cost of goods sold analysis
                </div>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Operating expenses breakdown
                </div>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Profit margins & trends
                </div>
            </div>
            <a href="{{ route('reports.profit-loss') }}" 
               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-200">
                View Report
                <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <!-- Sales Report (Coming Soon) -->
        {{-- <div class="border border-gray-200 rounded-lg p-6 opacity-75">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="ml-3 text-lg font-medium text-gray-900">Sales Report</h3>
            </div>
            <p class="text-sm text-gray-600 mb-4">
                Detailed sales analysis including product performance, customer trends, and sales team metrics.
            </p>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                Coming Soon
            </span>
        </div> --}}

        <!-- Inventory Report (Coming Soon) -->
        {{-- <div class="border border-gray-200 rounded-lg p-6 opacity-75">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <h3 class="ml-3 text-lg font-medium text-gray-900">Inventory Report</h3>
            </div>
            <p class="text-sm text-gray-600 mb-4">
                Stock levels, inventory turnover, reorder points, and inventory valuation reports.
            </p>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                Coming Soon
            </span>
        </div> --}}
    </div>
</div>
@endsection
