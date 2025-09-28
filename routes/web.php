<?php

use App\Http\Controllers\AccountsPayableController;
use App\Http\Controllers\AccountsReceivableController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Client management
    Route::resource('clients', ClientController::class);

    // Order management (formerly "request purchase")
    Route::resource('orders', OrderController::class);

    // Expense management
    Route::resource('expenses', ExpenseController::class);

    // Supplier management
    Route::resource('suppliers', SupplierController::class);

    // Invoice management
    Route::resource('invoices', InvoiceController::class);
    Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');
    Route::post('invoices/{invoice}/send-whatsapp', [InvoiceController::class, 'sendInvoiceViaWhatsApp'])->name('invoices.send-whatsapp');

    // Accounts Receivable
    Route::get('accounts-receivable', [AccountsReceivableController::class, 'index'])->name('accounts-receivable.index');
    Route::get('accounts-receivable/{client}', [AccountsReceivableController::class, 'show'])->name('accounts-receivable.show');
    Route::post('accounts-receivable/{client}/payment', [AccountsReceivableController::class, 'recordPayment'])->name('accounts-receivable.record-payment');

    // Accounts Payable
    Route::resource('accounts-payable', AccountsPayableController::class);
    Route::post('accounts-payable/{accounts_payable}/payment', [AccountsPayableController::class, 'recordPayment'])->name('accounts-payable.record-payment');

    // Quick Payment Routes
    Route::get('clients/{client}/quick-payment', [PaymentController::class, 'quickPayment'])->name('clients.quick-payment');
    Route::post('payments/quick-payment', [PaymentController::class, 'processQuickPayment'])->name('payments.quick-payment');
    Route::post('invoices/{invoice}/payment', [PaymentController::class, 'recordPayment'])->name('invoices.record-payment');

    // Reports
    Route::get('reports', [App\Http\Controllers\ReportsController::class, 'index'])->name('reports.index');
    Route::get('reports/profit-loss', [App\Http\Controllers\ReportsController::class, 'profitLoss'])->name('reports.profit-loss');

    // Documentation routes
    Route::get('/docs', [App\Http\Controllers\DocumentationController::class, 'index'])->name('docs.index');
    Route::get('/docs/{section}', [App\Http\Controllers\DocumentationController::class, 'show'])->name('docs.show');
});
