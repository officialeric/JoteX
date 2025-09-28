@extends('layouts.dashboard')

@section('title', 'Edit Order')

@section('content')
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('orders.show', $order) }}" 
               class="text-gray-500 hover:text-gray-700 transition duration-200">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Edit Order #{{ $order->id }}</h1>
                <p class="mt-1 text-sm text-gray-600">Update order details for middleman transaction</p>
            </div>
        </div>
    </div>
</div>

<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Order Details</h3>
        </div>
        <div class="px-6 py-6">
            <form method="POST" action="{{ route('orders.update', $order) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Client Selection -->
                <div>
                    <label for="client_id" class="block text-sm font-medium text-gray-700 mb-2">Client *</label>
                    <select name="client_id" id="client_id" class="block w-full px-4 py-3 border @error('client_id') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">Select client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id', $order->client_id) == $client->id ? 'selected' : '' }}>
                                {{ $client->name }} - {{ $client->phone_number }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Supplier Selection -->
                <div>
                    <label for="supplier_id" class="block text-sm font-medium text-gray-700 mb-2">Supplier *</label>
                    <select name="supplier_id" id="supplier_id" class="block w-full px-4 py-3 border @error('supplier_id') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">Select supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id', $order->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('supplier_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Item Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="item_name" class="block text-sm font-medium text-gray-700 mb-2">Item Name *</label>
                        <input type="text" name="item_name" id="item_name" value="{{ old('item_name', $order->item_name) }}" class="block w-full px-4 py-3 border @error('item_name') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        @error('item_name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="item_price" class="block text-sm font-medium text-gray-700 mb-2">Price per Box (TSH) *</label>
                        <input type="number" name="item_price" id="item_price" value="{{ old('item_price', $order->item_price) }}" class="block w-full px-4 py-3 border @error('item_price') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" min="0" step="0.01" required>
                        @error('item_price')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Quantity Details -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="amount_of_boxes" class="block text-sm font-medium text-gray-700 mb-2">Number of Boxes *</label>
                        <input type="number" name="amount_of_boxes" id="amount_of_boxes" value="{{ old('amount_of_boxes', $order->amount_of_boxes) }}" class="block w-full px-4 py-3 border @error('amount_of_boxes') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" min="1" required>
                        @error('amount_of_boxes')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="quantity_per_box" class="block text-sm font-medium text-gray-700 mb-2">Items per Box *</label>
                        <input type="number" name="quantity_per_box" id="quantity_per_box" value="{{ old('quantity_per_box', $order->quantity_per_box) }}" class="block w-full px-4 py-3 border @error('quantity_per_box') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" min="1" required>
                        @error('quantity_per_box')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="commission_per_box" class="block text-sm font-medium text-gray-700 mb-2">Commission per Box (TSH) *</label>
                        <input type="number" name="commission_per_box" id="commission_per_box" value="{{ old('commission_per_box', $order->commission_per_box) }}" class="block w-full px-4 py-3 border @error('commission_per_box') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" min="0" step="0.01" required>
                        @error('commission_per_box')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Payment Method -->
                <div>
                    <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">Payment Method *</label>
                    <select name="payment_method" id="payment_method" class="block w-full px-4 py-3 border @error('payment_method') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">Select payment method</option>
                        <option value="cash" {{ old('payment_method', $order->payment_method) == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="bank_transfer" {{ old('payment_method', $order->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        <option value="check" {{ old('payment_method', $order->payment_method) == 'check' ? 'selected' : '' }}>Check</option>
                    </select>
                    @error('payment_method')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Optional Fields -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="discount" class="block text-sm font-medium text-gray-700 mb-2">Discount (TSH)</label>
                        <input type="number" name="discount" id="discount" value="{{ old('discount', $order->discount) }}" class="block w-full px-4 py-3 border @error('discount') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" min="0" step="0.01">
                        @error('discount')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                        <select name="status" id="status" class="block w-full px-4 py-3 border @error('status') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="pending" {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ old('status', $order->status) == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="complete" {{ old('status', $order->status) == 'complete' ? 'selected' : '' }}>Complete</option>
                        </select>
                        @error('status')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea name="notes" id="notes" rows="3" class="block w-full px-4 py-3 border @error('notes') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $order->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('orders.show', $order) }}" 
                       class="px-6 py-3 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                        Update Order
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Auto-calculate totals when quantities change
document.addEventListener('DOMContentLoaded', function() {
    const amountOfBoxes = document.getElementById('amount_of_boxes');
    const quantityPerBox = document.getElementById('quantity_per_box');
    const itemPrice = document.getElementById('item_price');
    const commissionPerBox = document.getElementById('commission_per_box');
    
    function updateCalculatedFields() {
        const boxes = parseInt(amountOfBoxes.value) || 0;
        const itemsPerBox = parseInt(quantityPerBox.value) || 0;
        const price = parseFloat(itemPrice.value) || 0;
        const commission = parseFloat(commissionPerBox.value) || 0;
        
        const totalQuantity = boxes * itemsPerBox;
        const subtotal = boxes * price;
        const totalCommission = boxes * commission;
        
        console.log('Calculated totals:', {
            totalQuantity,
            subtotal,
            totalCommission
        });
    }
    
    [amountOfBoxes, quantityPerBox, itemPrice, commissionPerBox].forEach(field => {
        field.addEventListener('input', updateCalculatedFields);
    });
    
    // Initial calculation
    updateCalculatedFields();
});
</script>
@endsection