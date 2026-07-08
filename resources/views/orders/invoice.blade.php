@extends('layouts.app')

@section('content')
<div class="pt-32 pb-20 max-w-4xl mx-auto px-4 print:pt-0 print:pb-0 print:px-0">
    <!-- Invoice Control Panel (Hidden during Printing) -->
    <div class="mb-8 flex justify-between items-center print:hidden">
        <a href="/orders" class="inline-flex items-center text-sm font-bold text-coffee hover:text-orange-500 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to Orders
        </a>
        <button onclick="window.print()" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-2xl font-bold transition shadow-lg shadow-orange-100 inline-flex items-center">
            <i class="fa-solid fa-print mr-2"></i> Print Invoice
        </button>
    </div>

    <!-- Printable Invoice Container -->
    <div class="bg-white rounded-[3rem] p-12 shadow-2xl border border-gray-100 relative overflow-hidden print:shadow-none print:border-none print:p-0 print:rounded-none">
        
        <!-- Elegant coffee bean background decorative badge -->
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-orange-50 rounded-full -z-0 opacity-40 print:hidden"></div>

        <!-- Invoice Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center pb-10 border-b border-gray-100 gap-6">
            <div class="z-10">
                <span class="text-xs font-extrabold uppercase tracking-widest text-orange-500 mb-1 block">INVOICE</span>
                <h1 class="text-3xl font-extrabold text-coffee-dark tracking-tight">LDK<span class="text-orange-500">.</span>CAFE</h1>
                <p class="text-xs text-gray-400 mt-1">Premium Coffee & Pastry Shop Experience</p>
            </div>
            <div class="text-left md:text-right">
                <span class="px-4 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider inline-block mb-3
                    {{ $order->status === 'paid' || $order->status === 'processing' || $order->status === 'ready' || $order->status === 'completed' ? 'bg-green-50 text-green-600 border border-green-100' : '' }}
                    {{ $order->status === 'pending' ? 'bg-orange-50 text-orange-600 border border-orange-100' : '' }}
                    {{ $order->status === 'cancelled' ? 'bg-red-50 text-red-600 border border-red-100' : '' }}
                ">
                    Status: {{ $order->status === 'paid' || $order->status === 'processing' || $order->status === 'ready' || $order->status === 'completed' ? 'LUNAS / PAID' : strtoupper($order->status) }}
                </span>
                <div class="text-sm font-bold text-coffee-dark" style="font-family: monospace;">#ORD-{{ $order->id }}</div>
                <div class="text-xs text-gray-400 mt-1">{{ $order->created_at->format('d M Y, H:i:s') }}</div>
            </div>
        </div>

        <!-- Billing Info Details -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 py-10 border-b border-gray-100">
            <div>
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-gray-400 mb-3">Customer details</h4>
                <div class="space-y-1">
                    <p class="font-bold text-coffee-dark text-sm">{{ $order->customer_name ?? $order->user->name }}</p>
                    <p class="text-xs text-gray-500">{{ $order->user->email }}</p>
                    @if($order->table_number)
                        <p class="text-xs font-extrabold text-orange-600 uppercase tracking-wider mt-1"><i class="fa-solid fa-chair mr-1"></i>{{ $order->table_number }}</p>
                    @else
                        <p class="text-xs text-gray-400">Order Channel: Customer Self-Order</p>
                    @endif
                </div>
            </div>
            <div>
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-gray-400 mb-3">Payment details</h4>
                <div class="space-y-1">
                    <p class="text-xs text-gray-500">Method: <span class="font-bold text-coffee-dark uppercase">{{ $order->payment_method }}</span></p>
                    @if($order->payment)
                        <p class="text-xs text-gray-500">Transaction ID: <span class="font-bold text-coffee-dark" style="font-family: monospace;">{{ $order->payment->midtrans_transaction_id }}</span></p>
                        <p class="text-xs text-gray-500">Paid At: <span class="font-bold text-coffee-dark">{{ $order->payment->updated_at->format('d M Y, H:i') }}</span></p>
                    @else
                        <p class="text-xs text-orange-600 font-bold">Please complete your payment to proceed.</p>
                    @endif
                </div>
            </div>
        </div>

        @if($order->notes)
            <div class="py-6 border-b border-gray-100 text-sm">
                <span class="text-xs font-extrabold uppercase tracking-wider text-gray-400 block mb-1">Catatan Pesanan Pelanggan</span>
                <span class="italic text-gray-600 font-medium">"{{ $order->notes }}"</span>
            </div>
        @endif

        <!-- Items Table -->
        <div class="py-10">
            <h4 class="text-xs font-extrabold uppercase tracking-wider text-gray-400 mb-6">Ordered Items Summary</h4>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 pb-4 text-xs font-extrabold text-coffee-dark uppercase tracking-wider">
                            <th class="pb-4">Item Name</th>
                            <th class="pb-4 text-center">Qty</th>
                            <th class="pb-4 text-right">Unit Price</th>
                            <th class="pb-4 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @foreach($order->items as $item)
                        <tr>
                            <td class="py-5 font-bold text-coffee-dark">
                                {{ $item->product->name }}
                            </td>
                            <td class="py-5 text-center font-bold text-gray-500">
                                {{ $item->quantity }}
                            </td>
                            <td class="py-5 text-right font-medium text-gray-500">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td class="py-5 text-right font-bold text-coffee-dark">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Summary Totals -->
        <div class="border-t border-gray-100 pt-8 flex justify-end">
            <div class="w-full md:w-80 space-y-4">
                <div class="flex justify-between text-sm text-gray-500">
                    <span>Subtotal</span>
                    <span class="font-semibold text-coffee-dark">Rp {{ number_format($order->total_price / 1.1, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm text-gray-500">
                    <span>Tax (10%)</span>
                    <span class="font-semibold text-coffee-dark">Rp {{ number_format(($order->total_price / 1.1) * 0.1, 0, ',', '.') }}</span>
                </div>
                <div class="border-t border-gray-100 pt-4 flex justify-between text-xl font-extrabold text-coffee-dark">
                    <span>Total paid</span>
                    <span class="text-orange-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Footer Thank You Note -->
        <div class="mt-16 text-center border-t border-dashed border-gray-100 pt-8">
            <p class="text-xs text-gray-400">Thank you for dining at LDK.CAFE! We hope to serve you again soon.</p>
            <p class="text-[10px] text-gray-300 mt-2 font-mono" style="font-family: monospace;">This is a computer generated invoice and requires no signature.</p>
        </div>
    </div>
</div>

<style>
@media print {
    body {
        background-color: #ffffff !important;
        color: #000000 !important;
    }
    .pt-32, .pb-20 {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }
}
</style>
@endsection
