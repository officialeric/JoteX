@extends('layouts.dashboard')

@section('title', 'Documentation')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Business Management System Documentation</h1>
    <p class="mt-2 text-lg text-gray-600">Complete guide to using your business management system</p>
</div>

<!-- Quick Start Guide -->
<div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
    <div class="flex items-center mb-4">
        <svg class="h-8 w-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
        </svg>
        <h2 class="text-xl font-semibold text-blue-900">Quick Start</h2>
    </div>
    <p class="text-blue-800 mb-4">New to the system? Start here for a quick overview of the main features.</p>
    <a href="{{ route('docs.show', 'getting-started') }}" 
       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
        Get Started
        <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
    </a>
</div>

<!-- Documentation Sections -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Core Features -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center mb-4">
            <div class="h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                </svg>
            </div>
            <h3 class="ml-3 text-lg font-semibold text-gray-900">Core Features</h3>
        </div>
        <ul class="space-y-2">
            <li><a href="{{ route('docs.show', 'dashboard') }}" class="text-blue-600 hover:text-blue-800">Dashboard Overview</a></li>
            <li><a href="{{ route('docs.show', 'clients') }}" class="text-blue-600 hover:text-blue-800">Client Management</a></li>
            <li><a href="{{ route('docs.show', 'products') }}" class="text-blue-600 hover:text-blue-800">Product Management</a></li>
            <li><a href="{{ route('docs.show', 'orders') }}" class="text-blue-600 hover:text-blue-800">Order Processing</a></li>
            <li><a href="{{ route('docs.show', 'suppliers') }}" class="text-blue-600 hover:text-blue-800">Supplier Management</a></li>
        </ul>
    </div>

    <!-- Financial Management -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center mb-4">
            <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
            </div>
            <h3 class="ml-3 text-lg font-semibold text-gray-900">Financial Management</h3>
        </div>
        <ul class="space-y-2">
            <li><a href="{{ route('docs.show', 'invoices') }}" class="text-blue-600 hover:text-blue-800">Invoice System</a></li>
            <li><a href="{{ route('docs.show', 'cash-flow') }}" class="text-blue-600 hover:text-blue-800">Cash Flow Overview</a></li>
            <li><a href="{{ route('docs.show', 'accounts-receivable') }}" class="text-blue-600 hover:text-blue-800">Accounts Receivable</a></li>
            <li><a href="{{ route('docs.show', 'accounts-payable') }}" class="text-blue-600 hover:text-blue-800">Accounts Payable</a></li>
            <li><a href="{{ route('docs.show', 'expenses') }}" class="text-blue-600 hover:text-blue-800">Expense Tracking</a></li>
        </ul>
    </div>

    <!-- Advanced Features -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center mb-4">
            <div class="h-10 w-10 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </div>
            <h3 class="ml-3 text-lg font-semibold text-gray-900">Advanced Features</h3>
        </div>
        <ul class="space-y-2">
            <li><a href="{{ route('docs.show', 'calculations') }}" class="text-blue-600 hover:text-blue-800">Business Calculations</a></li>
            <li><a href="{{ route('docs.show', 'reports') }}" class="text-blue-600 hover:text-blue-800">Reports & Analytics</a></li>
            <li><a href="{{ route('docs.show', 'troubleshooting') }}" class="text-blue-600 hover:text-blue-800">Troubleshooting</a></li>
        </ul>
    </div>
</div>

<!-- System Overview -->
<div class="mt-12 bg-white rounded-lg shadow-md p-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">System Overview</h2>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">What This System Does</h3>
            <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-green-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Manage clients and their contact information
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-green-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Track products with photos and pricing
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-green-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Process orders from request to completion
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-green-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Generate professional invoices automatically
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-green-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Track payments and outstanding balances
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-green-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Monitor business expenses and cash flow
                </li>
            </ul>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Key Benefits</h3>
            <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-blue-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Streamlined business operations
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-blue-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Real-time financial insights
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-blue-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Professional invoice generation
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-blue-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Automated payment tracking
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-blue-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Mobile-responsive design
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-blue-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    TSH currency support for Tanzania
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Need Help? -->
<div class="mt-8 bg-gray-50 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-2">Need Help?</h3>
    <p class="text-gray-600 mb-4">Can't find what you're looking for? Check our troubleshooting guide or contact support.</p>
    <a href="{{ route('docs.show', 'troubleshooting') }}" 
       class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition duration-200">
        Troubleshooting Guide
    </a>
</div>
@endsection
