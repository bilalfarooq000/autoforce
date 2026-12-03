<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Quick Invoice — {{ $vehicle->registration_number }}</h2>
    </x-slot>

    @php
        $initialItems = [['description' => '', 'type' => 'labor', 'quantity' => 1, 'unit_price' => 0, 'warranty_months' => null]];
    @endphp

    <div class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="text-xs text-gray-500">Vehicle</div>
                    <div class="font-semibold text-gray-900">{{ $vehicle->registration_number }} — {{ $vehicle->make }} {{ $vehicle->model }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Customer</div>
                    <div class="font-semibold text-gray-900">{{ $vehicle->customer->name }}</div>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-3">No inspection or quotation needed — use this for a walk-in sale or quick job you want billed on the spot.</p>
        </div>

        <form method="POST" action="{{ route('staff.invoices.quick-store', $vehicle) }}"
              x-data="invoiceForm({{ Js::from($initialItems) }}, {{ Js::from($serviceTypes) }})" @submit="if (!items.length) $event.preventDefault()"
              class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
            @csrf

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left text-gray-500 text-xs font-semibold uppercase tracking-wide border-b border-gray-200">
                        <tr>
                            <th class="py-2 pr-2">Description</th>
                            <th class="py-2 px-2 w-28">Type</th>
                            <th class="py-2 px-2 w-20">Qty</th>
                            <th class="py-2 px-2 w-28">Unit Price</th>
                            <th class="py-2 px-2 w-28">Warranty (months)</th>
                            <th class="py-2 px-2 w-28 text-right">Amount</th>
                            <th class="py-2 pl-2 w-10"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in items" :key="index">
                            <tr class="border-t border-gray-100">
                                <td class="py-2 pr-2">
                                    <input type="text" :name="`items[${index}][description]`" x-model="item.description" placeholder="e.g. Engine oil change"
                                           class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500" required>
                                </td>
                                <td class="py-2 px-2">
                                    <select :name="`items[${index}][type]`" x-model="item.type" class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">
                                        <option value="part">Part</option>
                                        <option value="labor">Labor</option>
                                    </select>
                                </td>
                                <td class="py-2 px-2">
                                    <input type="number" min="1" :name="`items[${index}][quantity]`" x-model.number="item.quantity"
                                           class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500" required>
                                </td>
                                <td class="py-2 px-2">
                                    <input type="number" min="0" step="0.01" :name="`items[${index}][unit_price]`" x-model.number="item.unit_price" @focus="$el.select()"
                                           class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500" required>
                                </td>
                                <td class="py-2 px-2">
                                    <input type="number" min="0" :name="`items[${index}][warranty_months]`" x-model.number="item.warranty_months" placeholder="optional"
                                           class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">
                                </td>
                                <td class="py-2 px-2 text-right font-medium text-gray-900" x-text="formatMoney((item.quantity || 0) * (item.unit_price || 0))"></td>
                                <td class="py-2 pl-2 text-center">
                                    <button type="button" @click="removeRow(index)" x-show="items.length > 1"
                                            class="text-gray-400 hover:text-red-600" title="Remove row">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="addRow()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Row
                </button>

                <template x-if="serviceTypes.length">
                    <select @change="addFromServiceType($event.target.value); $event.target.value = ''"
                            class="rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">
                        <option value="">+ Add from Service Type…</option>
                        <template x-for="s in serviceTypes" :key="s.id">
                            <option :value="s.id" x-text="s.name + ' — PKR ' + Number(s.default_price).toLocaleString()"></option>
                        </template>
                    </select>
                </template>
            </div>

            <div class="flex justify-end">
                <div class="w-full sm:w-72 space-y-2 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span x-text="formatMoney(subtotal)"></span>
                    </div>
                    <div class="flex justify-between items-center text-gray-600">
                        <label for="discount_value">Discount</label>
                        <div class="flex items-center gap-1">
                            <select name="discount_type" x-model="discount_type" class="rounded-lg border-gray-300 text-xs focus:border-red-500 focus:ring-red-500">
                                <option value="fixed">PKR</option>
                                <option value="percent">%</option>
                            </select>
                            <input id="discount_value" name="discount_value" type="number" min="0" step="0.01" x-model.number="discount_value" @focus="$el.select()" class="w-20 rounded-lg border-gray-300 text-sm text-right focus:border-red-500 focus:ring-red-500">
                        </div>
                    </div>
                    <div class="flex justify-between text-red-600" x-show="discountAmount > 0">
                        <span>Discount applied</span>
                        <span x-text="'-' + formatMoney(discountAmount)"></span>
                    </div>
                    <div class="flex justify-between items-center text-gray-600">
                        <label for="tax">Tax (PKR)</label>
                        <input id="tax" name="tax" type="number" min="0" step="0.01" x-model.number="tax" @focus="$el.select()" class="w-28 rounded-lg border-gray-300 text-sm text-right focus:border-red-500 focus:ring-red-500">
                    </div>
                    <div class="flex justify-between text-base font-bold text-gray-900 pt-2 border-t border-gray-200">
                        <span>Total</span>
                        <span x-text="formatMoney(total)"></span>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('staff.customers.show', $vehicle->customer_id) }}" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                <x-primary-button>Create Invoice</x-primary-button>
            </div>
        </form>
    </div>

    <script>
        function invoiceForm(initialItems, serviceTypes) {
            return {
                items: initialItems,
                serviceTypes: serviceTypes,
                tax: 0,
                discount_type: 'fixed',
                discount_value: 0,
                addRow() {
                    this.items.push({ description: '', type: 'part', quantity: 1, unit_price: 0, warranty_months: null });
                },
                addFromServiceType(id) {
                    const service = this.serviceTypes.find(s => String(s.id) === String(id));
                    if (!service) return;
                    this.items.push({ description: service.name, type: service.type, quantity: 1, unit_price: Number(service.default_price), warranty_months: null });
                },
                removeRow(index) {
                    this.items.splice(index, 1);
                },
                get subtotal() {
                    return this.items.reduce((sum, item) => sum + ((item.quantity || 0) * (item.unit_price || 0)), 0);
                },
                get discountAmount() {
                    const raw = this.discount_type === 'percent'
                        ? this.subtotal * ((this.discount_value || 0) / 100)
                        : (this.discount_value || 0);

                    return Math.min(Math.max(raw, 0), this.subtotal);
                },
                get total() {
                    return (this.subtotal - this.discountAmount) + (this.tax || 0);
                },
                formatMoney(value) {
                    return 'PKR ' + Number(value || 0).toLocaleString('en-PK', { maximumFractionDigits: 2 });
                },
            };
        }
    </script>
</x-app-layout>
