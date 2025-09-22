@extends('layouts.dashboard')

@section('title', 'Profit & Loss Report')

@section('content')
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('reports.index') }}" 
               class="text-gray-500 hover:text-gray-700 transition duration-200">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Profit & Loss Report</h1>
                <p class="mt-1 text-sm text-gray-600">
                    {{ date('M d, Y', strtotime($startDate)) }} - {{ date('M d, Y', strtotime($endDate)) }}
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Date Range Filter -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <form method="GET" action="{{ route('reports.profit-loss') }}" class="flex flex-wrap items-end gap-4">
        <div>
            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
            <input type="date" 
                   id="start_date" 
                   name="start_date" 
                   value="{{ $startDate }}"
                   class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div>
            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
            <input type="date" 
                   id="end_date" 
                   name="end_date" 
                   value="{{ $endDate }}"
                   class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
        </div>
        <button type="submit" 
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            Update Report
        </button>
    </form>
</div>

<!-- Executive Summary -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Revenue -->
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
                <p class="text-sm font-medium text-gray-500">Total Revenue</p>
                <p class="text-2xl font-semibold text-gray-900">TSH {{ number_format($revenue['total']) }}</p>
                <p class="text-xs text-gray-500">{{ $revenue['invoice_count'] }} invoices</p>
            </div>
        </div>
    </div>

    <!-- Gross Profit -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Gross Profit</p>
                <p class="text-2xl font-semibold {{ $grossProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    TSH {{ number_format($grossProfit) }}
                </p>
                <p class="text-xs text-gray-500">{{ number_format($grossProfitMargin, 1) }}% margin</p>
            </div>
        </div>
    </div>

    <!-- Operating Expenses -->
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
                <p class="text-sm font-medium text-gray-500">Operating Expenses</p>
                <p class="text-2xl font-semibold text-gray-900">TSH {{ number_format($operatingExpenses['total']) }}</p>
            </div>
        </div>
    </div>

    <!-- Net Profit -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 {{ $netProfit >= 0 ? 'bg-green-100' : 'bg-red-100' }} rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 {{ $netProfit >= 0 ? 'text-green-600' : 'text-red-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Net {{ $netProfit >= 0 ? 'Profit' : 'Loss' }}</p>
                <p class="text-2xl font-semibold {{ $netProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    TSH {{ number_format($netProfit) }}
                </p>
                <p class="text-xs text-gray-500">{{ number_format($netProfitMargin, 1) }}% margin</p>
            </div>
        </div>
    </div>
</div>

<!-- Detailed P&L Statement -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-lg font-semibold text-gray-900 mb-6">Profit & Loss Statement</h2>
    
    <div class="space-y-6">
        <!-- Revenue Section -->
        <div>
            <h3 class="text-md font-medium text-gray-900 mb-3 flex items-center">
                <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
                REVENUE
            </h3>
            <div class="pl-7 space-y-2">
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-600">Total Sales Revenue</span>
                    <span class="font-medium text-green-600">TSH {{ number_format($revenue['total']) }}</span>
                </div>
                <div class="flex justify-between items-center text-sm text-gray-500">
                    <span>Collected: TSH {{ number_format($revenue['paid']) }}</span>
                    <span>Outstanding: TSH {{ number_format($revenue['outstanding']) }}</span>
                </div>
            </div>
        </div>

        <!-- Cost of Goods Sold -->
        <div>
            <h3 class="text-md font-medium text-gray-900 mb-3 flex items-center">
                <svg class="w-5 h-5 text-orange-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                COST OF GOODS SOLD
            </h3>
            <div class="pl-7 space-y-2">
                <div class="flex justify-between items-center py-1">
                    <span class="text-sm text-gray-600">Inventory Purchases</span>
                    <span class="font-medium text-gray-900">TSH {{ number_format($cogs['inventory_purchases']) }}</span>
                </div>
                <div class="flex justify-between items-center py-1">
                    <span class="text-sm text-gray-600">Direct Costs</span>
                    <span class="font-medium text-gray-900">TSH {{ number_format($cogs['direct_costs']) }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-t border-gray-200">
                    <span class="text-sm font-medium text-gray-900">Total COGS</span>
                    <span class="font-semibold text-red-600">TSH {{ number_format($cogs['total']) }}</span>
                </div>
            </div>
        </div>

        <!-- Gross Profit -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <div class="flex justify-between items-center">
                <span class="text-lg font-semibold text-gray-900">GROSS PROFIT</span>
                <span class="text-lg font-bold {{ $grossProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    TSH {{ number_format($grossProfit) }}
                </span>
            </div>
            <div class="text-sm text-gray-500 mt-1">
                Gross Profit Margin: {{ number_format($grossProfitMargin, 1) }}%
            </div>
        </div>

        <!-- Operating Expenses -->
        <div>
            <h3 class="text-md font-medium text-gray-900 mb-3 flex items-center">
                <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                OPERATING EXPENSES
            </h3>
            <div class="pl-7 space-y-2">
                @foreach($operatingExpenses['by_category'] as $category => $amount)
                <div class="flex justify-between items-center py-1">
                    <span class="text-sm text-gray-600">{{ $category }}</span>
                    <span class="font-medium text-gray-900">TSH {{ number_format($amount) }}</span>
                </div>
                @endforeach
                <div class="flex justify-between items-center py-2 border-t border-gray-200">
                    <span class="text-sm font-medium text-gray-900">Total Operating Expenses</span>
                    <span class="font-semibold text-red-600">TSH {{ number_format($operatingExpenses['total']) }}</span>
                </div>
            </div>
        </div>

        <!-- Net Profit -->
        <div class="bg-{{ $netProfit >= 0 ? 'green' : 'red' }}-50 p-4 rounded-lg border border-{{ $netProfit >= 0 ? 'green' : 'red' }}-200">
            <div class="flex justify-between items-center">
                <span class="text-xl font-bold text-gray-900">NET {{ $netProfit >= 0 ? 'PROFIT' : 'LOSS' }}</span>
                <span class="text-xl font-bold {{ $netProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    TSH {{ number_format($netProfit) }}
                </span>
            </div>
            <div class="text-sm text-gray-600 mt-1">
                Net Profit Margin: {{ number_format($netProfitMargin, 1) }}%
            </div>
        </div>
    </div>
</div>

<!-- Business Insights -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Revenue Analysis -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Revenue Analysis</h3>
        
        <!-- Top Products by Revenue -->
        @if(count($revenue['by_product']) > 0)
        <div class="mb-6">
            <h4 class="text-md font-medium text-gray-700 mb-3">Top Products by Revenue</h4>
            <div class="space-y-2">
                @foreach(array_slice($revenue['by_product'], 0, 5, true) as $product => $data)
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                    <div>
                        <span class="text-sm font-medium text-gray-900">{{ $product }}</span>
                        <span class="text-xs text-gray-500 ml-2">({{ $data['quantity'] }} units)</span>
                    </div>
                    <span class="text-sm font-medium text-green-600">TSH {{ number_format($data['revenue']) }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Top Clients by Revenue -->
        @if(count($revenue['by_client']) > 0)
        <div>
            <h4 class="text-md font-medium text-gray-700 mb-3">Top Clients by Revenue</h4>
            <div class="space-y-2">
                @foreach(array_slice($revenue['by_client'], 0, 5, true) as $client => $amount)
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                    <span class="text-sm font-medium text-gray-900">{{ $client }}</span>
                    <span class="text-sm font-medium text-green-600">TSH {{ number_format($amount) }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Key Metrics -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Key Business Metrics</h3>
        
        <div class="space-y-4">
            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                <span class="text-sm text-gray-600">Total Orders</span>
                <span class="font-medium text-gray-900">{{ $metrics['total_orders'] }}</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                <span class="text-sm text-gray-600">Completed Orders</span>
                <span class="font-medium text-gray-900">{{ $metrics['completed_orders'] }}</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                <span class="text-sm text-gray-600">Average Order Value</span>
                <span class="font-medium text-gray-900">TSH {{ number_format($metrics['average_order_value']) }}</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                <span class="text-sm text-gray-600">New Customers</span>
                <span class="font-medium text-gray-900">{{ $metrics['customer_acquisition'] }}</span>
            </div>
            <div class="flex justify-between items-center py-2">
                <span class="text-sm text-gray-600">Payment Collection Rate</span>
                <span class="font-medium {{ $metrics['payment_collection_rate'] >= 80 ? 'text-green-600' : 'text-red-600' }}">
                    {{ number_format($metrics['payment_collection_rate'], 1) }}%
                </span>
            </div>
        </div>
    </div>
</div>
@endsection
