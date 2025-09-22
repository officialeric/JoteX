<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Twilio\Rest\Client;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Invoice::with(['order.client', 'supplier']);

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by supplier
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->where('invoice_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('invoice_date', '<=', $request->end_date);
        }

        // Search by invoice number
        if ($request->filled('search')) {
            $query->where('invoice_number', 'like', '%' . $request->search . '%');
        }

        $invoices = $query->orderBy('invoice_date', 'desc')->paginate(15);
        $suppliers = Supplier::orderBy('name')->get();
        $totalOutstanding = $query->sum('outstanding_amount');

        return view('invoices.index', compact('invoices', 'suppliers', 'totalOutstanding'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $suppliers = Supplier::orderBy('name')->get();

        // If order_id is provided, pre-fill from order
        $order = null;
        if ($request->filled('order_id')) {
            $order = Order::with(['client', 'orderItems.product'])->findOrFail($request->order_id);
        }

        return view('invoices.create', compact('suppliers', 'order'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'invoice_number' => 'required|string|unique:invoices,invoice_number',
            'order_id' => 'required|exists:orders,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'subtotal' => 'required|numeric|min:0',
            'commission_fee' => 'required|numeric|min:0',
            'bank_charges' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['outstanding_amount'] = $data['total_amount'];

        $invoice = Invoice::create($data);

        // Update the order to link it with this invoice
        Order::where('id', $request->order_id)->update(['invoice_id' => $invoice->id]);

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load(['order.client', 'order.orderItems.product', 'supplier', 'payments']);

        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        $suppliers = Supplier::orderBy('name')->get();
        $invoice->load(['order']);

        return view('invoices.edit', compact('invoice', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'invoice_number' => 'required|string|unique:invoices,invoice_number,' . $invoice->id,
            'supplier_id' => 'required|exists:suppliers,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'subtotal' => 'required|numeric|min:0',
            'commission_fee' => 'required|numeric|min:0',
            'bank_charges' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $data = $request->all();

        // Recalculate outstanding amount
        $data['outstanding_amount'] = $data['total_amount'] - $invoice->paid_amount;

        // Update payment status based on outstanding amount
        if ($data['outstanding_amount'] <= 0) {
            $data['payment_status'] = 'paid';
        } elseif ($invoice->paid_amount > 0) {
            $data['payment_status'] = 'partial';
        } else {
            $data['payment_status'] = 'unpaid';
        }

        $invoice->update($data);

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        // Check if invoice has payments
        if ($invoice->payments()->count() > 0) {
            return redirect()->route('invoices.index')
                ->with('error', 'Cannot delete invoice with existing payments.');
        }

        // Remove invoice reference from order
        if ($invoice->order) {
            $invoice->order->update(['invoice_id' => null]);
        }

        $invoice->delete();

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice deleted successfully!');
    }

    /**
     * Download invoice as PDF
     */
    public function downloadPdf(Invoice $invoice)
    {
        $invoice->load(['order.client', 'order.orderItems.product', 'supplier', 'payments']);

        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));

        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }

    /**
     * Send invoice PDF via WhatsApp using Twilio
     */
    public function sendInvoiceViaWhatsApp(Invoice $invoice, Request $request = null)
    {
        try {
            // Load invoice relationships
            $invoice->load(['order.client', 'order.orderItems.product', 'supplier', 'payments']);

            // Twilio credentials from .env
            $sid = env('TWILIO_ACCOUNT_SID');
            $token = env('TWILIO_AUTH_TOKEN');
            $fromNumber = env('TWILIO_wHATSAPP_NUMBER');
            $toNumber = '+255626370989';

            // Initialize Twilio client
            $twilio = new Client($sid, $token);

            // Determine payment status with appropriate emoji and message
            $paymentStatusInfo = $this->getPaymentStatusInfo($invoice);

            // Send WhatsApp message with invoice details including payment status
            $message = $twilio->messages->create(
                "whatsapp:{$toNumber}",
                [
                    "from" => "whatsapp:{$fromNumber}",
                    "body" => "📄 *Invoice Notification* 📄\n\n" .
                             "🔢 Invoice Number: {$invoice->invoice_number}\n" .
                             "👤 Client: {$invoice->order->client->name}\n" .
                             "💰 Total Amount: TSH " . number_format($invoice->total_amount) . "\n" .
                             "📅 Invoice Date: " . date('M d, Y', strtotime($invoice->invoice_date)) . "\n" .
                             "📋 Products: " . $invoice->order->orderItems->count() . " items\n\n" .
                             "💳 *Payment Status:* {$paymentStatusInfo['status']}\n" .
                             "💵 Paid Amount: TSH " . number_format($invoice->paid_amount) . "\n" .
                             "⚖️ Outstanding: TSH " . number_format($invoice->outstanding_amount) . "\n\n" .
                             $paymentStatusInfo['message']
                ]
            );

            Log::info('Invoice WhatsApp message sent successfully', [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'client_name' => $invoice->order->client->name,
                'amount' => $invoice->total_amount,
                'message_sid' => $message->sid,
                'to_number' => $toNumber
            ]);

            // If this is a manual request (from web interface), redirect with success message
            if ($request) {
                return redirect()->route('invoices.show', $invoice)
                    ->with('success', 'Invoice notification sent via WhatsApp successfully!');
            }

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send invoice via WhatsApp', [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'error' => $e->getMessage(),
                'to_number' => $toNumber ?? 'unknown'
            ]);

            // If this is a manual request (from web interface), redirect with error message
            if ($request) {
                return redirect()->route('invoices.show', $invoice)
                    ->with('error', 'Failed to send WhatsApp message: ' . $e->getMessage());
            }

            return false;
        }
    }

    /**
     * Get payment status information with appropriate emoji and message
     */
    private function getPaymentStatusInfo(Invoice $invoice)
    {
        $status = $invoice->payment_status ?? 'unpaid';

        switch ($status) {
            case 'paid':
                return [
                    'status' => '✅ PAID',
                    'message' => "🎉 *Payment Complete!*\nThank you for your payment. This invoice has been fully settled."
                ];

            case 'partial':
                $percentage = ($invoice->paid_amount / $invoice->total_amount) * 100;
                return [
                    'status' => '🟡 PARTIALLY PAID (' . round($percentage, 1) . '%)',
                    'message' => "⏳ *Partial Payment Received*\nRemaining balance: TSH " . number_format($invoice->outstanding_amount) . "\nPlease complete the payment when convenient."
                ];

            case 'unpaid':
            default:
                $dueDate = $invoice->due_date ? date('M d, Y', strtotime($invoice->due_date)) : 'Not specified';
                $isOverdue = $invoice->due_date && strtotime($invoice->due_date) < time();

                if ($isOverdue) {
                    return [
                        'status' => '🔴 OVERDUE',
                        'message' => "⚠️ *Payment Overdue*\nDue date was: {$dueDate}\nPlease arrange payment as soon as possible."
                    ];
                } else {
                    return [
                        'status' => '🟠 UNPAID',
                        'message' => "📋 *Payment Pending*\nDue date: {$dueDate}\nPlease process payment by the due date."
                    ];
                }
        }
    }

    /**
     * Send payment update notification via WhatsApp
     */
    public function sendPaymentUpdateViaWhatsApp(Invoice $invoice, $paymentAmount, $paymentMethod)
    {
        try {
            // Load invoice relationships
            $invoice->load(['order.client', 'order.orderItems.product', 'supplier', 'payments']);

            // Twilio credentials from .env
            $sid = env('TWILIO_ACCOUNT_SID');
            $token = env('TWILIO_AUTH_TOKEN');
            $fromNumber = env('TWILIO_wHATSAPP_NUMBER');
            $toNumber = '+255626370989';

            // Initialize Twilio client
            $twilio = new Client($sid, $token);

            // Determine payment status with appropriate emoji and message
            $paymentStatusInfo = $this->getPaymentStatusInfo($invoice);

            // Format payment method
            $methodFormatted = ucwords(str_replace('_', ' ', $paymentMethod));

            // Send WhatsApp message with payment update
            $message = $twilio->messages->create(
                "whatsapp:{$toNumber}",
                [
                    "from" => "whatsapp:{$fromNumber}",
                    "body" => "💳 *Payment Received* 💳\n\n" .
                             "🔢 Invoice: {$invoice->invoice_number}\n" .
                             "👤 Client: {$invoice->order->client->name}\n" .
                             "💰 Payment Amount: TSH " . number_format($paymentAmount) . "\n" .
                             "💳 Method: {$methodFormatted}\n" .
                             "📅 Date: " . date('M d, Y') . "\n\n" .
                             "📊 *Updated Status:* {$paymentStatusInfo['status']}\n" .
                             "💵 Total Paid: TSH " . number_format($invoice->paid_amount) . "\n" .
                             "⚖️ Outstanding: TSH " . number_format($invoice->outstanding_amount) . "\n\n" .
                             $paymentStatusInfo['message']
                ]
            );

            Log::info('Payment update WhatsApp message sent successfully', [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'payment_amount' => $paymentAmount,
                'payment_method' => $paymentMethod,
                'message_sid' => $message->sid,
                'to_number' => $toNumber
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send payment update via WhatsApp', [
                'invoice_id' => $invoice->id,
                'payment_amount' => $paymentAmount,
                'error' => $e->getMessage(),
                'to_number' => $toNumber ?? 'unknown'
            ]);

            return false;
        }
    }
}
