@extends('layouts.dashboard')

@section('title', 'Getting Started - Documentation')

@section('content')
<div class="mb-8">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-4">
            <li>
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-500">Documentation</a>
            </li>
            <li>
                <svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                </svg>
            </li>
            <li>
                <span class="text-gray-500">Getting Started</span>
            </li>
        </ol>
    </nav>
    <h1 class="text-3xl font-bold text-gray-900 mt-4">Getting Started</h1>
    <p class="mt-2 text-lg text-gray-600">Learn the basics of your business management system</p>
</div>

<!-- Quick Overview -->
<div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
    <h2 class="text-xl font-semibold text-blue-900 mb-4">Welcome to Your Business Management System</h2>
    <p class="text-blue-800 mb-4">This system helps you manage your entire business workflow from client orders to financial tracking. Everything is designed to work together seamlessly.</p>
    <div class="bg-blue-100 rounded-lg p-4">
        <p class="text-blue-900 font-medium">💡 Pro Tip: Start by adding a few clients and products, then create your first order to see how everything connects!</p>
    </div>
</div>

<!-- Login Information -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-4">System Access</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Default Login Credentials</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-600 mb-2">Username:</p>
                <p class="font-mono text-lg text-gray-900 mb-4">admin</p>
                <p class="text-sm text-gray-600 mb-2">Password:</p>
                <p class="font-mono text-lg text-gray-900">admin123</p>
            </div>
            <p class="text-sm text-gray-500 mt-2">⚠️ Remember to change these credentials after first login</p>
        </div>
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">System URL</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-600 mb-2">Access your system at:</p>
                <p class="font-mono text-lg text-blue-600">http://127.0.0.1:8001</p>
            </div>
            <p class="text-sm text-gray-500 mt-2">📱 The system works on desktop, tablet, and mobile devices</p>
        </div>
    </div>
</div>

<!-- Main Workflow -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Basic Workflow</h2>
    <div class="space-y-6">
        <!-- Step 1 -->
        <div class="flex items-start">
            <div class="flex-shrink-0 h-10 w-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold">1</div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Set Up Your Data</h3>
                <p class="text-gray-600 mb-2">Start by adding your basic business information:</p>
                <ul class="list-disc list-inside text-gray-600 space-y-1">
                    <li><strong>Clients:</strong> Add customer contact information</li>
                    <li><strong>Products:</strong> Add items you sell with photos and prices</li>
                    <li><strong>Suppliers:</strong> Add your suppliers for purchasing</li>
                </ul>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="flex items-start">
            <div class="flex-shrink-0 h-10 w-10 bg-green-600 text-white rounded-full flex items-center justify-center font-bold">2</div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Process Orders</h3>
                <p class="text-gray-600 mb-2">Handle customer orders through the complete lifecycle:</p>
                <ul class="list-disc list-inside text-gray-600 space-y-1">
                    <li><strong>Create Order:</strong> Select client and add products</li>
                    <li><strong>Process:</strong> Update status as you fulfill the order</li>
                    <li><strong>Complete:</strong> Mark complete to auto-generate invoice</li>
                </ul>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="flex items-start">
            <div class="flex-shrink-0 h-10 w-10 bg-purple-600 text-white rounded-full flex items-center justify-center font-bold">3</div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Manage Finances</h3>
                <p class="text-gray-600 mb-2">Track your money flow automatically:</p>
                <ul class="list-disc list-inside text-gray-600 space-y-1">
                    <li><strong>Invoices:</strong> Generated automatically when orders complete</li>
                    <li><strong>Payments:</strong> Record client payments against invoices</li>
                    <li><strong>Expenses:</strong> Track business expenses by category</li>
                    <li><strong>Reports:</strong> View financial summaries on dashboard</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Navigation Guide -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Navigating the System</h2>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Main Menu (Desktop)</h3>
            <ul class="space-y-2 text-gray-600">
                <li class="flex items-center">
                    <svg class="h-5 w-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                    </svg>
                    <strong>Dashboard:</strong> Business overview and statistics
                </li>
                <li class="flex items-center">
                    <svg class="h-5 w-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <strong>Clients:</strong> Customer management
                </li>
                <li class="flex items-center">
                    <svg class="h-5 w-5 text-purple-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <strong>Products:</strong> Inventory management
                </li>
                <li class="flex items-center">
                    <svg class="h-5 w-5 text-orange-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <strong>Purchase Requests:</strong> Order management
                </li>
                <li class="flex items-center">
                    <svg class="h-5 w-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <strong>Suppliers:</strong> Supplier management
                </li>
                <li class="flex items-center">
                    <svg class="h-5 w-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <strong>Invoices:</strong> Invoice management
                </li>
                <li class="flex items-center">
                    <svg class="h-5 w-5 text-yellow-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                    <strong>Cash Flow:</strong> Financial management (dropdown)
                </li>
            </ul>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Mobile Navigation</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-600 mb-3">On mobile devices:</p>
                <ul class="space-y-2 text-gray-600">
                    <li>• Tap the hamburger menu (☰) in the top-left</li>
                    <li>• Menu slides in from the left side</li>
                    <li>• All features organized in sections</li>
                    <li>• Cash Flow items grouped together</li>
                    <li>• Tap outside menu or X to close</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Currency Information -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-4">Currency & Formatting</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Tanzanian Shilling (TSH)</h3>
            <p class="text-gray-600 mb-4">The system is configured for Tanzanian businesses and uses TSH currency throughout.</p>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-600 mb-2">Example formatting:</p>
                <p class="font-mono text-lg text-gray-900">TSH 1,500,000</p>
                <p class="text-sm text-gray-500 mt-1">Numbers are formatted with commas for readability</p>
            </div>
        </div>
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Date Format</h3>
            <p class="text-gray-600 mb-4">Dates are displayed in a clear, readable format.</p>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-600 mb-2">Example formatting:</p>
                <p class="font-mono text-lg text-gray-900">Sep 20, 2025</p>
                <p class="text-sm text-gray-500 mt-1">Month abbreviation, day, and year</p>
            </div>
        </div>
    </div>
</div>

<!-- Next Steps -->
<div class="bg-green-50 border border-green-200 rounded-lg p-6">
    <h2 class="text-xl font-semibold text-green-900 mb-4">Ready to Get Started?</h2>
    <p class="text-green-800 mb-4">Now that you understand the basics, here's what to do next:</p>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="{{ route('docs.show', 'dashboard') }}" 
           class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-200">
            Learn About Dashboard
            <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>
        <a href="{{ route('docs.show', 'clients') }}" 
           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
            Start with Clients
            <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>
    </div>
</div>
@endsection
