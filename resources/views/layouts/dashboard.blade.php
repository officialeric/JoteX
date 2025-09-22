<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen">
        <!-- Top Navigation -->
        <nav class="bg-white shadow-sm border-b border-gray-200 fixed w-full z-30">
            <div class="px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <!-- Mobile menu button -->
                        <div class=" flex items-center">
                            
                            <div class="md:hidden">
                            <button type="button"
                                    class="mobile-menu-button inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500"
                                    aria-controls="mobile-menu"
                                    aria-expanded="false">
                                <span class="sr-only">Open main menu</span>
                                <svg class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                            </div>
                            <div class="flex items-center h-16 px-4 border-b border-gray-200">
                                <div class="flex items-center">
                                    <div class="h-8 w-8 bg-blue-600 rounded-lg flex items-center justify-center">
                                        <span class="text-white font-bold text-sm">{{ substr(config('app.name', 'L'), 0, 1) }}</span>
                                    </div>
                                    <span class="ml-2 text-xl font-semibold text-gray-900">{{ config('app.name', 'Laravel') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right side -->
                    <div class="flex items-center">
                        <!-- Profile dropdown -->
                        <div class="ml-3 relative">
                            <div>
                                <button type="button"
                                        class="profile-menu-button bg-white rounded-full flex text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                        id="user-menu-button"
                                        aria-expanded="false"
                                        aria-haspopup="true">
                                    <span class="sr-only">Open user menu</span>
                                    <div class="h-8 w-8 rounded-full bg-blue-600 flex items-center justify-center">
                                        <span class="text-white font-medium text-sm">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                    </div>
                                </button>
                            </div>

                            <!-- Profile dropdown menu -->
                            <div class="profile-dropdown origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none hidden"
                                 role="menu"
                                 aria-orientation="vertical"
                                 aria-labelledby="user-menu-button"
                                 tabindex="-1">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-sm font-medium text-gray-900">{{ auth()->user()->name }}</p>
                                    <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
                                </div>
                                <a href="{{ route('profile.show') }}"
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                   role="menuitem"
                                   tabindex="-1">
                                    Your Profile
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                            role="menuitem"
                                            tabindex="-1">
                                        Sign out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile menu overlay -->
            <div class="mobile-menu-overlay md:hidden fixed inset-0 z-40 hidden" x-data="{ open: false }">
                <!-- Background overlay -->
                <div class="fixed inset-0 bg-gray-600 bg-opacity-75" @click="open = false"></div>

                <!-- Slide-out menu -->
                <div class="mobile-menu relative flex-1 flex flex-col max-w-xs w-full bg-white transform -translate-x-full transition-transform duration-300 ease-in-out">
                    <!-- Close button -->
                    <div class="absolute top-0 right-0 -mr-12 pt-2">
                        <button type="button"
                                class="mobile-menu-close ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                            <span class="sr-only">Close sidebar</span>
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Logo -->
                    <div class="flex items-center h-16 px-4 border-b border-gray-200">
                        <div class="flex items-center">
                            <div class="h-8 w-8 bg-blue-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-sm">{{ substr(config('app.name', 'L'), 0, 1) }}</span>
                            </div>
                            <span class="ml-2 text-xl font-semibold text-gray-900">{{ config('app.name', 'Laravel') }}</span>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="flex-1 flex flex-col pt-5 pb-4 overflow-y-auto h-full">
                        <nav class="mt-5 flex-1 px-2 space-y-1">
                            <a href="{{ route('dashboard') }}"
                               class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                <svg class="mr-3 h-6 w-6 {{ request()->routeIs('dashboard') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z" />
                                </svg>
                                Dashboard
                            </a>

                            <a href="{{ route('clients.index') }}"
                               class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('clients.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                <svg class="mr-3 h-6 w-6 {{ request()->routeIs('clients.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                Clients
                            </a>

                            <a href="{{ route('products.index') }}"
                               class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('products.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                <svg class="mr-3 h-6 w-6 {{ request()->routeIs('products.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                Products
                            </a>

                            <a href="{{ route('orders.index') }}"
                               class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('orders.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                <svg class="mr-3 h-6 w-6 {{ request()->routeIs('orders.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                Purchase Requests
                            </a>

                            <a href="{{ route('suppliers.index') }}"
                               class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('suppliers.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                <svg class="mr-3 h-6 w-6 {{ request()->routeIs('suppliers.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                Suppliers
                            </a>

                            <a href="{{ route('invoices.index') }}"
                               class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('invoices.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                <svg class="mr-3 h-6 w-6 {{ request()->routeIs('invoices.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Invoices
                            </a>

                            <!-- Mobile Cash Flow Section -->
                            <div class="pt-2">
                                <h3 class="px-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Cash Flow</h3>
                                <div class="mt-2 space-y-1">
                                    <a href="{{ route('accounts-receivable.index') }}"
                                       class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('accounts-receivable.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('accounts-receivable.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        Accounts Receivable
                                    </a>

                                    <a href="{{ route('accounts-payable.index') }}"
                                       class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('accounts-payable.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('accounts-payable.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                        </svg>
                                        Accounts Payable
                                    </a>

                                    <a href="{{ route('expenses.index') }}"
                                       class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('expenses.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('expenses.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                        </svg>
                                        Expenses
                                    </a>
                                </div>
                            </div>

                            <!-- Mobile Reports Section -->
                            <div class="pt-2">
                                <h3 class="px-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Reports</h3>
                                <div class="mt-2 space-y-1">
                                    <a href="{{ route('reports.index') }}"
                                       class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('reports.index') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('reports.index') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                        </svg>
                                        Reports Dashboard
                                    </a>
                                    <a href="{{ route('reports.profit-loss') }}"
                                       class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('reports.profit-loss') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('reports.profit-loss') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                        </svg>
                                        Profit & Loss
                                    </a>
                                </div>
                            </div>

                            <!-- Mobile Documentation -->
                            {{-- <div class="pt-2">
                                <a href="{{ route('docs.index') }}"
                                   class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('docs.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                    <svg class="mr-3 h-6 w-6 {{ request()->routeIs('docs.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                    Documentation
                                </a>
                            </div> --}}

                        </nav>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Add padding top to account for fixed navbar -->
        <div class="pt-16">
            <div class="flex">
                <!-- Sidebar -->
                <div class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0 md:top-0">
                    <div class="flex-1 flex flex-col min-h-0 bg-white border-r border-gray-200">
                        <!-- Logo at top of sidebar -->
                        <div class="flex items-center h-16 px-4 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="h-8 w-8 bg-blue-600 rounded-lg flex items-center justify-center">
                                    <span class="text-white font-bold text-sm">{{ substr(config('app.name', 'L'), 0, 1) }}</span>
                                </div>
                                <span class="ml-2 text-xl font-semibold text-gray-900">{{ config('app.name', 'Laravel') }}</span>
                            </div>
                        </div>

                        <div class="flex-1 flex flex-col pt-5 pb-4 overflow-y-auto">
                            <nav class="mt-5 flex-1 px-2 space-y-1">
                                <a href="{{ route('dashboard') }}"
                                   class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                    <svg class="mr-3 h-6 w-6 {{ request()->routeIs('dashboard') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z" />
                                    </svg>
                                    Dashboard
                                </a>

                                <a href="{{ route('clients.index') }}"
                                   class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('clients.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                    <svg class="mr-3 h-6 w-6 {{ request()->routeIs('clients.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    Clients
                                </a>

                                <a href="{{ route('products.index') }}"
                                   class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('products.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                    <svg class="mr-3 h-6 w-6 {{ request()->routeIs('products.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    Products
                                </a>

                                <a href="{{ route('orders.index') }}"
                                   class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('orders.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                    <svg class="mr-3 h-6 w-6 {{ request()->routeIs('orders.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    Purchase Requests
                                </a>

                                <a href="{{ route('suppliers.index') }}"
                                   class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('suppliers.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                    <svg class="mr-3 h-6 w-6 {{ request()->routeIs('suppliers.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    Suppliers
                                </a>

                                <a href="{{ route('invoices.index') }}"
                                   class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('invoices.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                    <svg class="mr-3 h-6 w-6 {{ request()->routeIs('invoices.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Invoices
                                </a>

                                <!-- Cash Flow Dropdown -->
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open"
                                            class="group flex items-center w-full px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs(['expenses.*', 'accounts-receivable.*', 'accounts-payable.*']) ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} focus:outline-none">
                                        <svg class="mr-3 h-6 w-6 {{ request()->routeIs(['expenses.*', 'accounts-receivable.*', 'accounts-payable.*']) ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                        </svg>
                                        Cash Flow
                                        <svg class="ml-auto h-5 w-5 transform transition-transform duration-200"
                                             :class="{ 'rotate-180': open }"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>

                                    <div x-show="open"
                                         x-transition:enter="transition ease-out duration-100"
                                         x-transition:enter-start="transform opacity-0 scale-95"
                                         x-transition:enter-end="transform opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-75"
                                         x-transition:leave-start="transform opacity-100 scale-100"
                                         x-transition:leave-end="transform opacity-0 scale-95"
                                         class="mt-1 space-y-1">

                                        <a href="{{ route('accounts-receivable.index') }}"
                                           class="group flex items-center pl-11 pr-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('accounts-receivable.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('accounts-receivable.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                            Accounts Receivable
                                        </a>

                                        <a href="{{ route('accounts-payable.index') }}"
                                           class="group flex items-center pl-11 pr-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('accounts-payable.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('accounts-payable.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                            </svg>
                                            Accounts Payable
                                        </a>

                                        <a href="{{ route('expenses.index') }}"
                                           class="group flex items-center pl-11 pr-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('expenses.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('expenses.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                            </svg>
                                            Expenses
                                        </a>
                                    </div>
                                </div>

                                <!-- Reports Section -->
                                <div class="pt-4">
                                    <h3 class="px-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Reports</h3>
                                    <div class="mt-2 space-y-1">
                                        <a href="{{ route('reports.index') }}"
                                           class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('reports.index') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('reports.index') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                            </svg>
                                            Reports Dashboard
                                        </a>
                                        <a href="{{ route('reports.profit-loss') }}"
                                           class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('reports.profit-loss') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('reports.profit-loss') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                            </svg>
                                            Profit & Loss
                                        </a>
                                    </div>
                                </div>

                                <!-- Documentation -->
                                {{-- <div class="pt-4">
                                    <a href="{{ route('docs.index') }}"
                                       class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('docs.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                        <svg class="mr-3 h-6 w-6 {{ request()->routeIs('docs.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}"
                                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        Documentation
                                    </a>
                                </div> --}}

                            </nav>
                        </div>
                    </div>
                </div>

                <!-- Main content -->
                <div class="md:pl-64 flex flex-col flex-1">
                    <main class="flex-1">
                        <div class="py-6">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
                                @if(session('success'))
                                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                                        <span class="block sm:inline">{{ session('success') }}</span>
                                    </div>
                                @endif

                                @if(session('error'))
                                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                                        <span class="block sm:inline">{{ session('error') }}</span>
                                    </div>
                                @endif

                                @yield('content')
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu-button').addEventListener('click', function() {
            const mobileMenuOverlay = document.querySelector('.mobile-menu-overlay');
            const mobileMenu = document.querySelector('.mobile-menu');

            mobileMenuOverlay.classList.remove('hidden');
            setTimeout(() => {
                mobileMenu.classList.remove('-translate-x-full');
            }, 10);
        });

        // Mobile menu close
        document.querySelector('.mobile-menu-close').addEventListener('click', function() {
            const mobileMenuOverlay = document.querySelector('.mobile-menu-overlay');
            const mobileMenu = document.querySelector('.mobile-menu');

            mobileMenu.classList.add('-translate-x-full');
            setTimeout(() => {
                mobileMenuOverlay.classList.add('hidden');
            }, 300);
        });

        // Close mobile menu when clicking overlay
        document.querySelector('.mobile-menu-overlay').addEventListener('click', function(event) {
            if (event.target === this) {
                const mobileMenu = document.querySelector('.mobile-menu');
                mobileMenu.classList.add('-translate-x-full');
                setTimeout(() => {
                    this.classList.add('hidden');
                }, 300);
            }
        });

        // Profile dropdown toggle
        document.querySelector('.profile-menu-button').addEventListener('click', function() {
            const dropdown = document.querySelector('.profile-dropdown');
            dropdown.classList.toggle('hidden');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const profileButton = document.querySelector('.profile-menu-button');
            const dropdown = document.querySelector('.profile-dropdown');

            if (!profileButton.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
