@extends('layouts.dashboard')

@section('content')
<div x-data="{ 
    openModal: false, 
    selectedOrder: null,
    viewOrder(order) {
        this.selectedOrder = order;
        this.openModal = true;
    }
}">
    <!-- Header -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Order Management</h1>
            <p class="text-gray-500">Monitor incoming orders, prepare items, and update fulfillment statuses.</p>
        </div>
        <div class="flex space-x-3">
            <a href="/dashboard/pos" class="bg-orange-500 text-white px-6 py-3 rounded-2xl font-bold hover:bg-orange-600 transition shadow-lg shadow-orange-100 flex items-center">
                <i class="fa-solid fa-plus mr-2"></i> New POS Order
            </a>
        </div>
    </div>

    <!-- Status Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="text-gray-400 text-xs font-bold uppercase mb-2">Pending Payments</div>
            <div class="text-3xl font-bold text-orange-600">{{ $orders->where('status', 'pending')->count() }}</div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="text-gray-400 text-xs font-bold uppercase mb-2">In Preparation</div>
            <div class="text-3xl font-bold text-blue-600">{{ $orders->where('status', 'processing')->count() }}</div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="text-gray-400 text-xs font-bold uppercase mb-2">Ready for Pickup</div>
            <div class="text-3xl font-bold text-green-600">{{ $orders->where('status', 'ready')->count() }}</div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="text-gray-400 text-xs font-bold uppercase mb-2">Completed Today</div>
            <div class="text-3xl font-bold text-coffee-dark">{{ $orders->where('status', 'completed')->count() }}</div>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 text-green-800 rounded-xl font-bold border border-green-100">
        {{ session('success') }}
    </div>
    @endif

    <!-- Orders Table -->
    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center">
            <h3 class="font-bold text-lg text-gray-800">All Orders</h3>
            <span class="text-xs text-gray-400 font-bold">Click any row to view items</span>
        </div>
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Order ID</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Items</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Payment</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-50 transition cursor-pointer" @click="viewOrder({{ $order->toJson() }})">
                    <td class="px-6 py-4 font-bold text-orange-600">#ORD-{{ $order->id }}</td>
                    <td class="px-6 py-4">
                        <div class="font-semibold text-gray-800 flex items-center">
                            {{ $order->customer_name ?? $order->user->name }}
                            @if($order->table_number)
                                <span class="ml-2 px-2 py-0.5 bg-orange-100 text-orange-700 text-[10px] rounded font-bold uppercase tracking-wider"><i class="fa-solid fa-chair mr-1"></i>{{ $order->table_number }}</span>
                            @endif
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }}</div>
                        @if($order->notes)
                            <div class="text-[10px] text-gray-500 italic mt-1 max-w-[200px] truncate" title="{{ $order->notes }}"><i class="fa-regular fa-comment-dots mr-1"></i>{{ $order->notes }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-semibold text-gray-600">
                            {{ $order->items->sum('quantity') }} items
                        </span>
                    </td>
                    <td class="px-6 py-4 font-bold text-coffee-dark">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $order->payment_method == 'cash' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                            {{ strtoupper($order->payment_method) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                            {{ $order->status == 'pending' ? 'bg-amber-100 text-amber-700' : '' }}
                            {{ $order->status == 'paid' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $order->status == 'processing' ? 'bg-indigo-100 text-indigo-700' : '' }}
                            {{ $order->status == 'ready' ? 'bg-emerald-100 text-emerald-700' : '' }}
                            {{ $order->status == 'completed' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $order->status == 'cancelled' ? 'bg-red-100 text-red-700' : '' }}
                        ">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right" @click.stop>
                        <div class="flex items-center justify-end space-x-2">
                            <!-- Quick action buttons depending on status -->
                            @if($order->status == 'pending')
                            <form action="/dashboard/orders/{{ $order->id }}/pay" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="paid">
                                <button class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-green-700 transition shadow-sm">
                                    Accept Cash
                                </button>
                            </form>
                            @elseif($order->status == 'paid')
                            <form action="/dashboard/orders/{{ $order->id }}/status" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="processing">
                                <button class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-blue-700 transition shadow-sm">
                                    Prepare Order
                                </button>
                            </form>
                            @elseif($order->status == 'processing')
                            <form action="/dashboard/orders/{{ $order->id }}/status" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="ready">
                                <button class="bg-indigo-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-indigo-700 transition shadow-sm">
                                    Ready to Serve
                                </button>
                            </form>
                            @elseif($order->status == 'ready')
                            <form action="/dashboard/orders/{{ $order->id }}/status" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="completed">
                                <button class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-green-700 transition shadow-sm">
                                    Complete
                                </button>
                            </form>
                            @else
                            <span class="text-xs text-gray-400 font-semibold">No Actions</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-12 text-center text-gray-400">
                        No orders found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Order Detail Modal -->
    <div x-show="openModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm" @click.away="openModal = false">
        <div class="bg-white rounded-[2rem] w-full max-w-2xl p-8 shadow-2xl overflow-hidden border border-gray-100 max-h-[90vh] flex flex-col" @click.stop>
            <!-- Modal Header -->
            <div class="flex justify-between items-center pb-6 border-b">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800" x-text="'Order Detail ' + (selectedOrder ? '#ORD-' + selectedOrder.id : '')"></h3>
                    <p class="text-xs text-gray-400 mt-1" x-text="selectedOrder ? 'Placed at ' + new Date(selectedOrder.created_at).toLocaleString('id-ID') : ''"></p>
                </div>
                <button @click="openModal = false" class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fa-solid fa-xmark text-2xl"></i>
                </button>
            </div>

            <!-- Modal Content (Scrollable) -->
            <div class="flex-1 overflow-y-auto py-6 space-y-6">
                <!-- User Info & Meta -->
                <div class="grid grid-cols-2 gap-4 bg-gray-50 p-6 rounded-2xl text-sm">
                    <div>
                        <div class="text-gray-400 text-xs font-bold uppercase mb-1">Customer</div>
                        <div class="font-bold text-gray-800" x-text="selectedOrder ? (selectedOrder.customer_name || (selectedOrder.user ? selectedOrder.user.name : 'Guest')) : ''"></div>
                        <div class="text-xs text-gray-500" x-text="selectedOrder && selectedOrder.user ? selectedOrder.user.email : ''"></div>
                        <template x-if="selectedOrder && selectedOrder.table_number">
                            <div class="mt-2">
                                <span class="px-2.5 py-1 bg-orange-100 text-orange-700 text-[10px] rounded-lg font-bold uppercase tracking-wider">
                                    <i class="fa-solid fa-chair mr-1"></i><span x-text="selectedOrder.table_number"></span>
                                </span>
                            </div>
                        </template>
                    </div>
                    <div>
                        <div class="text-gray-400 text-xs font-bold uppercase mb-1">Payment info</div>
                        <div class="font-bold text-gray-800 text-xs">
                            Method: <span class="uppercase text-orange-600" x-text="selectedOrder ? selectedOrder.payment_method : ''"></span>
                        </div>
                        <div class="font-bold text-gray-800 text-xs mt-1">
                            Status: <span class="uppercase text-orange-600" x-text="selectedOrder ? selectedOrder.status : ''"></span>
                        </div>
                    </div>
                </div>

                <!-- Order Notes -->
                <template x-if="selectedOrder && selectedOrder.notes">
                    <div class="bg-amber-50/50 border border-amber-100 p-4 rounded-2xl text-sm">
                        <div class="text-amber-700 text-xs font-bold uppercase mb-1 flex items-center">
                            <i class="fa-regular fa-comment-dots mr-1.5"></i> Catatan Pelanggan
                        </div>
                        <div class="text-gray-700 italic" x-text="selectedOrder.notes"></div>
                    </div>
                </template>

                <!-- Items list -->
                <div>
                    <h4 class="font-bold text-gray-800 mb-4">Ordered Items</h4>
                    <div class="border border-gray-100 rounded-2xl overflow-hidden">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50 text-xs font-bold uppercase text-gray-500 border-b">
                                <tr>
                                    <th class="px-6 py-3">Product</th>
                                    <th class="px-6 py-3 text-center">Qty</th>
                                    <th class="px-6 py-3 text-right">Price</th>
                                    <th class="px-6 py-3 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y text-sm">
                                <template x-if="selectedOrder && selectedOrder.items">
                                    <template x-for="item in selectedOrder.items" :key="item.id">
                                        <tr class="text-gray-700">
                                            <td class="px-6 py-3 font-bold" x-text="item.product ? item.product.name : 'Unknown'"></td>
                                            <td class="px-6 py-3 text-center" x-text="item.quantity"></td>
                                            <td class="px-6 py-3 text-right" x-text="'Rp ' + parseInt(item.price).toLocaleString('id-ID')"></td>
                                            <td class="px-6 py-3 text-right font-bold" x-text="'Rp ' + (item.price * item.quantity).toLocaleString('id-ID')"></td>
                                        </tr>
                                    </template>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Total -->
                <div class="flex justify-between items-center text-xl font-bold border-t pt-6">
                    <span class="text-gray-500">Grand Total</span>
                    <span class="text-orange-600" x-text="selectedOrder ? 'Rp ' + parseInt(selectedOrder.total_price).toLocaleString('id-ID') : ''"></span>
                </div>
            </div>

            <!-- Modal Footer (Status update dropdown) -->
            <div class="border-t pt-6 flex justify-between items-center">
                <div>
                    <template x-if="selectedOrder">
                        <form :action="'/dashboard/orders/' + selectedOrder.id + '/status'" method="POST" class="flex items-center space-x-2">
                            @csrf
                            <label class="text-xs font-bold text-gray-500 uppercase">Change Status:</label>
                            <select name="status" class="border rounded-xl px-3 py-1.5 text-sm font-semibold focus:outline-none focus:ring-1 focus:ring-orange-500">
                                <option value="pending" :selected="selectedOrder.status === 'pending'">Pending</option>
                                <option value="paid" :selected="selectedOrder.status === 'paid'">Paid</option>
                                <option value="processing" :selected="selectedOrder.status === 'processing'">Processing</option>
                                <option value="ready" :selected="selectedOrder.status === 'ready'">Ready</option>
                                <option value="completed" :selected="selectedOrder.status === 'completed'">Completed</option>
                                <option value="cancelled" :selected="selectedOrder.status === 'cancelled'">Cancelled</option>
                            </select>
                            <button type="submit" class="bg-coffee-dark text-white px-4 py-1.5 rounded-xl text-xs font-bold hover:bg-orange-500 transition">
                                Update
                            </button>
                        </form>
                    </template>
                </div>
                <button @click="openModal = false" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-xl text-sm font-bold hover:bg-gray-200 transition">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
