@extends('layouts.dashboard')

@section('title', 'Create Order')

@section('content')
<div class="mb-8">
    <div class="flex items-center space-x-4">
        <a href="{{ route('orders.index') }}" 
           class="text-gray-500 hover:text-gray-700 transition duration-200">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Create New Order</h1>
            <p class="mt-1 text-sm text-gray-600">Create a new order for middleman transaction</p>
        </div>
    </div>
</div>

<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Order Details</h3>
        </div>
        <div class="px-6 py-6">
            <form method="POST" action="{{ route('orders.store') }}" class="space-y-6">
                @csrf

                <!-- Client Selection -->
                <div>
                    <label for="client_id" class="block text-sm font-medium text-gray-700 mb-2">Client *</label>
                    <select name="client_id" id="client_id" class="block w-full px-4 py-3 border @error('client_id') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">Select client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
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
                            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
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
                        <input type="text" name="item_name" id="item_name" value="{{ old('item_name') }}" class="block w-full px-4 py-3 border @error('item_name') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="e.g., Rice bags, Fertilizer" required>
                        @error('item_name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="item_price" class="block text-sm font-medium text-gray-700 mb-2">Price per Box (TSH) *</label>
                        <input type="number" name="item_price" id="item_price" value="{{ old('item_price') }}" class="block w-full px-4 py-3 border @error('item_price') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" min="0" step="0.01" placeholder="50000" required>
                        @error('item_price')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Quantity Details -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="amount_of_boxes" class="block text-sm font-medium text-gray-700 mb-2">Number of Boxes *</label>
                        <input type="number" name="amount_of_boxes" id="amount_of_boxes" value="{{ old('amount_of_boxes') }}" class="block w-full px-4 py-3 border @error('amount_of_boxes') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" min="1" placeholder="10" required>
                        @error('amount_of_boxes')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="quantity_per_box" class="block text-sm font-medium text-gray-700 mb-2">Items per Box *</label>
                        <input type="number" name="quantity_per_box" id="quantity_per_box" value="{{ old('quantity_per_box') }}" class="block w-full px-4 py-3 border @error('quantity_per_box') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" min="1" placeholder="50" required>
                        @error('quantity_per_box')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="commission_per_box" class="block text-sm font-medium text-gray-700 mb-2">Commission per Box (TSH) *</label>
                        <input type="number" name="commission_per_box" id="commission_per_box" value="{{ old('commission_per_box') }}" class="block w-full px-4 py-3 border @error('commission_per_box') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" min="0" step="0.01" placeholder="2500" required>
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
                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>Check</option>
                    </select>
                    @error('payment_method')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Optional Discount -->
                <div>
                    <label for="discount" class="block text-sm font-medium text-gray-700 mb-2">Discount (TSH)</label>
                    <input type="number" name="discount" id="discount" value="{{ old('discount', 0) }}" class="block w-full px-4 py-3 border @error('discount') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" min="0" step="0.01" placeholder="0">
                    <p class="mt-1 text-sm text-gray-500">Additional discount for client (optional)</p>
                    @error('discount')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea name="notes" id="notes" rows="3" class="block w-full px-4 py-3 border @error('notes') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Any additional notes about the order...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Order Summary -->
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <h4 class="text-md font-medium text-gray-900 mb-3">Order Summary</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Quantity:</span>
                            <span id="total-quantity" class="font-medium">0 items</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal:</span>
                            <span id="subtotal" class="font-medium">TSH 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Commission:</span>
                            <span id="total-commission" class="font-medium text-blue-600">TSH 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Bank Charges:</span>
                            <span id="bank-charges" class="font-medium">TSH 0</span>
                        </div>
                        <div class="border-t pt-2 flex justify-between font-semibold">
                            <span>Total Cost:</span>
                            <span id="total-cost">TSH 0</span>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('orders.index') }}" 
                       class="px-6 py-3 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                        Create Order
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
    const discount = document.getElementById('discount');
    
    function updateCalculatedFields() {
        const boxes = parseInt(amountOfBoxes.value) || 0;
        const itemsPerBox = parseInt(quantityPerBox.value) || 0;
        const price = parseFloat(itemPrice.value) || 0;
        const commission = parseFloat(commissionPerBox.value) || 0;
        const discountAmount = parseFloat(discount.value) || 0;
        
        const totalQuantity = boxes * itemsPerBox;
        const subtotal = boxes * price;
        const totalCommission = boxes * commission;
        const bankCharges = calculateBankCharges(subtotal + totalCommission);
        const totalCost = subtotal + totalCommission + bankCharges - discountAmount;
        
        // Update display
        document.getElementById('total-quantity').textContent = totalQuantity.toLocaleString() + ' items';
        document.getElementById('subtotal').textContent = 'TSH ' + subtotal.toLocaleString();
        document.getElementById('total-commission').textContent = 'TSH ' + totalCommission.toLocaleString();
        document.getElementById('bank-charges').textContent = 'TSH ' + bankCharges.toLocaleString();
        document.getElementById('total-cost').textContent = 'TSH ' + totalCost.toLocaleString();
    }
    
    function calculateBankCharges(totalCost) {
        if (totalCost >= 500000 && totalCost <= 599999) return 8000;
        if (totalCost >= 600000 && totalCost <= 2999999) return 12000;
        if (totalCost >= 3000000 && totalCost <= 4999999) return 14000;
        if (totalCost >= 5000000 && totalCost <= 9999999) return 17000;
        if (totalCost >= 10000000 && totalCost <= 25000000) return 19000;
        return 0;
    }
    
    // Add event listeners to all relevant fields
    [amountOfBoxes, quantityPerBox, itemPrice, commissionPerBox, discount].forEach(field => {
        field.addEventListener('input', updateCalculatedFields);
    });
    
    // Initial calculation
    updateCalculatedFields();
});
</script>
@endsection
