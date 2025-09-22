<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\InvoiceController;

class AccountsReceivableController extends Controller
{
    /**
     * Display accounts receivable dashboard
     */
    public function index(Request $request)
    {
        $query = Client::with(['orders.invoice']);

        // Search by client name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $clients = $query->get();

        // Calculate receivables for each client
        $clientsWithReceivables = $clients->map(function ($client) {
            $totalInvoiced = $client->orders()
                ->whereHas('invoice')
                ->with('invoice')
                ->get()
                ->sum(function ($order) {
                    return $order->invoice->total_amount ?? 0;
                });

            $totalPaid = $client->orders()
                ->whereHas('invoice')
                ->with('invoice')
                ->get()
                ->sum(function ($order) {
                    return $order->invoice->paid_amount ?? 0;
                });

            $outstanding = $totalInvoiced - $totalPaid;

            $client->total_invoiced = $totalInvoiced;
            $client->total_paid = $totalPaid;
            $client->outstanding_amount = $outstanding;

            return $client;
        })->filter(function ($client) {
            return $client->total_invoiced > 0; // Only show clients with invoices
        });

        // Summary statistics
        $totalReceivables = $clientsWithReceivables->sum('outstanding_amount');
        $totalInvoiced = $clientsWithReceivables->sum('total_invoiced');
        $totalPaid = $clientsWithReceivables->sum('total_paid');

        return view('accounts-receivable.index', compact(
            'clientsWithReceivables',
            'totalReceivables',
            'totalInvoiced',
            'totalPaid'
        ));
    }

    /**
     * Show client statement
     */
    public function show(Client $client)
    {
        $client->load(['orders.invoice.payments', 'orders.orderItems.product']);

        // Get all orders with invoices
        $ordersWithInvoices = $client->orders()
            ->whereHas('invoice')
            ->with(['invoice.payments', 'orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate totals
        $totalInvoiced = $ordersWithInvoices->sum(function ($order) {
            return $order->invoice->total_amount ?? 0;
        });

        $totalPaid = $ordersWithInvoices->sum(function ($order) {
            return $order->invoice->paid_amount ?? 0;
        });

        $outstandingAmount = $totalInvoiced - $totalPaid;

        return view('accounts-receivable.show', compact(
            'client',
            'ordersWithInvoices',
            'totalInvoiced',
            'totalPaid',
            'outstandingAmount'
        ));
    }

    /**
     * Record payment for client
     */
    public function recordPayment(Request $request, Client $client)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank_transfer,check,mobile_money',
            'payment_date' => 'required|date',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $invoice = Invoice::findOrFail($request->invoice_id);

        // Check if payment amount doesn't exceed outstanding amount
        if ($request->amount > $invoice->outstanding_amount) {
            return back()->withErrors(['amount' => 'Payment amount cannot exceed outstanding amount.']);
        }

        DB::transaction(function () use ($request, $invoice) {
            // Create payment record
            $payment = Payment::create([
                'payable_type' => Invoice::class,
                'payable_id' => $invoice->id,
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'payment_date' => $request->payment_date,
                'reference_number' => $request->reference_number,
                'notes' => $request->notes,
            ]);

            // Update invoice amounts
            $invoice->paid_amount += $request->amount;
            $invoice->outstanding_amount -= $request->amount;

            // Update payment status
            if ($invoice->outstanding_amount <= 0) {
                $invoice->payment_status = 'paid';
            } elseif ($invoice->paid_amount > 0) {
                $invoice->payment_status = 'partial';
            }

            $invoice->save();
        });

        // Send WhatsApp notification about payment update
        $this->sendPaymentUpdateViaWhatsApp($invoice, $request->amount, $request->payment_method);

        return redirect()->route('accounts-receivable.show', $client)
            ->with('success', 'Payment recorded successfully! WhatsApp notification sent.');
    }

    /**
     * Send payment update notification via WhatsApp
     */
    private function sendPaymentUpdateViaWhatsApp(Invoice $invoice, $paymentAmount, $paymentMethod)
    {
        try {
            // Create an instance of InvoiceController to send WhatsApp message
            $invoiceController = new InvoiceController();

            // Reload invoice to get updated payment status
            $invoice->refresh();
            $invoice->load(['order.client', 'order.orderItems.product']);

            // Send payment update notification via WhatsApp
            $invoiceController->sendPaymentUpdateViaWhatsApp($invoice, $paymentAmount, $paymentMethod);

        } catch (\Exception $e) {
            // Log error but don't fail the payment recording
            \Log::error('Failed to send payment update via WhatsApp', [
                'invoice_id' => $invoice->id,
                'payment_amount' => $paymentAmount,
                'error' => $e->getMessage()
            ]);
        }
    }
}
