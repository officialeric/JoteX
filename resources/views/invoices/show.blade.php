@extends('layouts.dashboard')

@section('title', 'Invoice Details')

@section('head')
<style>
@media print {
    body * {
        visibility: hidden;
    }
    .printable-invoice, .printable-invoice * {
        visibility: visible;
    }
    .printable-invoice {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .no-print {
        display: none !important;
    }
    .print-header {
        display: block !important;
    }
}
.print-header {
    display: none;
}
</style>
@endsection

@section('content')
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('invoices.index') }}" 
               class="text-gray-500 hover:text-gray-700 transition duration-200">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Invoice {{ $invoice->invoice_number }}</h1>
                <p class="mt-1 text-sm text-gray-600">Invoice details and payment information</p>
            </div>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('invoices.edit', $invoice) }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit
            </a>
            <button onclick="window.print()"
                    class="no-print inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Print
            </button>
            <a href="{{ route('invoices.pdf', $invoice) }}"
               class="no-print inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-200">
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Download PDF
            </a>
            <form action="{{ route('invoices.send-whatsapp', $invoice) }}" method="POST" class="inline">
                @csrf
                <button type="submit"
                        class="no-print inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition duration-200"
                        onclick="return confirm('Send invoice notification via WhatsApp?')">
                    <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.097"/>
                    </svg>
                    Send WhatsApp
                </button>
            </form>
        </div>
    </div>
</div>

<div class="max-w-4xl">
    <div class="printable-invoice">
        <!-- Print Header (only visible when printing) -->
        <div class="print-header mb-8">
            <div class="text-center">
                <h1 class="text-3xl font-bold text-gray-900">{{ config('app.name', 'Business Management System') }}</h1>
                <p class="text-lg text-gray-600 mt-2">INVOICE</p>
            </div>
        </div>
    <!-- Invoice Header -->
    <div class="bg-white shadow rounded-lg mb-6">
        <div class="px-6 py-6">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- Invoice Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Invoice Information</h3>
                    <div class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Invoice Number</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-medium">{{ $invoice->invoice_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Invoice Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $invoice->invoice_date->format('F d, Y') }}</dd>
                        </div>
                        @if($invoice->due_date)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Due Date</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $invoice->due_date->format('F d, Y') }}</dd>
                            </div>
                        @endif
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Payment Status</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $invoice->payment_status_color }}">
                                    {{ ucfirst($invoice->payment_status) }}
                                </span>
                            </dd>
                        </div>
                    </div>
                </div>

                <!-- Supplier Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Supplier Information</h3>
                    <div class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Supplier Name</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $invoice->supplier->name }}</dd>
                        </div>
                        @if($invoice->supplier->contact_person)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Contact Person</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $invoice->supplier->contact_person }}</dd>
                            </div>
                        @endif
                        @if($invoice->supplier->phone_number)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Phone</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $invoice->supplier->phone_number }}</dd>
                            </div>
                        @endif
                        @if($invoice->supplier->email)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Email</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $invoice->supplier->email }}</dd>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    @if($invoice->order && $invoice->order->orderItems->count() > 0)
        <div class="bg-white shadow rounded-lg mb-6" id="invoice-items">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Invoice Items</h3>
                <p class="text-sm text-gray-600">Order #{{ $invoice->order->id }} - {{ $invoice->order->client->name }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Item
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Brand
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Unit
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Quantity
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Unit Price
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($invoice->order->orderItems as $item)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $item->product->brand }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $item->product->unit }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">
                                    {{ number_format($item->quantity) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">
                                    TSH {{ number_format($item->unit_price, 0, '.', ',') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right font-medium">
                                    TSH {{ number_format($item->total_price, 0, '.', ',') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Financial Details -->
    <div class="bg-white shadow rounded-lg mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Financial Breakdown</h3>
        </div>
        <div class="px-6 py-6">
            <div class="space-y-4">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Subtotal</span>
                    <span class="text-sm text-gray-900">TSH {{ number_format($invoice->subtotal, 0, '.', ',') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Commission Fee</span>
                    <span class="text-sm text-gray-900">TSH {{ number_format($invoice->commission_fee, 0, '.', ',') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Bank Charges</span>
                    <span class="text-sm text-gray-900">TSH {{ number_format($invoice->bank_charges, 0, '.', ',') }}</span>
                </div>
                <div class="border-t border-gray-200 pt-4">
                    <div class="flex justify-between">
                        <span class="text-base font-medium text-gray-900">Total Amount</span>
                        <span class="text-base font-medium text-gray-900">TSH {{ number_format($invoice->total_amount, 0, '.', ',') }}</span>
                    </div>
                </div>
                @if($invoice->paid_amount > 0)
                    <div class="flex justify-between">
                        <span class="text-sm text-green-600">Paid Amount</span>
                        <span class="text-sm text-green-600">TSH {{ number_format($invoice->paid_amount, 0, '.', ',') }}</span>
                    </div>
                @endif
                @if($invoice->outstanding_amount > 0)
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-red-600">Outstanding Amount</span>
                        <span class="text-sm font-medium text-red-600">TSH {{ number_format($invoice->outstanding_amount, 0, '.', ',') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Payment History -->
    @if($invoice->payments->count() > 0)
        <div class="bg-white shadow rounded-lg mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Payment History</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Amount
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Method
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Reference
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($invoice->payments as $payment)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $payment->payment_date->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    TSH {{ number_format($payment->amount, 0, '.', ',') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $payment->reference_number ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Notes -->
    @if($invoice->notes)
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Notes</h3>
            </div>
            <div class="px-6 py-6">
                <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $invoice->notes }}</p>
            </div>
        </div>
    @endif
    </div> <!-- Close printable-invoice -->
</div>
@endsection
