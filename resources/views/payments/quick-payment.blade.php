@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Quick Payment - {{ $client->name }}</h2>
        </div>

        <div class="p-6">
            @if($unpaidOrders && $unpaidOrders->count() > 0)
                <div class="space-y-4">
                    @foreach($unpaidOrders as $order)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="font-medium text-gray-900">Order #{{ $order->id }}</h3>
                                    <p class="text-sm text-gray-600">{{ $order->item_name ?? 'N/A' }}</p>
                                    <p class="text-sm text-gray-600">Supplier: {{ $order->supplier->name ?? 'N/A' }}</p>
                                    <p class="text-sm text-gray-600">
                                        Total: {{ number_format($order->total_cost, 2) }} TSh
                                    </p>
                                    @if($order->invoice)
                                        <p class="text-sm text-gray-600">
                                            Outstanding: {{ number_format($order->invoice->outstanding_amount, 2) }} TSh
                                        </p>
                                    @endif
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ $order->invoice->payment_status_color ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($order->invoice->payment_status ?? 'unknown') }}
                                    </span>
                                </div>
                            </div>

                            @if($order->invoice && $order->invoice->outstanding_amount > 0)
                                <form class="payment-form" data-invoice-id="{{ $order->invoice->id }}">
                                    @csrf
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Payment Amount
                                            </label>
                                            <input type="number" 
                                                   name="amount" 
                                                   step="0.01" 
                                                   max="{{ $order->invoice->outstanding_amount }}"
                                                   placeholder="0.00" 
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                   required>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Payment Method
                                            </label>
                                            <select name="payment_method" 
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                                    required>
                                                <option value="cash">Cash</option>
                                                <option value="bank_transfer">Bank Transfer</option>
                                                <option value="check">Check</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Payment Date
                                            </label>
                                            <input type="date" 
                                                   name="payment_date" 
                                                   value="{{ date('Y-m-d') }}"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                                   required>
                                        </div>
                                        <div class="flex items-end">
                                            <button type="submit" 
                                                    class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                Record Payment
                                            </button>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Notes (Optional)
                                        </label>
                                        <textarea name="notes" 
                                                  rows="2" 
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                  placeholder="Payment notes..."></textarea>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-gray-500">No unpaid orders found for this client.</p>
                    <a href="{{ route('clients.show', $client->id) }}" 
                       class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        Back to Client
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.payment-form');
    
    forms.forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            const invoiceId = form.dataset.invoiceId;
            
            try {
                const response = await fetch(`/invoices/${invoiceId}/payment`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': formData.get('_token')
                    }
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Payment recorded successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + (result.error || 'Unknown error occurred'));
                }
            } catch (error) {
                alert('Error recording payment: ' + error.message);
            }
        });
    });
});
</script>
@endsection