<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Client;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Record payment for an invoice directly.
     */
    public function recordPayment(Request $request, Invoice $invoice)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank_transfer,check',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $amount = $request->amount;
        $outstandingAmount = $invoice->outstanding_amount;

        if ($amount > $outstandingAmount) {
            return response()->json(['error' => 'Payment amount cannot exceed outstanding amount'], 422);
        }

        // Create payment record
        $payment = $invoice->payments()->create([
            'amount' => $amount,
            'payment_method' => $request->payment_method,
            'payment_date' => $request->payment_date,
            'notes' => $request->notes,
            'reference_number' => 'PAY-' . str_pad($invoice->id, 4, '0', STR_PAD_LEFT) . '-' . now()->format('Ymd'),
        ]);

        // Update invoice payment status
        $newPaidAmount = $invoice->paid_amount + $amount;
        $newOutstandingAmount = $invoice->total_amount - $newPaidAmount;
        
        $paymentStatus = 'unpaid';
        if ($newOutstandingAmount == 0) {
            $paymentStatus = 'paid';
        } elseif ($newPaidAmount > 0) {
            $paymentStatus = 'partial';
        }

        $invoice->update([
            'paid_amount' => $newPaidAmount,
            'outstanding_amount' => $newOutstandingAmount,
            'payment_status' => $paymentStatus,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment recorded successfully',
            'payment' => $payment,
            'invoice' => $invoice->fresh()
        ]);
    }

    /**
     * Quick payment form for client orders.
     */
    public function quickPayment(Client $client)
    {
        $unpaidOrders = $client->unpaidOrders()->get();
        
        return view('payments.quick-payment', compact('client', 'unpaidOrders'));
    }

    /**
     * Process quick payment.
     */
    public function processQuickPayment(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank_transfer,check',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $invoice = Invoice::findOrFail($request->invoice_id);
        
        return $this->recordPayment($request, $invoice);
    }
}
