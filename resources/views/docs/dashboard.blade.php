@extends('layouts.dashboard')

@section('title', 'Dashboard - Documentation')

@section('content')
<div class="mb-8">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-4">
            <li><a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-500">Documentation</a></li>
            <li><svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg></li>
            <li><span class="text-gray-500">Dashboard</span></li>
        </ol>
    </nav>
    <h1 class="text-3xl font-bold text-gray-900 mt-4">Dashboard Overview</h1>
    <p class="mt-2 text-lg text-gray-600">Understanding your business dashboard and key metrics</p>
</div>

<!-- Dashboard Purpose -->
<div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
    <h2 class="text-xl font-semibold text-blue-900 mb-4">What is the Dashboard?</h2>
    <p class="text-blue-800 mb-4">The dashboard is your business command center. It provides a real-time overview of your business performance, key metrics, and quick access to important functions.</p>
    <div class="bg-blue-100 rounded-lg p-4">
        <p class="text-blue-900 font-medium">💡 The dashboard updates automatically as you add orders, record payments, and manage expenses.</p>
    </div>
</div>

<!-- Key Metrics Section -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Key Business Metrics</h2>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Financial Metrics -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Financial Overview</h3>
            <div class="space-y-4">
                <div class="border-l-4 border-green-500 pl-4">
                    <h4 class="font-semibold text-gray-900">Total Revenue</h4>
                    <p class="text-gray-600 text-sm">Sum of all completed invoices</p>
                    <p class="text-green-600 font-mono">TSH 5,250,000</p>
                </div>
                
                <div class="border-l-4 border-yellow-500 pl-4">
                    <h4 class="font-semibold text-gray-900">Outstanding Receivables</h4>
                    <p class="text-gray-600 text-sm">Money owed by clients</p>
                    <p class="text-yellow-600 font-mono">TSH 850,000</p>
                </div>
                
                <div class="border-l-4 border-blue-500 pl-4">
                    <h4 class="font-semibold text-gray-900">Total Orders</h4>
                    <p class="text-gray-600 text-sm">All orders in the system</p>
                    <p class="text-blue-600 font-mono">127</p>
                </div>
                
                <div class="border-l-4 border-purple-500 pl-4">
                    <h4 class="font-semibold text-gray-900">Net Profit</h4>
                    <p class="text-gray-600 text-sm">Revenue minus expenses</p>
                    <p class="text-purple-600 font-mono">TSH 3,180,000</p>
                </div>
            </div>
        </div>
        
        <!-- Order Status -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Status Breakdown</h3>
            <div class="space-y-4">
                <div class="border-l-4 border-yellow-500 pl-4">
                    <h4 class="font-semibold text-gray-900">Pending Orders</h4>
                    <p class="text-gray-600 text-sm">Orders waiting to be processed</p>
                    <p class="text-yellow-600 font-mono">8</p>
                </div>
                
                <div class="border-l-4 border-blue-500 pl-4">
                    <h4 class="font-semibold text-gray-900">Processing Orders</h4>
                    <p class="text-gray-600 text-sm">Orders currently being fulfilled</p>
                    <p class="text-blue-600 font-mono">12</p>
                </div>
                
                <div class="border-l-4 border-green-500 pl-4">
                    <h4 class="font-semibold text-gray-900">Completed Orders</h4>
                    <p class="text-gray-600 text-sm">Orders finished and invoiced</p>
                    <p class="text-green-600 font-mono">107</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Business Overview Cards -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Business Overview</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="text-center p-4 bg-purple-50 rounded-lg">
            <h4 class="font-semibold text-gray-900">Total Clients</h4>
            <p class="text-2xl font-bold text-purple-600">45</p>
            <p class="text-sm text-gray-600">Active customers</p>
        </div>
        
        <div class="text-center p-4 bg-indigo-50 rounded-lg">
            <h4 class="font-semibold text-gray-900">Total Products</h4>
            <p class="text-2xl font-bold text-indigo-600">89</p>
            <p class="text-sm text-gray-600">Items in catalog</p>
        </div>
        
        <div class="text-center p-4 bg-pink-50 rounded-lg">
            <h4 class="font-semibold text-gray-900">Total Suppliers</h4>
            <p class="text-2xl font-bold text-pink-600">12</p>
            <p class="text-sm text-gray-600">Business partners</p>
        </div>
        
        <div class="text-center p-4 bg-red-50 rounded-lg">
            <h4 class="font-semibold text-gray-900">Outstanding Payables</h4>
            <p class="text-2xl font-bold text-red-600">TSH 420,000</p>
            <p class="text-sm text-gray-600">Money owed to suppliers</p>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Recent Activity</h2>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Orders</h3>
            <p class="text-gray-600 mb-4">Shows the 5 most recent orders with their status and client information.</p>
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium">John Mwangi</p>
                            <p class="text-sm text-gray-500">Sep 18, 2025</p>
                        </div>
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Complete</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium">Sarah Kimani</p>
                            <p class="text-sm text-gray-500">Sep 17, 2025</p>
                        </div>
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">Processing</span>
                    </div>
                </div>
                <a href="#" class="text-blue-600 hover:text-blue-800 text-sm mt-3 inline-block">View all orders →</a>
            </div>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <p class="text-gray-600 mb-4">Shortcuts to common tasks you perform regularly.</p>
            <div class="grid grid-cols-2 gap-3">
                <button class="p-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">New Order</button>
                <button class="p-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">Add Client</button>
                <button class="p-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">Add Product</button>
                <button class="p-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">Add Expense</button>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Summary -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">This Month's Summary</h2>
    <p class="text-gray-600 mb-6">Performance metrics for the current month (automatically calculated).</p>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="text-center p-6 bg-green-50 rounded-lg">
            <h4 class="font-semibold text-gray-900 mb-2">Monthly Revenue</h4>
            <p class="text-3xl font-bold text-green-600">TSH 1,250,000</p>
            <p class="text-sm text-gray-600 mt-2">From completed orders this month</p>
        </div>
        
        <div class="text-center p-6 bg-red-50 rounded-lg">
            <h4 class="font-semibold text-gray-900 mb-2">Monthly Expenses</h4>
            <p class="text-3xl font-bold text-red-600">TSH 380,000</p>
            <p class="text-sm text-gray-600 mt-2">Business expenses this month</p>
        </div>
        
        <div class="text-center p-6 bg-blue-50 rounded-lg">
            <h4 class="font-semibold text-gray-900 mb-2">Monthly Orders</h4>
            <p class="text-3xl font-bold text-blue-600">23</p>
            <p class="text-sm text-gray-600 mt-2">Orders created this month</p>
        </div>
    </div>
</div>

<!-- How Calculations Work -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">How Dashboard Calculations Work</h2>
    
    <div class="space-y-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Revenue Calculation</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-700 mb-2"><strong>Total Revenue</strong> = Sum of all invoice total amounts</p>
                <p class="text-sm text-gray-600">Only includes invoices from completed orders</p>
            </div>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Outstanding Receivables</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-700 mb-2"><strong>Outstanding Receivables</strong> = Sum of unpaid invoice amounts</p>
                <p class="text-sm text-gray-600">Includes partial payments (invoice total - paid amount)</p>
            </div>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Net Profit</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-700 mb-2"><strong>Net Profit</strong> = Total Revenue - Total Expenses</p>
                <p class="text-sm text-gray-600">Simple calculation: all income minus all recorded expenses</p>
            </div>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Monthly Calculations</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-700 mb-2">Monthly figures are filtered by date:</p>
                <ul class="text-sm text-gray-600 list-disc list-inside space-y-1">
                    <li><strong>Monthly Revenue:</strong> Invoices created this month</li>
                    <li><strong>Monthly Expenses:</strong> Expenses with dates in current month</li>
                    <li><strong>Monthly Orders:</strong> Orders created this month</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Dashboard Tips -->
<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
    <h2 class="text-xl font-semibold text-yellow-900 mb-4">Dashboard Tips</h2>
    <div class="space-y-3 text-yellow-800">
        <p>• <strong>Real-time Updates:</strong> All numbers update automatically as you work</p>
        <p>• <strong>Quick Actions:</strong> Use the quick action buttons for common tasks</p>
        <p>• <strong>Mobile Friendly:</strong> Dashboard works perfectly on mobile devices</p>
        <p>• <strong>Color Coding:</strong> Green = good, Yellow = attention needed, Red = urgent</p>
        <p>• <strong>Click Through:</strong> Most metrics are clickable to view details</p>
    </div>
</div>
@endsection
