<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Order Details') }} - #{{ $order->id }}
            </h2>
            <a href="{{ route('orders.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 transition ease-in-out duration-150">
                Back to Orders
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Order Information</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Order #:</span>
                            <p class="font-medium text-gray-900 dark:text-gray-100">#{{ $order->id }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Customer:</span>
                            <p class="font-medium text-gray-900 dark:text-gray-100">{{ $order->user->name }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Date:</span>
                            <p class="font-medium text-gray-900 dark:text-gray-100">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Status:</span>
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">{{ ucfirst($order->status) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Order Items</h3>
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rice Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price/kg</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty (kg)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($order->items as $item)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ $item->riceItem->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">₱{{ number_format($item->price_per_kg, 2) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ number_format($item->quantity, 2) }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">₱{{ number_format($item->total_price, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t-2">
                                <td colspan="3" class="px-6 py-4 text-right font-bold text-gray-900 dark:text-gray-100">Grand Total:</td>
                                <td class="px-6 py-4 font-bold text-gray-900 dark:text-gray-100">₱{{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Payment</h3>
                    @if($order->payment)
                    <div class="grid grid-cols-2 gap-4">
                        <div><span class="text-sm text-gray-500">Amount:</span><p class="font-medium text-gray-900 dark:text-gray-100">₱{{ number_format($order->payment->amount, 2) }}</p></div>
                        <div><span class="text-sm text-gray-500">Method:</span><p class="font-medium text-gray-900 dark:text-gray-100">{{ ucfirst(str_replace('_',' ',$order->payment->payment_method)) }}</p></div>
                        <div><span class="text-sm text-gray-500">Status:</span><span class="px-2 py-1 rounded-full text-xs font-medium {{ $order->payment->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ ucfirst($order->payment->status) }}</span></div>
                        @if($order->payment->paid_at)<div><span class="text-sm text-gray-500">Paid At:</span><p class="font-medium text-gray-900 dark:text-gray-100">{{ $order->payment->paid_at->format('M d, Y h:i A') }}</p></div>@endif
                    </div>
                    @else
                    <p class="text-gray-500">No payment yet.</p>
                    <a href="{{ route('payments.create', $order) }}" class="mt-3 inline-flex items-center px-4 py-2 bg-green-600 rounded-md text-xs text-white uppercase font-semibold hover:bg-green-700 transition">Process Payment</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
