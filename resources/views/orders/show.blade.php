@extends('layouts.dashboard')

@section('title', 'Order Details')

@section('content')
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('orders.index') }}" 
               class="text-gray-500 hover:text-gray-700 transition duration-200">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Order #{{ $order->id }}</h1>
                <p class="mt-1 text-sm text-gray-600">{{ $order->created_at->format('M d, Y \a\t H:i') }}</p>
                @if($order->invoice)
                    <p class="mt-1 text-sm text-blue-600">
                        Invoice:
                        <a href="{{ route('invoices.show', $order->invoice) }}" class="font-medium hover:text-blue-900">
                            {{ $order->invoice->invoice_number }}
                        </a>
                    </p>
                @endif
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <span class="inline-flex items-center px-3 py-2 rounded-full text-sm font-medium {{ $order->status_color }}">
                {{ ucfirst($order->status) }}
            </span>
            
            @if(in_array($order->status, ['pending', 'processing']))
                <a href="{{ route('orders.edit', $order) }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                    <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit Order
                </a>

                <form action="{{ route('orders.update', $order) }}" method="POST" class="inline">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="processing">
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-yellow-600 hover:bg-yellow-700 transition duration-200">
                        Mark as Processing
                    </button>
                </form>
            @endif
            
            @if($order->status === 'processing')
                <form action="{{ route('orders.update', $order) }}" method="POST" class="inline">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="complete">
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-green-600 hover:bg-green-700 transition duration-200">
                        Mark as Complete
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Order Information -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Client Information -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Client Information</h3>
            </div>
            <div class="px-6 py-4 space-y-3">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $order->client->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $order->client->phone_number }}</dd>
                </div>
                @if($order->client->email)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $order->client->email }}</dd>
                    </div>
                @endif
                <div>
                    <dt class="text-sm font-medium text-gray-500">Address</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $order->client->address }}</dd>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Order Summary</h3>
            </div>
            <div class="px-6 py-4 space-y-3">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Payment Method:</span>
                    <span class="text-sm font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Products Cost:</span>
                    <span class="text-sm font-medium text-gray-900">TSH {{ number_format($order->subtotal, 0, '.', ',') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Commission Fee:</span>
                    <span class="text-sm font-medium text-gray-900">TSH {{ number_format($order->total_commission_fee, 0, '.', ',') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Bank Charges:</span>
                    <span class="text-sm font-medium text-gray-900">TSH {{ number_format($order->bank_charge, 0, '.', ',') }}</span>
                </div>
                @if($order->discount > 0)
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Discount (Internal):</span>
                        <span class="text-sm font-medium text-green-600">TSH {{ number_format($order->discount, 0, '.', ',') }}</span>
                    </div>
                @endif
                <div class="border-t border-gray-200 pt-3">
                    <div class="flex justify-between">
                        <span class="text-base font-medium text-gray-900">Total Cost:</span>
                        <span class="text-base font-semibold text-gray-900">TSH {{ $order->formatted_total_cost }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="lg:col-span-2">
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Order Details</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Item
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Supplier
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Boxes
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Items/Box
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total Items
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Commission/Box
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $order->item_name ?? 'N/A' }}</div>
                                <div class="text-sm text-gray-500">TSH {{ number_format($order->item_price, 0, '.', ',') }} per box</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $order->supplier->name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $order->amount_of_boxes }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $order->quantity_per_box }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $order->total_quantity }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                TSH {{ number_format($order->commission_per_box, 0, '.', ',') }}
                            </td>
                        </tr>
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-sm font-medium text-gray-900 text-right">
                                Subtotal (to Supplier):
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                TSH {{ number_format($order->subtotal, 0, '.', ',') }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-sm font-medium text-gray-900 text-right">
                                Total Commission:
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                TSH {{ number_format($order->total_commission, 0, '.', ',') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>


    </div>
</div>
@endsection
