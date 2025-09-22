@extends('layouts.dashboard')

@section('title', 'Client Management - Documentation')

@section('content')
<div class="mb-8">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-4">
            <li><a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-500">Documentation</a></li>
            <li><svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg></li>
            <li><span class="text-gray-500">Client Management</span></li>
        </ol>
    </nav>
    <h1 class="text-3xl font-bold text-gray-900 mt-4">Client Management</h1>
    <p class="mt-2 text-lg text-gray-600">Managing your customers and their information</p>
</div>

<!-- Overview -->
<div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
    <h2 class="text-xl font-semibold text-blue-900 mb-4">What is Client Management?</h2>
    <p class="text-blue-800 mb-4">Client management is the foundation of your business. It involves storing customer information, tracking their orders, and managing their payment history.</p>
    <div class="bg-blue-100 rounded-lg p-4">
        <p class="text-blue-900 font-medium">💡 Good client management helps you provide better service and track business relationships.</p>
    </div>
</div>

<!-- Client Information -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Client Information</h2>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Required Information</h3>
            <div class="space-y-3">
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-red-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-900">Name</p>
                        <p class="text-sm text-gray-600">Full name or business name</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-red-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-900">Email</p>
                        <p class="text-sm text-gray-600">Primary email address</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-red-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-900">Phone</p>
                        <p class="text-sm text-gray-600">Contact phone number</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Optional Information</h3>
            <div class="space-y-3">
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-gray-400 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-900">Address</p>
                        <p class="text-sm text-gray-600">Physical or business address</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-gray-400 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-900">Company</p>
                        <p class="text-sm text-gray-600">Company or organization name</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-gray-400 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-900">Notes</p>
                        <p class="text-sm text-gray-600">Additional information or preferences</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Managing Clients -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Managing Clients</h2>
    
    <div class="space-y-8">
        <!-- Adding Clients -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Adding New Clients</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Step-by-Step Process</h4>
                    <ol class="list-decimal list-inside space-y-2 text-gray-600">
                        <li>Click "Clients" in the main menu</li>
                        <li>Click the "Add New Client" button</li>
                        <li>Fill in the required information</li>
                        <li>Add optional details if available</li>
                        <li>Click "Save Client" to create</li>
                    </ol>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-900 mb-2">Tips for Adding Clients</h4>
                    <ul class="space-y-1 text-sm text-gray-600">
                        <li>• Use full names for better identification</li>
                        <li>• Double-check email addresses</li>
                        <li>• Include country code for phone numbers</li>
                        <li>• Add notes about client preferences</li>
                        <li>• Keep information up to date</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Viewing Clients -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Viewing Client Information</h3>
            <div class="bg-blue-50 rounded-lg p-4">
                <p class="text-blue-800 mb-3">The client list shows:</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-blue-800">
                    <ul class="space-y-1">
                        <li>• Client name and contact info</li>
                        <li>• Total orders placed</li>
                        <li>• Outstanding balance owed</li>
                    </ul>
                    <ul class="space-y-1">
                        <li>• Last order date</li>
                        <li>• Client status</li>
                        <li>• Quick action buttons</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Editing Clients -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Editing Client Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">How to Edit</h4>
                    <ol class="list-decimal list-inside space-y-2 text-gray-600">
                        <li>Find the client in the client list</li>
                        <li>Click the "Edit" button</li>
                        <li>Update the information</li>
                        <li>Click "Update Client" to save</li>
                    </ol>
                </div>
                <div class="bg-yellow-50 rounded-lg p-4">
                    <h4 class="font-semibold text-yellow-900 mb-2">Important Notes</h4>
                    <ul class="space-y-1 text-sm text-yellow-800">
                        <li>• Changes affect all future orders</li>
                        <li>• Past orders keep original information</li>
                        <li>• Email changes may affect notifications</li>
                        <li>• Always verify changes with client</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Client Relationships -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Client Relationships</h2>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Orders & Invoices</h3>
            <p class="text-gray-600 mb-4">Each client is connected to their orders and invoices:</p>
            <div class="space-y-3">
                <div class="border-l-4 border-blue-500 pl-4">
                    <h4 class="font-semibold text-gray-900">Orders</h4>
                    <p class="text-sm text-gray-600">All purchase requests and orders for this client</p>
                </div>
                <div class="border-l-4 border-green-500 pl-4">
                    <h4 class="font-semibold text-gray-900">Invoices</h4>
                    <p class="text-sm text-gray-600">Generated automatically from completed orders</p>
                </div>
                <div class="border-l-4 border-yellow-500 pl-4">
                    <h4 class="font-semibold text-gray-900">Payments</h4>
                    <p class="text-sm text-gray-600">Payment history and outstanding balances</p>
                </div>
            </div>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Financial Tracking</h3>
            <p class="text-gray-600 mb-4">The system automatically tracks:</p>
            <div class="bg-gray-50 rounded-lg p-4">
                <ul class="space-y-2 text-gray-700">
                    <li class="flex justify-between">
                        <span>Total Invoiced:</span>
                        <span class="font-mono">TSH 2,500,000</span>
                    </li>
                    <li class="flex justify-between">
                        <span>Total Paid:</span>
                        <span class="font-mono">TSH 2,100,000</span>
                    </li>
                    <li class="flex justify-between border-t pt-2">
                        <span class="font-semibold">Outstanding:</span>
                        <span class="font-mono font-semibold text-red-600">TSH 400,000</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Client Search & Filtering -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Finding Clients</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Search Features</h3>
            <div class="space-y-3">
                <div class="bg-blue-50 rounded-lg p-3">
                    <h4 class="font-semibold text-blue-900">Name Search</h4>
                    <p class="text-sm text-blue-800">Search by client name or company</p>
                </div>
                <div class="bg-green-50 rounded-lg p-3">
                    <h4 class="font-semibold text-green-900">Email Search</h4>
                    <p class="text-sm text-green-800">Find clients by email address</p>
                </div>
                <div class="bg-purple-50 rounded-lg p-3">
                    <h4 class="font-semibold text-purple-900">Phone Search</h4>
                    <p class="text-sm text-purple-800">Search by phone number</p>
                </div>
            </div>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Sorting Options</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <ul class="space-y-2 text-gray-700">
                    <li>• <strong>Name:</strong> Alphabetical order</li>
                    <li>• <strong>Recent:</strong> Most recently added</li>
                    <li>• <strong>Orders:</strong> Most orders first</li>
                    <li>• <strong>Outstanding:</strong> Highest balance first</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Best Practices -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Client Management Best Practices</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Quality</h3>
            <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-green-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Keep contact information current
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-green-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Use consistent naming conventions
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-green-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Add notes about client preferences
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-green-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Verify information before saving
                </li>
            </ul>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Relationship Management</h3>
            <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-blue-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Monitor payment patterns
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-blue-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Track order frequency
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-blue-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Follow up on outstanding balances
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-blue-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Maintain professional communication
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Tips -->
<div class="bg-green-50 border border-green-200 rounded-lg p-6">
    <h2 class="text-xl font-semibold text-green-900 mb-4">Client Management Tips</h2>
    <div class="space-y-3 text-green-800">
        <p>• <strong>Start Simple:</strong> Add basic information first, details can be added later</p>
        <p>• <strong>Regular Updates:</strong> Review and update client information periodically</p>
        <p>• <strong>Use Notes:</strong> Record important client preferences and history</p>
        <p>• <strong>Monitor Balances:</strong> Keep track of outstanding payments</p>
        <p>• <strong>Stay Organized:</strong> Use consistent naming and formatting</p>
        <p>• <strong>Backup Data:</strong> Client information is valuable business data</p>
    </div>
</div>
@endsection
