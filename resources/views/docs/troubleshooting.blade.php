@extends('layouts.dashboard')

@section('title', 'Troubleshooting - Documentation')

@section('content')
<div class="mb-8">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-4">
            <li><a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-500">Documentation</a></li>
            <li><svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg></li>
            <li><span class="text-gray-500">Troubleshooting</span></li>
        </ol>
    </nav>
    <h1 class="text-3xl font-bold text-gray-900 mt-4">Troubleshooting Guide</h1>
    <p class="mt-2 text-lg text-gray-600">Solutions to common issues and problems</p>
</div>

<!-- Quick Help -->
<div class="bg-red-50 border border-red-200 rounded-lg p-6 mb-8">
    <h2 class="text-xl font-semibold text-red-900 mb-4">Need Immediate Help?</h2>
    <p class="text-red-800 mb-4">If you're experiencing a critical issue, try these quick solutions first:</p>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-red-100 rounded-lg p-4">
            <h3 class="font-semibold text-red-900 mb-2">Can't Login?</h3>
            <p class="text-sm text-red-800">Use: admin / admin123</p>
        </div>
        <div class="bg-red-100 rounded-lg p-4">
            <h3 class="font-semibold text-red-900 mb-2">Page Not Loading?</h3>
            <p class="text-sm text-red-800">Refresh browser (Ctrl+F5)</p>
        </div>
    </div>
</div>

<!-- Common Issues -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Common Issues & Solutions</h2>
    
    <div class="space-y-8">
        <!-- Login Issues -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="h-6 w-6 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                Login Problems
            </h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="space-y-4">
                    <div>
                        <h4 class="font-semibold text-gray-900">Problem: "Invalid credentials" error</h4>
                        <p class="text-gray-600 mb-2">Solution:</p>
                        <ul class="list-disc list-inside text-gray-600 space-y-1">
                            <li>Use username: <code class="bg-gray-200 px-1 rounded">admin</code></li>
                            <li>Use password: <code class="bg-gray-200 px-1 rounded">admin123</code></li>
                            <li>Check for extra spaces or caps lock</li>
                            <li>Clear browser cache and cookies</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Problem: Login page won't load</h4>
                        <p class="text-gray-600 mb-2">Solution:</p>
                        <ul class="list-disc list-inside text-gray-600 space-y-1">
                            <li>Check if server is running: <code class="bg-gray-200 px-1 rounded">php artisan serve</code></li>
                            <li>Verify URL: <code class="bg-gray-200 px-1 rounded">http://127.0.0.1:8001</code></li>
                            <li>Try different browser</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Issues -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="h-6 w-6 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                Dashboard Issues
            </h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="space-y-4">
                    <div>
                        <h4 class="font-semibold text-gray-900">Problem: Dashboard shows zero values</h4>
                        <p class="text-gray-600 mb-2">Solution:</p>
                        <ul class="list-disc list-inside text-gray-600 space-y-1">
                            <li>Add some clients and products first</li>
                            <li>Create and complete orders to generate data</li>
                            <li>Dashboard updates automatically with real data</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Problem: Database error on dashboard</h4>
                        <p class="text-gray-600 mb-2">Solution:</p>
                        <ul class="list-disc list-inside text-gray-600 space-y-1">
                            <li>Run: <code class="bg-gray-200 px-1 rounded">php artisan migrate</code></li>
                            <li>Check database connection in .env file</li>
                            <li>Restart the server</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Issues -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="h-6 w-6 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Order & Invoice Issues
            </h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="space-y-4">
                    <div>
                        <h4 class="font-semibold text-gray-900">Problem: Can't create order</h4>
                        <p class="text-gray-600 mb-2">Solution:</p>
                        <ul class="list-disc list-inside text-gray-600 space-y-1">
                            <li>Make sure you have clients added first</li>
                            <li>Make sure you have products added first</li>
                            <li>Check all required fields are filled</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Problem: Invoice not generating</h4>
                        <p class="text-gray-600 mb-2">Solution:</p>
                        <ul class="list-disc list-inside text-gray-600 space-y-1">
                            <li>Order must be marked as "Complete" first</li>
                            <li>Check that order has products added</li>
                            <li>Refresh the page after marking complete</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Problem: PDF download not working</h4>
                        <p class="text-gray-600 mb-2">Solution:</p>
                        <ul class="list-disc list-inside text-gray-600 space-y-1">
                            <li>Check if DomPDF package is installed</li>
                            <li>Try right-click and "Save link as"</li>
                            <li>Check browser popup blocker settings</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Issues -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="h-6 w-6 text-purple-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
                Mobile Issues
            </h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="space-y-4">
                    <div>
                        <h4 class="font-semibold text-gray-900">Problem: Mobile menu not working</h4>
                        <p class="text-gray-600 mb-2">Solution:</p>
                        <ul class="list-disc list-inside text-gray-600 space-y-1">
                            <li>Tap the hamburger menu (☰) in top-left</li>
                            <li>Make sure JavaScript is enabled</li>
                            <li>Try refreshing the page</li>
                            <li>Clear browser cache</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Problem: Layout looks broken on mobile</h4>
                        <p class="text-gray-600 mb-2">Solution:</p>
                        <ul class="list-disc list-inside text-gray-600 space-y-1">
                            <li>Rotate device to landscape mode</li>
                            <li>Zoom out if content is too large</li>
                            <li>Use latest browser version</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Error Messages -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Common Error Messages</h2>
    
    <div class="space-y-6">
        <div class="border border-red-200 rounded-lg p-4">
            <h3 class="font-semibold text-red-900 mb-2">SQLSTATE[42S22]: Column not found</h3>
            <p class="text-gray-600 mb-2"><strong>Cause:</strong> Database schema mismatch</p>
            <p class="text-gray-600 mb-2"><strong>Solution:</strong></p>
            <ul class="list-disc list-inside text-gray-600 space-y-1">
                <li>Run: <code class="bg-gray-200 px-1 rounded">php artisan migrate:fresh</code></li>
                <li>Check if all migrations have run</li>
                <li>Verify database table structure</li>
            </ul>
        </div>
        
        <div class="border border-yellow-200 rounded-lg p-4">
            <h3 class="font-semibold text-yellow-900 mb-2">Class 'DomPDF' not found</h3>
            <p class="text-gray-600 mb-2"><strong>Cause:</strong> PDF package not installed</p>
            <p class="text-gray-600 mb-2"><strong>Solution:</strong></p>
            <ul class="list-disc list-inside text-gray-600 space-y-1">
                <li>Run: <code class="bg-gray-200 px-1 rounded">composer require barryvdh/laravel-dompdf</code></li>
                <li>Clear cache: <code class="bg-gray-200 px-1 rounded">php artisan config:clear</code></li>
            </ul>
        </div>
        
        <div class="border border-blue-200 rounded-lg p-4">
            <h3 class="font-semibold text-blue-900 mb-2">Route not found</h3>
            <p class="text-gray-600 mb-2"><strong>Cause:</strong> URL doesn't exist or server not running</p>
            <p class="text-gray-600 mb-2"><strong>Solution:</strong></p>
            <ul class="list-disc list-inside text-gray-600 space-y-1">
                <li>Check URL spelling</li>
                <li>Ensure server is running: <code class="bg-gray-200 px-1 rounded">php artisan serve</code></li>
                <li>Clear route cache: <code class="bg-gray-200 px-1 rounded">php artisan route:clear</code></li>
            </ul>
        </div>
    </div>
</div>

<!-- Performance Issues -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Performance Issues</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Slow Loading Pages</h3>
            <div class="space-y-3">
                <div class="bg-yellow-50 rounded-lg p-3">
                    <h4 class="font-semibold text-yellow-900">Possible Causes:</h4>
                    <ul class="text-sm text-yellow-800 space-y-1">
                        <li>• Large number of records</li>
                        <li>• Slow internet connection</li>
                        <li>• Server overload</li>
                        <li>• Browser cache issues</li>
                    </ul>
                </div>
                <div class="bg-green-50 rounded-lg p-3">
                    <h4 class="font-semibold text-green-900">Solutions:</h4>
                    <ul class="text-sm text-green-800 space-y-1">
                        <li>• Clear browser cache</li>
                        <li>• Use search/filter features</li>
                        <li>• Close other browser tabs</li>
                        <li>• Restart browser</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Memory Issues</h3>
            <div class="space-y-3">
                <div class="bg-red-50 rounded-lg p-3">
                    <h4 class="font-semibold text-red-900">Warning Signs:</h4>
                    <ul class="text-sm text-red-800 space-y-1">
                        <li>• Pages freeze or crash</li>
                        <li>• "Out of memory" errors</li>
                        <li>• Very slow responses</li>
                        <li>• Browser becomes unresponsive</li>
                    </ul>
                </div>
                <div class="bg-blue-50 rounded-lg p-3">
                    <h4 class="font-semibold text-blue-900">Solutions:</h4>
                    <ul class="text-sm text-blue-800 space-y-1">
                        <li>• Restart browser</li>
                        <li>• Close unused tabs</li>
                        <li>• Use incognito/private mode</li>
                        <li>• Restart computer if needed</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- System Requirements -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">System Requirements</h2>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Server Requirements</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <ul class="space-y-2 text-gray-700">
                    <li>• <strong>PHP:</strong> 8.1 or higher</li>
                    <li>• <strong>Laravel:</strong> 11.x</li>
                    <li>• <strong>Database:</strong> MySQL 8.0+</li>
                    <li>• <strong>Web Server:</strong> Apache/Nginx</li>
                    <li>• <strong>Extensions:</strong> PDO, OpenSSL, Mbstring</li>
                </ul>
            </div>
        </div>
        
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Browser Requirements</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <ul class="space-y-2 text-gray-700">
                    <li>• <strong>Chrome:</strong> 90+ (recommended)</li>
                    <li>• <strong>Firefox:</strong> 88+</li>
                    <li>• <strong>Safari:</strong> 14+</li>
                    <li>• <strong>Edge:</strong> 90+</li>
                    <li>• <strong>JavaScript:</strong> Must be enabled</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Getting Help -->
<div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
    <h2 class="text-xl font-semibold text-blue-900 mb-4">Still Need Help?</h2>
    <p class="text-blue-800 mb-4">If you can't find a solution to your problem, try these steps:</p>
    <div class="space-y-3 text-blue-800">
        <p>1. <strong>Check the Documentation:</strong> Review relevant sections for your issue</p>
        <p>2. <strong>Restart Everything:</strong> Close browser, restart server, try again</p>
        <p>3. <strong>Check Browser Console:</strong> Press F12 and look for error messages</p>
        <p>4. <strong>Try Different Browser:</strong> Test if issue is browser-specific</p>
        <p>5. <strong>Check Server Logs:</strong> Look for error messages in Laravel logs</p>
    </div>
    
    <div class="mt-6 bg-blue-100 rounded-lg p-4">
        <h3 class="font-semibold text-blue-900 mb-2">Emergency Reset</h3>
        <p class="text-blue-800 mb-2">If system is completely broken, run these commands:</p>
        <div class="bg-blue-200 rounded p-2 font-mono text-sm text-blue-900">
            <p>php artisan migrate:fresh</p>
            <p>php artisan config:clear</p>
            <p>php artisan cache:clear</p>
            <p>php artisan serve</p>
        </div>
        <p class="text-sm text-blue-700 mt-2">⚠️ This will reset all data - use only as last resort</p>
    </div>
</div>
@endsection
