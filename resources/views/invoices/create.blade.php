@extends('layouts.dashboard')

@section('title', 'Create Invoice')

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
                <h1 class="text-2xl font-semibold text-gray-900">Create New Invoice</h1>
                <p class="mt-1 text-sm text-gray-600">Generate invoice for completed order</p>
            </div>
        </div>
    </div>
</div>

<div class="max-w-4xl">
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-6">
            <form method="POST" action="{{ route('invoices.store') }}" class="space-y-6">
                @csrf

                @if($order)
                    <!-- Order Information (Pre-filled) -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h3 class="text-lg font-medium text-blue-900 mb-2">Order Information</h3>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <span class="text-sm font-medium text-blue-700">Client:</span>
                                <span class="text-sm text-blue-900">{{ $order->client->name }}</span>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-blue-700">Order Total:</span>
                                <span class="text-sm text-blue-900">TSH {{ number_format($order->total_cost, 0, '.', ',') }}</span>
                            </div>
                        </div>
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Invoice Number -->
                    <div>
                        <label for="invoice_number" class="block text-sm font-medium text-gray-700 mb-2">Invoice Number *</label>
                        <input type="text" 
                               name="invoice_number" 
                               id="invoice_number" 
                               value="{{ old('invoice_number', 'INV-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT)) }}"
                               class="block w-full px-4 py-3 border @error('invoice_number') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                               required>
                        @error('invoice_number')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Supplier -->
                    <div>
                        <label for="supplier_id" class="block text-sm font-medium text-gray-700 mb-2">Supplier *</label>
                        <select name="supplier_id" 
                                id="supplier_id" 
                                class="block w-full px-4 py-3 border @error('supplier_id') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                required>
                            <option value="">Select Supplier</option>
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
                </div>

                @if(!$order)
                    <!-- Order Selection (if not pre-filled) -->
                    <div>
                        <label for="order_id" class="block text-sm font-medium text-gray-700 mb-2">Order *</label>
                        <select name="order_id" 
                                id="order_id" 
                                class="block w-full px-4 py-3 border @error('order_id') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                required>
                            <option value="">Select Order</option>
                            <!-- Orders will be populated via JavaScript based on supplier selection -->
                        </select>
                        @error('order_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Invoice Date -->
                    <div>
                        <label for="invoice_date" class="block text-sm font-medium text-gray-700 mb-2">Invoice Date *</label>
                        <input type="date" 
                               name="invoice_date" 
                               id="invoice_date" 
                               value="{{ old('invoice_date', date('Y-m-d')) }}"
                               class="block w-full px-4 py-3 border @error('invoice_date') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                               required>
                        @error('invoice_date')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Due Date -->
                    <div>
                        <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">Due Date</label>
                        <input type="date" 
                               name="due_date" 
                               id="due_date" 
                               value="{{ old('due_date') }}"
                               class="block w-full px-4 py-3 border @error('due_date') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                        @error('due_date')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Financial Details -->
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Financial Details</h3>
                    
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- Subtotal -->
                        <div>
                            <label for="subtotal" class="block text-sm font-medium text-gray-700 mb-2">Subtotal *</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">TSH</span>
                                </div>
                                <input type="number" 
                                       name="subtotal" 
                                       id="subtotal" 
                                       value="{{ old('subtotal', $order ? $order->subtotal : '') }}"
                                       class="block w-full pl-12 pr-4 py-3 border @error('subtotal') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                       step="0.01"
                                       required>
                            </div>
                            @error('subtotal')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Commission Fee -->
                        <div>
                            <label for="commission_fee" class="block text-sm font-medium text-gray-700 mb-2">Commission Fee *</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">TSH</span>
                                </div>
                                <input type="number" 
                                       name="commission_fee" 
                                       id="commission_fee" 
                                       value="{{ old('commission_fee', $order ? $order->total_commission_fee : '') }}"
                                       class="block w-full pl-12 pr-4 py-3 border @error('commission_fee') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                       step="0.01"
                                       required>
                            </div>
                            @error('commission_fee')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Bank Charges -->
                        <div>
                            <label for="bank_charges" class="block text-sm font-medium text-gray-700 mb-2">Bank Charges *</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">TSH</span>
                                </div>
                                <input type="number" 
                                       name="bank_charges" 
                                       id="bank_charges" 
                                       value="{{ old('bank_charges', $order ? $order->bank_charge : '') }}"
                                       class="block w-full pl-12 pr-4 py-3 border @error('bank_charges') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                       step="0.01"
                                       required>
                            </div>
                            @error('bank_charges')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Total Amount -->
                        <div>
                            <label for="total_amount" class="block text-sm font-medium text-gray-700 mb-2">Total Amount *</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">TSH</span>
                                </div>
                                <input type="number" 
                                       name="total_amount" 
                                       id="total_amount" 
                                       value="{{ old('total_amount', $order ? $order->total_cost : '') }}"
                                       class="block w-full pl-12 pr-4 py-3 border @error('total_amount') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                       step="0.01"
                                       required>
                            </div>
                            @error('total_amount')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea name="notes" 
                              id="notes" 
                              rows="3"
                              class="block w-full px-4 py-3 border @error('notes') border-red-300 @else border-gray-300 @enderror rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                              placeholder="Additional notes for the invoice">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="pt-6 border-t border-gray-200">
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('invoices.index') }}" 
                           class="bg-white py-3 px-4 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="inline-flex justify-center py-3 px-4 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                            Create Invoice
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
