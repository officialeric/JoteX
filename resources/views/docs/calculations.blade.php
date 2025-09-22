@extends('layouts.dashboard')

@section('title', 'Business Calculations - Documentation')

@section('content')
<div class="mb-8">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-4">
            <li><a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-500">Documentation</a></li>
            <li><svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg></li>
            <li><span class="text-gray-500">Business Calculations</span></li>
        </ol>
    </nav>
    <h1 class="text-3xl font-bold text-gray-900 mt-4">Business Calculations</h1>
    <p class="mt-2 text-lg text-gray-600">Understanding how the system calculates your business metrics</p>
</div>

<!-- Overview -->
<div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
    <h2 class="text-xl font-semibold text-blue-900 mb-4">How Calculations Work</h2>
    <p class="text-blue-800 mb-4">The system automatically calculates all financial metrics based on your data. Understanding these calculations helps you make better business decisions.</p>
    <div class="bg-blue-100 rounded-lg p-4">
        <p class="text-blue-900 font-medium">💡 All calculations update in real-time as you add orders, record payments, and manage expenses.</p>
    </div>
</div>

<!-- Order Calculations -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Order Calculations</h2>
    
    <div class="space-y-8">
        <!-- Order Subtotal -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Subtotal</h3>
            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                <p class="font-mono text-lg text-gray-900 mb-2">Subtotal = Σ(Product Price × Quantity)</p>
                <p class="text-gray-600">Sum of all product costs in the order</p>
            </div>
            <div class="bg-blue-50 rounded-lg p-4">
                <h4 class="font-semibold text-blue-900 mb-2">Example:</h4>
                <div class="space-y-1 text-blue-800">
                    <p>• Product A: TSH 50,000 × 2 = TSH 100,000</p>
                    <p>• Product B: TSH 30,000 × 3 = TSH 90,000</p>
                    <p class="font-semibold border-t border-blue-200 pt-2">Subtotal = TSH 190,000</p>
                </div>
            </div>
        </div>

        <!-- Commission Calculation -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Commission Calculation</h3>
            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                <p class="font-mono text-lg text-gray-900 mb-2">Total Commission = Commission per Box × Total Boxes</p>
                <p class="text-gray-600">Based on the number of boxes/units ordered</p>
            </div>
            <div class="bg-green-50 rounded-lg p-4">
                <h4 class="font-semibold text-green-900 mb-2">Example:</h4>
                <div class="space-y-1 text-green-800">
                    <p>• Commission per box: TSH 5,000</p>
                    <p>• Total boxes: 8</p>
                    <p class="font-semibold border-t border-green-200 pt-2">Total Commission = TSH 40,000</p>
                </div>
            </div>
        </div>

        <!-- Order Total -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Total Cost</h3>
            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                <p class="font-mono text-lg text-gray-900 mb-2">Total Cost = Subtotal + Commission + Bank Charges - Discount</p>
                <p class="text-gray-600">Final amount the client pays</p>
            </div>
            <div class="bg-purple-50 rounded-lg p-4">
                <h4 class="font-semibold text-purple-900 mb-2">Example:</h4>
                <div class="space-y-1 text-purple-800">
                    <p>• Subtotal: TSH 190,000</p>
                    <p>• Commission: TSH 40,000</p>
                    <p>• Bank charges: TSH 15,000</p>
                    <p>• Discount: TSH 10,000</p>
                    <p class="font-semibold border-t border-purple-200 pt-2">Total Cost = TSH 235,000</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Invoice Calculations -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Invoice Calculations</h2>
    
    <div class="space-y-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Invoice Generation</h3>
            <p class="text-gray-600 mb-4">When an order is marked as "complete", an invoice is automatically generated with these calculations:</p>
            
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="space-y-2">
                    <p class="font-mono text-gray-900">Invoice Subtotal = Order Subtotal</p>
                    <p class="font-mono text-gray-900">Commission Fee = Order Commission</p>
                    <p class="font-mono text-gray-900">Bank Charges = Order Bank Charges</p>
                    <p class="font-mono text-gray-900 font-semibold">Invoice Total = Subtotal + Commission + Bank Charges</p>
                </div>
            </div>
        </div>

        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Payment Tracking</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Outstanding Amount</h4>
                    <div class="bg-yellow-50 rounded-lg p-4">
                        <p class="font-mono text-yellow-900">Outstanding = Invoice Total - Paid Amount</p>
                        <p class="text-sm text-yellow-700 mt-2">Amount still owed by client</p>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Payment Status</h4>
                    <div class="bg-blue-50 rounded-lg p-4">
                        <div class="space-y-1 text-sm text-blue-800">
                            <p>• <strong>Unpaid:</strong> Paid Amount = 0</p>
                            <p>• <strong>Partial:</strong> 0 < Paid < Total</p>
                            <p>• <strong>Paid:</strong> Paid Amount = Total</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Financial Metrics -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Financial Metrics</h2>
    
    <div class="space-y-8">
        <!-- Revenue -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Total Revenue</h3>
            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                <p class="font-mono text-lg text-gray-900 mb-2">Total Revenue = Σ(All Invoice Totals)</p>
                <p class="text-gray-600">Sum of all invoices generated from completed orders</p>
            </div>
            <div class="bg-green-50 rounded-lg p-4">
                <h4 class="font-semibold text-green-900 mb-2">What's Included:</h4>
                <ul class="text-green-800 space-y-1">
                    <li>• Product costs (subtotal)</li>
                    <li>• Commission fees earned</li>
                    <li>• Bank charges passed to clients</li>
                    <li>• Only from completed orders</li>
                </ul>
            </div>
        </div>

        <!-- Gross Income -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Gross Income</h3>
            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                <p class="font-mono text-lg text-gray-900 mb-2">Gross Income = Commission Earned + Discount Earned</p>
                <p class="text-gray-600">Your actual earnings from business operations</p>
            </div>
            <div class="bg-blue-50 rounded-lg p-4">
                <h4 class="font-semibold text-blue-900 mb-2">Breakdown:</h4>
                <div class="space-y-1 text-blue-800">
                    <p>• <strong>Commission:</strong> Fee charged per box/unit</p>
                    <p>• <strong>Discount:</strong> Internal profit margin on products</p>
                    <p>• <strong>Note:</strong> Product costs go to suppliers, not your income</p>
                </div>
            </div>
        </div>

        <!-- Net Profit -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Net Profit</h3>
            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                <p class="font-mono text-lg text-gray-900 mb-2">Net Profit = Gross Income - Total Expenses</p>
                <p class="text-gray-600">Your final profit after all business expenses</p>
            </div>
            <div class="bg-purple-50 rounded-lg p-4">
                <h4 class="font-semibold text-purple-900 mb-2">Example Calculation:</h4>
                <div class="space-y-1 text-purple-800">
                    <p>• Commission earned: TSH 500,000</p>
                    <p>• Discount earned: TSH 200,000</p>
                    <p>• <strong>Gross Income: TSH 700,000</strong></p>
                    <p>• Total expenses: TSH 250,000</p>
                    <p class="font-semibold border-t border-purple-200 pt-2">Net Profit = TSH 450,000</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Accounts Receivable/Payable -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Accounts Receivable & Payable</h2>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Accounts Receivable</h3>
            <div class="space-y-4">
                <div class="bg-green-50 rounded-lg p-4">
                    <h4 class="font-semibold text-green-900 mb-2">Outstanding Receivables</h4>
                    <p class="font-mono text-green-800">Σ(Invoice Outstanding Amounts)</p>
                    <p class="text-sm text-green-700 mt-1">Money clients still owe you</p>
                </div>
                
                <div class="bg-blue-50 rounded-lg p-4">
                    <h4 class="font-semibold text-blue-900 mb-2">Client Balance</h4>
                    <p class="font-mono text-blue-800">Total Invoiced - Total Paid</p>
                    <p class="text-sm text-blue-700 mt-1">Per-client outstanding amount</p>
                </div>
            </div>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Accounts Payable</h3>
            <div class="space-y-4">
                <div class="bg-red-50 rounded-lg p-4">
                    <h4 class="font-semibold text-red-900 mb-2">Outstanding Payables</h4>
                    <p class="font-mono text-red-800">Σ(Payable Outstanding Amounts)</p>
                    <p class="text-sm text-red-700 mt-1">Money you owe to suppliers</p>
                </div>
                
                <div class="bg-orange-50 rounded-lg p-4">
                    <h4 class="font-semibold text-orange-900 mb-2">Supplier Balance</h4>
                    <p class="font-mono text-orange-800">Total Amount - Paid Amount</p>
                    <p class="text-sm text-orange-700 mt-1">Per-supplier outstanding debt</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Calculations -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Monthly Calculations</h2>
    
    <div class="space-y-6">
        <div class="bg-gray-50 rounded-lg p-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Time-Based Filtering</h3>
            <p class="text-gray-600 mb-3">Monthly calculations filter data by date ranges:</p>
            <div class="space-y-2 text-sm">
                <p>• <strong>Monthly Revenue:</strong> Invoices created in current month</p>
                <p>• <strong>Monthly Expenses:</strong> Expenses with dates in current month</p>
                <p>• <strong>Monthly Orders:</strong> Orders created in current month</p>
                <p>• <strong>Current Month:</strong> From 1st day to last day of current month</p>
            </div>
        </div>
        
        <div class="bg-blue-50 rounded-lg p-4">
            <h3 class="text-lg font-semibold text-blue-900 mb-3">Example: September 2025</h3>
            <div class="space-y-1 text-blue-800">
                <p>• Date range: September 1, 2025 - September 30, 2025</p>
                <p>• Monthly revenue: All invoices created in September</p>
                <p>• Monthly expenses: All expenses with September dates</p>
                <p>• Updates automatically as month progresses</p>
            </div>
        </div>
    </div>
</div>

<!-- Important Notes -->
<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
    <h2 class="text-xl font-semibold text-yellow-900 mb-4">Important Calculation Notes</h2>
    <div class="space-y-3 text-yellow-800">
        <p>• <strong>Real-time Updates:</strong> All calculations update immediately when data changes</p>
        <p>• <strong>Currency:</strong> All amounts are in Tanzanian Shillings (TSH)</p>
        <p>• <strong>Rounding:</strong> Amounts are rounded to the nearest shilling</p>
        <p>• <strong>Invoice Generation:</strong> Only happens when orders are marked "complete"</p>
        <p>• <strong>Payment Status:</strong> Updates automatically when payments are recorded</p>
        <p>• <strong>Monthly Reset:</strong> Monthly calculations reset on the 1st of each month</p>
    </div>
</div>
@endsection
