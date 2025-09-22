@extends('layouts.dashboard')

@section('title', 'Order Management - Documentation')

@section('content')
<div class="mb-8">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-4">
            <li><a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-500">Documentation</a></li>
            <li><svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg></li>
            <li><span class="text-gray-500">Order Management</span></li>
        </ol>
    </nav>
    <h1 class="text-3xl font-bold text-gray-900 mt-4">Order Management</h1>
    <p class="mt-2 text-lg text-gray-600">Complete guide to processing customer orders</p>
</div>

<!-- Overview -->
<div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
    <h2 class="text-xl font-semibold text-blue-900 mb-4">What is Order Management?</h2>
    <p class="text-blue-800 mb-4">Order management is the process of handling customer purchase requests from creation to completion. It includes order creation, processing, fulfillment, and automatic invoice generation.</p>
    <div class="bg-blue-100 rounded-lg p-4">
        <p class="text-blue-900 font-medium">💡 Orders are called "Purchase Requests" in the system menu but function as complete order management.</p>
    </div>
</div>

<!-- Order Lifecycle -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Order Lifecycle</h2>
    
    <div class="space-y-6">
        <!-- Step 1 -->
        <div class="flex items-start">
            <div class="flex-shrink-0 h-10 w-10 bg-yellow-600 text-white rounded-full flex items-center justify-center font-bold">1</div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Pending Status</h3>
                <p class="text-gray-600 mb-2">Order is created but not yet being processed.</p>
                <div class="bg-yellow-50 rounded-lg p-3">
                    <h4 class="font-semibold text-yellow-900 mb-1">What you can do:</h4>
                    <ul class="text-yellow-800 text-sm space-y-1">
                        <li>• Edit order details (products, quantities, prices)</li>
                        <li>• Add or remove products</li>
                        <li>• Update client information</li>
                        <li>• Change commission and bank charges</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="flex items-start">
            <div class="flex-shrink-0 h-10 w-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold">2</div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Processing Status</h3>
                <p class="text-gray-600 mb-2">Order is being fulfilled but not yet complete.</p>
                <div class="bg-blue-50 rounded-lg p-3">
                    <h4 class="font-semibold text-blue-900 mb-1">What you can do:</h4>
                    <ul class="text-blue-800 text-sm space-y-1">
                        <li>• Edit order details (limited changes)</li>
                        <li>• Update status to complete when ready</li>
                        <li>• Communicate with client about progress</li>
                        <li>• Prepare products for delivery</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="flex items-start">
            <div class="flex-shrink-0 h-10 w-10 bg-green-600 text-white rounded-full flex items-center justify-center font-bold">3</div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Complete Status</h3>
                <p class="text-gray-600 mb-2">Order is finished and invoice is automatically generated.</p>
                <div class="bg-green-50 rounded-lg p-3">
                    <h4 class="font-semibold text-green-900 mb-1">What happens automatically:</h4>
                    <ul class="text-green-800 text-sm space-y-1">
                        <li>• Invoice is created with order details</li>
                        <li>• Client balance is updated</li>
                        <li>• Order becomes read-only (no more edits)</li>
                        <li>• Revenue is added to business totals</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Creating Orders -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Creating New Orders</h2>
    
    <div class="space-y-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Step-by-Step Process</h3>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Basic Information</h4>
                    <ol class="list-decimal list-inside space-y-2 text-gray-600">
                        <li>Click "Purchase Requests" in menu</li>
                        <li>Click "Create New Order" button</li>
                        <li>Select client from dropdown</li>
                        <li>Enter commission per box</li>
                        <li>Enter bank charges (if any)</li>
                        <li>Add discount (if applicable)</li>
                    </ol>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Adding Products</h4>
                    <ol class="list-decimal list-inside space-y-2 text-gray-600">
                        <li>Click "Add Product" button</li>
                        <li>Select product from dropdown</li>
                        <li>Enter quantity needed</li>
                        <li>Price auto-fills from product</li>
                        <li>Repeat for all products</li>
                        <li>Review totals and save</li>
                    </ol>
                </div>
            </div>
        </div>

        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Calculations</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Automatic Calculations</h4>
                        <ul class="text-gray-600 space-y-1">
                            <li>• <strong>Subtotal:</strong> Sum of all product costs</li>
                            <li>• <strong>Commission:</strong> Per box × total boxes</li>
                            <li>• <strong>Bank Charges:</strong> Fixed amount</li>
                            <li>• <strong>Total:</strong> Subtotal + Commission + Bank - Discount</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Example Calculation</h4>
                        <div class="text-sm text-gray-600 space-y-1">
                            <p>Product costs: TSH 500,000</p>
                            <p>Commission (10 boxes × TSH 5,000): TSH 50,000</p>
                            <p>Bank charges: TSH 15,000</p>
                            <p>Discount: TSH 10,000</p>
                            <p class="font-semibold border-t pt-1">Total: TSH 555,000</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Managing Orders -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Managing Existing Orders</h2>
    
    <div class="space-y-8">
        <!-- Viewing Orders -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Viewing Orders</h3>
            <div class="bg-blue-50 rounded-lg p-4">
                <p class="text-blue-800 mb-3">The order list shows:</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-blue-800">
                    <ul class="space-y-1">
                        <li>• Order number and date</li>
                        <li>• Client name</li>
                        <li>• Order status (Pending/Processing/Complete)</li>
                        <li>• Total amount</li>
                    </ul>
                    <ul class="space-y-1">
                        <li>• Number of products</li>
                        <li>• Commission earned</li>
                        <li>• Invoice number (if complete)</li>
                        <li>• Action buttons</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Editing Orders -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Editing Orders</h3>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">When You Can Edit</h4>
                    <div class="space-y-3">
                        <div class="bg-green-50 rounded-lg p-3">
                            <h5 class="font-semibold text-green-900">✅ Pending Orders</h5>
                            <p class="text-sm text-green-800">Full editing allowed - change anything</p>
                        </div>
                        <div class="bg-yellow-50 rounded-lg p-3">
                            <h5 class="font-semibold text-yellow-900">⚠️ Processing Orders</h5>
                            <p class="text-sm text-yellow-800">Limited editing - basic changes only</p>
                        </div>
                        <div class="bg-red-50 rounded-lg p-3">
                            <h5 class="font-semibold text-red-900">❌ Complete Orders</h5>
                            <p class="text-sm text-red-800">No editing - order is finalized</p>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">What You Can Edit</h4>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h5 class="font-semibold text-gray-900 mb-2">Pending Orders:</h5>
                        <ul class="text-sm text-gray-600 space-y-1 mb-3">
                            <li>• Add/remove products</li>
                            <li>• Change quantities and prices</li>
                            <li>• Update commission and charges</li>
                            <li>• Change client (if needed)</li>
                        </ul>
                        <h5 class="font-semibold text-gray-900 mb-2">Processing Orders:</h5>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li>• Update status to complete</li>
                            <li>• Minor quantity adjustments</li>
                            <li>• Update charges if needed</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Updates -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Updating Order Status</h3>
            <div class="bg-purple-50 rounded-lg p-4">
                <h4 class="font-semibold text-purple-900 mb-3">Status Change Process:</h4>
                <div class="space-y-2 text-purple-800">
                    <p>1. <strong>Pending → Processing:</strong> Click "Edit" → Change status → Save</p>
                    <p>2. <strong>Processing → Complete:</strong> Click "Edit" → Change status → Save</p>
                    <p>3. <strong>Complete:</strong> Invoice automatically generated, no more changes allowed</p>
                </div>
                <div class="mt-3 bg-purple-100 rounded p-3">
                    <p class="text-purple-900 font-medium">⚠️ Important: Once marked "Complete", you cannot change the order back!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Features -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Advanced Order Features</h2>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Search & Filtering</h3>
            <div class="space-y-3">
                <div class="bg-blue-50 rounded-lg p-3">
                    <h4 class="font-semibold text-blue-900">Search Options</h4>
                    <ul class="text-sm text-blue-800 space-y-1">
                        <li>• Search by client name</li>
                        <li>• Search by order number</li>
                        <li>• Filter by status</li>
                        <li>• Filter by date range</li>
                    </ul>
                </div>
                <div class="bg-green-50 rounded-lg p-3">
                    <h4 class="font-semibold text-green-900">Sorting Options</h4>
                    <ul class="text-sm text-green-800 space-y-1">
                        <li>• Most recent first</li>
                        <li>• By client name</li>
                        <li>• By total amount</li>
                        <li>• By status</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Invoice Integration</h3>
            <div class="space-y-3">
                <div class="bg-yellow-50 rounded-lg p-3">
                    <h4 class="font-semibold text-yellow-900">Automatic Invoice Generation</h4>
                    <ul class="text-sm text-yellow-800 space-y-1">
                        <li>• Invoice created when order marked complete</li>
                        <li>• All order details copied to invoice</li>
                        <li>• Professional PDF format available</li>
                        <li>• Clickable invoice number in order view</li>
                    </ul>
                </div>
                <div class="bg-purple-50 rounded-lg p-3">
                    <h4 class="font-semibold text-purple-900">Invoice Features</h4>
                    <ul class="text-sm text-purple-800 space-y-1">
                        <li>• Detailed product breakdown</li>
                        <li>• Professional formatting</li>
                        <li>• Print-friendly layout</li>
                        <li>• PDF download option</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Best Practices -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Order Management Best Practices</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Creation</h3>
            <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-green-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Double-check client selection
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-green-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Verify product quantities
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-green-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Set appropriate commission rates
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-green-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Include all applicable charges
                </li>
            </ul>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Processing</h3>
            <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-blue-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Update status as work progresses
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-blue-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Communicate with clients about delays
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-blue-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Only mark complete when fully ready
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-blue-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Review invoice before sending to client
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Tips -->
<div class="bg-green-50 border border-green-200 rounded-lg p-6">
    <h2 class="text-xl font-semibold text-green-900 mb-4">Order Management Tips</h2>
    <div class="space-y-3 text-green-800">
        <p>• <strong>Start Small:</strong> Create a few test orders to understand the workflow</p>
        <p>• <strong>Use Status Updates:</strong> Keep orders organized by updating status regularly</p>
        <p>• <strong>Check Calculations:</strong> Review totals before marking orders complete</p>
        <p>• <strong>Invoice Integration:</strong> Remember that completing orders automatically creates invoices</p>
        <p>• <strong>Client Communication:</strong> Use order status to communicate progress to clients</p>
        <p>• <strong>Regular Reviews:</strong> Check pending orders daily to maintain good service</p>
    </div>
</div>
@endsection
