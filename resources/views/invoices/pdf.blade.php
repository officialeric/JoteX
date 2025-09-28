<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .invoice-title {
            font-size: 18px;
            color: #666;
        }
        .invoice-info {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .invoice-info-left, .invoice-info-right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .invoice-info-right {
            text-align: right;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 10px;
            color: #333;
        }
        .info-item {
            margin-bottom: 5px;
        }
        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 100px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th,
        .items-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .items-table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .items-table .text-right {
            text-align: right;
        }
        .totals-section {
            float: right;
            width: 300px;
            margin-top: 20px;
        }
        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 5px 10px;
            border-bottom: 1px solid #eee;
        }
        .totals-table .total-row {
            font-weight: bold;
            border-top: 2px solid #333;
            border-bottom: 2px solid #333;
        }
        .payment-status {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-paid { background-color: #d4edda; color: #155724; }
        .status-partial { background-color: #fff3cd; color: #856404; }
        .status-unpaid { background-color: #f8d7da; color: #721c24; }
        .notes-section {
            margin-top: 40px;
            clear: both;
        }
        .notes-title {
            font-weight: bold;
            margin-bottom: 10px;
        }
        .notes-content {
            background-color: #f9f9f9;
            padding: 10px;
            border-left: 4px solid #007bff;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="company-name">{{ config('app.name', 'Business Management System') }}</div>
        <div class="invoice-title">INVOICE</div>
    </div>

    <!-- Invoice Information -->
    <div class="invoice-info">
        <div class="invoice-info-left">
            <div class="info-section">
                <div class="info-title">Invoice Information</div>
                <div class="info-item">
                    <span class="info-label">Invoice #:</span>
                    {{ $invoice->invoice_number }}
                </div>
                <div class="info-item">
                    <span class="info-label">Date:</span>
                    {{ $invoice->invoice_date->format('F d, Y') }}
                </div>
                @if($invoice->due_date)
                    <div class="info-item">
                        <span class="info-label">Due Date:</span>
                        {{ $invoice->due_date->format('F d, Y') }}
                    </div>
                @endif
                <div class="info-item">
                    <span class="info-label">Status:</span>
                    <span class="payment-status status-{{ $invoice->payment_status }}">
                        {{ ucfirst($invoice->payment_status) }}
                    </span>
                </div>
            </div>

            @if($invoice->order)
                <div class="info-section">
                    <div class="info-title">Order Information</div>
                    <div class="info-item">
                        <span class="info-label">Order #:</span>
                        {{ $invoice->order->id }}
                    </div>
                    <div class="info-item">
                        <span class="info-label">Client:</span>
                        {{ $invoice->order->client->name }}
                    </div>
                    <div class="info-item">
                        <span class="info-label">Phone:</span>
                        {{ $invoice->order->client->phone_number }}
                    </div>
                </div>
            @endif
        </div>

        <div class="invoice-info-right">
            <div class="info-section">
                <div class="info-title">Supplier Information</div>
                <div class="info-item">
                    <strong>{{ $invoice->supplier->name }}</strong>
                </div>
                @if($invoice->supplier->contact_person)
                    <div class="info-item">{{ $invoice->supplier->contact_person }}</div>
                @endif
                @if($invoice->supplier->phone_number)
                    <div class="info-item">{{ $invoice->supplier->phone_number }}</div>
                @endif
                @if($invoice->supplier->email)
                    <div class="info-item">{{ $invoice->supplier->email }}</div>
                @endif
                @if($invoice->supplier->address)
                    <div class="info-item">{{ $invoice->supplier->address }}</div>
                @endif
            </div>
        </div>
    </div>

    <!-- Items Table -->
    @if($invoice->order)
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Brand</th>
                    <th>Unit</th>
                    <th class="text-right">Quantity</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $invoice->order->item_name ?? 'N/A' }}</td>
                    <td>{{ $invoice->order->supplier->name ?? 'N/A' }}</td>
                    <td>Boxes</td>
                    <td class="text-right">{{ number_format($invoice->order->amount_of_boxes) }} boxes</td>
                    <td class="text-right">TSH {{ number_format($invoice->order->item_price, 0, '.', ',') }}</td>
                    <td class="text-right">TSH {{ number_format($invoice->order->subtotal, 0, '.', ',') }}</td>
                </tr>
                <tr>
                    <td colspan="3"><em>Total Items: {{ number_format($invoice->order->total_quantity) }}</em></td>
                    <td class="text-right"><em>{{ $invoice->order->quantity_per_box }} items/box</em></td>
                    <td class="text-right"><em>Commission: TSH {{ number_format($invoice->order->total_commission, 0, '.', ',') }}</em></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    @endif

    <!-- Totals -->
    <div class="totals-section">
        <table class="totals-table">
            <tr>
                <td>Subtotal:</td>
                <td class="text-right">TSH {{ number_format($invoice->subtotal, 0, '.', ',') }}</td>
            </tr>
            <tr>
                <td>Commission Fee:</td>
                <td class="text-right">TSH {{ number_format($invoice->commission_fee, 0, '.', ',') }}</td>
            </tr>
            <tr>
                <td>Bank Charges:</td>
                <td class="text-right">TSH {{ number_format($invoice->bank_charges, 0, '.', ',') }}</td>
            </tr>
            <tr class="total-row">
                <td><strong>Total Amount:</strong></td>
                <td class="text-right"><strong>TSH {{ number_format($invoice->total_amount, 0, '.', ',') }}</strong></td>
            </tr>
            @if($invoice->paid_amount > 0)
                <tr>
                    <td>Paid Amount:</td>
                    <td class="text-right" style="color: green;">TSH {{ number_format($invoice->paid_amount, 0, '.', ',') }}</td>
                </tr>
            @endif
            @if($invoice->outstanding_amount > 0)
                <tr>
                    <td><strong>Outstanding:</strong></td>
                    <td class="text-right" style="color: red;"><strong>TSH {{ number_format($invoice->outstanding_amount, 0, '.', ',') }}</strong></td>
                </tr>
            @endif
        </table>
    </div>

    <!-- Notes -->
    @if($invoice->notes)
        <div class="notes-section">
            <div class="notes-title">Notes:</div>
            <div class="notes-content">
                {{ $invoice->notes }}
            </div>
        </div>
    @endif

    <!-- Footer -->
    <div style="position: fixed; bottom: 20px; left: 20px; right: 20px; text-align: center; font-size: 10px; color: #666; border-top: 1px solid #ddd; padding-top: 10px;">
        Generated on {{ now()->format('F d, Y \a\t H:i') }} | {{ config('app.name', 'Business Management System') }}
    </div>
</body>
</html>
