<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create New Order') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($riceItems->count() > 0)
                        <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
                            @csrf

                            <div id="order-items">
                                <div class="order-item mb-4 p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Rice Item</label>
                                            <select name="items[0][rice_item_id]" required
                                                class="rice-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 sm:text-sm"
                                                onchange="updatePrice(this)">
                                                <option value="">Select Rice</option>
                                                @foreach($riceItems as $rice)
                                                    <option value="{{ $rice->id }}" data-price="{{ $rice->price_per_kg }}" data-stock="{{ $rice->stock_quantity }}">
                                                        {{ $rice->name }} - ₱{{ number_format($rice->price_per_kg, 2) }}/kg (Stock: {{ number_format($rice->stock_quantity, 2) }} kg)
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Quantity (kg)</label>
                                            <input type="number" name="items[0][quantity]" required step="0.1" min="0.1"
                                                class="qty-input mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 sm:text-sm"
                                                placeholder="0.0" oninput="computeTotal(this)">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Subtotal</label>
                                            <div class="subtotal mt-1 py-2 px-3 bg-gray-100 dark:bg-gray-700 rounded-md text-sm text-gray-900 dark:text-gray-100 font-medium">₱0.00</div>
                                        </div>
                                        <div>
                                            <button type="button" onclick="removeItem(this)" class="text-red-600 hover:text-red-900 dark:text-red-400 text-sm font-medium" style="display:none;">Remove</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-6">
                                <button type="button" onclick="addItem()" class="inline-flex items-center px-3 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 transition ease-in-out duration-150">
                                    + Add Another Item
                                </button>
                            </div>

                            <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mb-6">
                                <div class="flex justify-end">
                                    <div class="text-lg font-bold text-gray-900 dark:text-gray-100">
                                        Grand Total: <span id="grandTotal">₱0.00</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-end space-x-3">
                                <a href="{{ route('orders.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 transition ease-in-out duration-150">
                                    Cancel
                                </a>
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Place Order
                                </button>
                            </div>
                        </form>
                    @else
                        <p class="text-gray-500 dark:text-gray-400 text-center py-8">No rice items with available stock. Please <a href="{{ route('rice.create') }}" class="text-indigo-600 underline">add rice items</a> first.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        let itemIndex = 1;

        function addItem() {
            const container = document.getElementById('order-items');
            const template = container.querySelector('.order-item').cloneNode(true);

            // Update names
            template.querySelector('.rice-select').name = `items[${itemIndex}][rice_item_id]`;
            template.querySelector('.qty-input').name = `items[${itemIndex}][quantity]`;
            template.querySelector('.rice-select').value = '';
            template.querySelector('.qty-input').value = '';
            template.querySelector('.subtotal').textContent = '₱0.00';
            template.querySelector('button[onclick="removeItem(this)"]').style.display = 'inline';

            container.appendChild(template);
            itemIndex++;
            updateRemoveButtons();
        }

        function removeItem(btn) {
            const item = btn.closest('.order-item');
            item.remove();
            calculateGrandTotal();
            updateRemoveButtons();
        }

        function updateRemoveButtons() {
            const items = document.querySelectorAll('.order-item');
            items.forEach((item, index) => {
                const removeBtn = item.querySelector('button[onclick="removeItem(this)"]');
                if (removeBtn) {
                    removeBtn.style.display = items.length > 1 ? 'inline' : 'none';
                }
            });
        }

        function updatePrice(select) {
            computeTotal(select.closest('.order-item').querySelector('.qty-input'));
        }

        function computeTotal(qtyInput) {
            const item = qtyInput.closest('.order-item');
            const select = item.querySelector('.rice-select');
            const subtotalDiv = item.querySelector('.subtotal');

            const selectedOption = select.options[select.selectedIndex];
            const price = selectedOption ? parseFloat(selectedOption.dataset.price) || 0 : 0;
            const qty = parseFloat(qtyInput.value) || 0;
            const subtotal = price * qty;

            subtotalDiv.textContent = '₱' + subtotal.toFixed(2);
            calculateGrandTotal();
        }

        function calculateGrandTotal() {
            let total = 0;
            document.querySelectorAll('.order-item').forEach(item => {
                const select = item.querySelector('.rice-select');
                const qtyInput = item.querySelector('.qty-input');
                const selectedOption = select.options[select.selectedIndex];
                const price = selectedOption ? parseFloat(selectedOption.dataset.price) || 0 : 0;
                const qty = parseFloat(qtyInput.value) || 0;
                total += price * qty;
            });
            document.getElementById('grandTotal').textContent = '₱' + total.toFixed(2);
        }
    </script>
</x-app-layout>
