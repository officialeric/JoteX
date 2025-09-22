@extends('layouts.dashboard')

@section('title', 'Cash Flow Management - Documentation')

@section('content')
<div class="mb-8">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-4">
            <li><a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-500">Documentation</a></li>
            <li><svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg></li>
            <li><span class="text-gray-500">Cash Flow Management</span></li>
        </ol>
    </nav>
    <h1 class="text-3xl font-bold text-gray-900 mt-4">Cash Flow Management</h1>
    <p class="mt-2 text-lg text-gray-600">Understanding and managing your business cash flow</p>
</div>

<!-- Overview -->
<div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
    <h2 class="text-xl font-semibold text-blue-900 mb-4">What is Cash Flow?</h2>
    <p class="text-blue-800 mb-4">Cash flow is the movement of money in and out of your business. It includes money coming in from clients (receivables) and money going out to suppliers and expenses (payables).</p>
    <div class="bg-blue-100 rounded-lg p-4">
        <p class="text-blue-900 font-medium">💡 Good cash flow management ensures you always have enough money to operate your business.</p>
    </div>
</div>

<!-- Cash Flow Components -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Cash Flow Components</h2>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Money Coming In -->
        <div class="bg-green-50 rounded-lg p-6">
            <div class="flex items-center mb-4">
                <div class="h-10 w-10 bg-green-500 rounded-lg flex items-center justify-center">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h3 class="ml-3 text-lg font-semibold text-green-900">Money Coming In</h3>
            </div>
            <ul class="space-y-2 text-green-800">
                <li>• Client payments on invoices</li>
                <li>• Commission fees earned</li>
                <li>• Discount margins</li>
                <li>• Bank charges recovered</li>
            </ul>
        </div>
        
        <!-- Money Going Out -->
        <div class="bg-red-50 rounded-lg p-6">
            <div class="flex items-center mb-4">
                <div class="h-10 w-10 bg-red-500 rounded-lg flex items-center justify-center">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                    </svg>
                </div>
                <h3 class="ml-3 text-lg font-semibold text-red-900">Money Going Out</h3>
            </div>
            <ul class="space-y-2 text-red-800">
                <li>• Payments to suppliers</li>
                <li>• Business expenses</li>
                <li>• Operating costs</li>
                <li>• Bank charges</li>
            </ul>
        </div>
        
        <!-- Outstanding -->
        <div class="bg-yellow-50 rounded-lg p-6">
            <div class="flex items-center mb-4">
                <div class="h-10 w-10 bg-yellow-500 rounded-lg flex items-center justify-center">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="ml-3 text-lg font-semibold text-yellow-900">Outstanding</h3>
            </div>
            <ul class="space-y-2 text-yellow-800">
                <li>• Money clients owe you</li>
                <li>• Money you owe suppliers</li>
                <li>• Pending payments</li>
                <li>• Future obligations</li>
            </ul>
        </div>
    </div>
</div>

<!-- Cash Flow Menu -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Cash Flow Menu</h2>
    <p class="text-gray-600 mb-6">The Cash Flow dropdown menu organizes all financial management features in one place.</p>
    
    <div class="space-y-6">
        <!-- Accounts Receivable -->
        <div class="border-l-4 border-green-500 pl-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Accounts Receivable</h3>
            <p class="text-gray-600 mb-3">Track money clients owe you from completed orders.</p>
            <div class="bg-green-50 rounded-lg p-4">
                <h4 class="font-semibold text-green-900 mb-2">Features:</h4>
                <ul class="text-green-800 space-y-1">
                    <li>• View all client outstanding balances</li>
                    <li>• See detailed client statements</li>
                    <li>• Record payments against invoices</li>
                    <li>• Track payment history</li>
                    <li>• Monitor overdue accounts</li>
                </ul>
            </div>
        </div>
        
        <!-- Accounts Payable -->
        <div class="border-l-4 border-red-500 pl-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Accounts Payable</h3>
            <p class="text-gray-600 mb-3">Manage money you owe to suppliers and vendors.</p>
            <div class="bg-red-50 rounded-lg p-4">
                <h4 class="font-semibold text-red-900 mb-2">Features:</h4>
                <ul class="text-red-800 space-y-1">
                    <li>• Create payable records for supplier debts</li>
                    <li>• Track due dates and payment terms</li>
                    <li>• Record payments to suppliers</li>
                    <li>• Monitor outstanding payables</li>
                    <li>• Filter by supplier and status</li>
                </ul>
            </div>
        </div>
        
        <!-- Expenses -->
        <div class="border-l-4 border-blue-500 pl-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Expenses</h3>
            <p class="text-gray-600 mb-3">Track all business expenses and operating costs.</p>
            <div class="bg-blue-50 rounded-lg p-4">
                <h4 class="font-semibold text-blue-900 mb-2">Features:</h4>
                <ul class="text-blue-800 space-y-1">
                    <li>• Record business expenses by category</li>
                    <li>• Filter by date range and category</li>
                    <li>• Search expenses by description</li>
                    <li>• Track monthly expense totals</li>
                    <li>• Export expense reports</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Cash Flow Workflow -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Cash Flow Workflow</h2>
    
    <div class="space-y-8">
        <!-- Step 1 -->
        <div class="flex items-start">
            <div class="flex-shrink-0 h-10 w-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold">1</div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Order Completion</h3>
                <p class="text-gray-600 mb-2">When you complete an order:</p>
                <ul class="list-disc list-inside text-gray-600 space-y-1">
                    <li>Invoice is automatically generated</li>
                    <li>Amount is added to Accounts Receivable</li>
                    <li>Client owes you the invoice amount</li>
                </ul>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="flex items-start">
            <div class="flex-shrink-0 h-10 w-10 bg-green-600 text-white rounded-full flex items-center justify-center font-bold">2</div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Client Payment</h3>
                <p class="text-gray-600 mb-2">When client pays:</p>
                <ul class="list-disc list-inside text-gray-600 space-y-1">
                    <li>Record payment in Accounts Receivable</li>
                    <li>Outstanding balance decreases</li>
                    <li>Cash comes into your business</li>
                </ul>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="flex items-start">
            <div class="flex-shrink-0 h-10 w-10 bg-red-600 text-white rounded-full flex items-center justify-center font-bold">3</div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Supplier Payments</h3>
                <p class="text-gray-600 mb-2">When you need to pay suppliers:</p>
                <ul class="list-disc list-inside text-gray-600 space-y-1">
                    <li>Create payable record in Accounts Payable</li>
                    <li>Track due dates and amounts</li>
                    <li>Record payments when made</li>
                </ul>
            </div>
        </div>

        <!-- Step 4 -->
        <div class="flex items-start">
            <div class="flex-shrink-0 h-10 w-10 bg-purple-600 text-white rounded-full flex items-center justify-center font-bold">4</div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Expense Tracking</h3>
                <p class="text-gray-600 mb-2">Record all business expenses:</p>
                <ul class="list-disc list-inside text-gray-600 space-y-1">
                    <li>Add expenses as they occur</li>
                    <li>Categorize for better tracking</li>
                    <li>Monitor monthly spending</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Cash Flow Analysis -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Cash Flow Analysis</h2>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Positive Cash Flow Indicators</h3>
            <div class="bg-green-50 rounded-lg p-4">
                <ul class="space-y-2 text-green-800">
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        Clients paying invoices quickly
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        Low outstanding receivables
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        Controlled expenses
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        Regular order completion
                    </li>
                </ul>
            </div>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Warning Signs</h3>
            <div class="bg-red-50 rounded-lg p-4">
                <ul class="space-y-2 text-red-800">
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-red-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        High outstanding receivables
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-red-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        Overdue supplier payments
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-red-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        Rising expenses
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-red-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        Slow order processing
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Best Practices -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Cash Flow Best Practices</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Managing Receivables</h3>
            <ul class="space-y-2 text-gray-600">
                <li>• Send invoices immediately after order completion</li>
                <li>• Follow up on overdue payments regularly</li>
                <li>• Offer payment terms that work for both parties</li>
                <li>• Consider deposits for large orders</li>
                <li>• Keep detailed payment records</li>
            </ul>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Managing Payables</h3>
            <ul class="space-y-2 text-gray-600">
                <li>• Pay suppliers on time to maintain relationships</li>
                <li>• Negotiate favorable payment terms</li>
                <li>• Take advantage of early payment discounts</li>
                <li>• Keep track of due dates</li>
                <li>• Maintain good supplier relationships</li>
            </ul>
        </div>
    </div>
</div>

<!-- Tips -->
<div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
    <h2 class="text-xl font-semibold text-blue-900 mb-4">Cash Flow Management Tips</h2>
    <div class="space-y-3 text-blue-800">
        <p>• <strong>Monitor Daily:</strong> Check your cash flow status regularly</p>
        <p>• <strong>Plan Ahead:</strong> Anticipate upcoming payments and receipts</p>
        <p>• <strong>Keep Records:</strong> Document all financial transactions</p>
        <p>• <strong>Use the Dashboard:</strong> Monitor key metrics on the main dashboard</p>
        <p>• <strong>Stay Organized:</strong> Use the Cash Flow menu to manage all aspects</p>
        <p>• <strong>Regular Reviews:</strong> Analyze cash flow patterns monthly</p>
    </div>
</div>
@endsection
