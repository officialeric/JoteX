@extends('layouts.dashboard')

@section('title', 'New Purchase Request')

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
            <h1 class="text-2xl font-semibold text-gray-900">New Purchase Request</h1>
            <p class="mt-1 text-sm text-gray-600">Create a new purchase request for a client.</p>
        </div>
    </div>
</div>

<div class="max-w-4xl">
    <form method="POST" action="{{ route('orders.store') }}" class="space-y-8">
        @csrf

        <!-- Client Information -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Client Information</h3>
            </div>
            <div class="px-6 py-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Client Selection -->
                    <div class="sm:col-span-2">
                        <label for="client_id" class="block text-sm font-medium text-gray-700 mb-2">Client *</label>
                        <select name="client_id" 
                                id="client_id" 
                                class="block w-full px-4 py-3 border @error('client_id') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                required>
                            <option value="">Select a client</option>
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

                    <!-- Payment Method -->
                    <div>
                        <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">Payment Method *</label>
                        <select name="payment_method" 
                                id="payment_method" 
                                class="block w-full px-4 py-3 border @error('payment_method') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                required>
                            <option value="">Select payment method</option>
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                            <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>Check</option>
                        </select>
                        @error('payment_method')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Commission Fee Per Box -->
                    <div>
                        <label for="commission_fee_per_box" class="block text-sm font-medium text-gray-700 mb-2">Commission Fee Per Box *</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">TSH</span>
                            </div>
                            <input type="number" 
                                   name="commission_fee_per_box" 
                                   id="commission_fee_per_box" 
                                   value="{{ old('commission_fee_per_box', 0) }}"
                                   class="block w-full pl-12 pr-4 py-3 border @error('commission_fee_per_box') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                   placeholder="0"
                                   min="0"
                                   max="5000"
                                   required>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Maximum 5,000 per box</p>
                        @error('commission_fee_per_box')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Selection -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Products</h3>
                    <button type="button" 
                            id="add-product" 
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-blue-600 bg-blue-100 hover:bg-blue-200 transition duration-200">
                        <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add Product
                    </button>
                </div>
            </div>
            <div class="px-6 py-6">
                <div id="products-container">
                    <!-- Product rows will be added here dynamically -->
                </div>
                @error('products')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Order Summary</h3>
            </div>
            <div class="px-6 py-6">
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Products Cost:</span>
                        <span class="text-sm font-medium text-gray-900" id="products-cost">TSH 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Commission Fee:</span>
                        <span class="text-sm font-medium text-gray-900" id="commission-fee">TSH 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Bank Charges:</span>
                        <span class="text-sm font-medium text-gray-900" id="bank-charges">TSH 0</span>
                    </div>
                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex justify-between">
                            <span class="text-base font-medium text-gray-900">Total Cost:</span>
                            <span class="text-base font-semibold text-gray-900" id="total-cost">TSH 0</span>
                        </div>
                    </div>
                </div>

                <!-- Discount (Internal Use) -->
                <div class="mt-6">
                    <label for="discount" class="block text-sm font-medium text-gray-700 mb-2">
                        Discount (Internal Profit Tracking)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">TSH</span>
                        </div>
                        <input type="number" 
                               name="discount" 
                               id="discount" 
                               value="{{ old('discount', 0) }}"
                               class="block w-full pl-12 pr-4 py-3 border @error('discount') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                               placeholder="0"
                               min="0">
                    </div>
                    <p class="mt-1 text-xs text-gray-500">This discount is for internal profit tracking only and will not appear on the invoice.</p>
                    @error('discount')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('orders.index') }}" 
               class="bg-white py-3 px-4 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                Cancel
            </a>
            <button type="submit" 
                    class="inline-flex justify-center py-3 px-4 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                Create Purchase Request
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const products = @json($products);
    const productsContainer = document.getElementById('products-container');
    const addProductBtn = document.getElementById('add-product');
    let productIndex = 0;

    // Add first product row on page load
    addProductRow();

    addProductBtn.addEventListener('click', function() {
        addProductRow();
    });

    function addProductRow() {
        const productRow = document.createElement('div');
        productRow.className = 'product-row grid grid-cols-1 gap-4 sm:grid-cols-4 items-end border-b border-gray-200 pb-4 mb-4';
        productRow.innerHTML = `
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Product</label>
                <select name="products[${productIndex}][product_id]" class="product-select block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" required>
                    <option value="">Select a product</option>
                    ${products.map(product => `<option value="${product.id}" data-price="${product.purchasing_price}" data-stock="${product.stock_quantity}" data-unit="${product.unit}">${product.name} - ${product.brand} (Stock: ${product.stock_quantity} ${product.unit})</option>`).join('')}
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                <input type="number" name="products[${productIndex}][quantity]" class="quantity-input block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" placeholder="0" min="1" required>
            </div>
            <div>
                <button type="button" class="remove-product w-full px-4 py-3 border border-red-300 text-sm font-medium rounded-lg text-red-700 bg-red-50 hover:bg-red-100 transition duration-200">
                    Remove
                </button>
            </div>
        `;

        productsContainer.appendChild(productRow);

        // Add event listeners
        const removeBtn = productRow.querySelector('.remove-product');
        const productSelect = productRow.querySelector('.product-select');
        const quantityInput = productRow.querySelector('.quantity-input');

        removeBtn.addEventListener('click', function() {
            if (productsContainer.children.length > 1) {
                productRow.remove();
                updateSummary();
            }
        });

        productSelect.addEventListener('change', updateSummary);
        quantityInput.addEventListener('input', updateSummary);

        productIndex++;
    }

    function updateSummary() {
        let productsCost = 0;
        let totalBoxes = 0;

        document.querySelectorAll('.product-row').forEach(row => {
            const select = row.querySelector('.product-select');
            const quantityInput = row.querySelector('.quantity-input');
            
            if (select.value && quantityInput.value) {
                const option = select.selectedOptions[0];
                const price = parseFloat(option.dataset.price);
                const quantity = parseInt(quantityInput.value);
                
                productsCost += price * quantity;
                totalBoxes += quantity;
            }
        });

        const commissionFeePerBox = parseFloat(document.getElementById('commission_fee_per_box').value) || 0;
        const commissionFee = Math.min(commissionFeePerBox * totalBoxes, 5000 * totalBoxes);
        const subtotal = productsCost + commissionFee;
        const bankCharges = calculateBankCharges(subtotal);
        const totalCost = subtotal + bankCharges;

        document.getElementById('products-cost').textContent = 'TSH ' + productsCost.toLocaleString('en-US');
        document.getElementById('commission-fee').textContent = 'TSH ' + commissionFee.toLocaleString('en-US');
        document.getElementById('bank-charges').textContent = 'TSH ' + bankCharges.toLocaleString('en-US');
        document.getElementById('total-cost').textContent = 'TSH ' + totalCost.toLocaleString('en-US');
    }

    function calculateBankCharges(totalCost) {
        if (totalCost >= 500000 && totalCost <= 599999) return 8000;
        if (totalCost >= 600000 && totalCost <= 2999999) return 12000;
        if (totalCost >= 3000000 && totalCost <= 4999999) return 14000;
        if (totalCost >= 5000000 && totalCost <= 9999999) return 17000;
        if (totalCost >= 10000000 && totalCost <= 25000000) return 19000;
        return 0;
    }

    document.getElementById('commission_fee_per_box').addEventListener('input', updateSummary);
});
</script>
@endsection
