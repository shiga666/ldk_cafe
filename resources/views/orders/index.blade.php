@extends('layouts.app')

@section('content')
<div class="pt-32 pb-20 max-w-5xl mx-auto px-4" 
     x-data="{
        showModal: false,
        selectedOrder: null,
        pollingInterval: null,

        async fetchOrderDetails(orderId, silent = false) {
            try {
                const res = await fetch('/api/orders/' + orderId);
                const result = await res.json();
                if (result.success && result.data) {
                    const newOrder = result.data;
                    
                    if (this.selectedOrder && !silent) {
                        // Play chime if status changed
                        if (newOrder.status !== this.selectedOrder.status) {
                            this.playCustomerChime(newOrder.status);
                        }
                    }
                    
                    this.selectedOrder = newOrder;
                    if (!silent) {
                        this.showModal = true;
                    }
                }
            } catch (e) {
                console.error(e);
            }
        },

        playCustomerChime(status) {
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                if (status === 'processing') {
                    const notes = [523.25, 659.25, 783.99];
                    notes.forEach((freq, idx) => {
                        setTimeout(() => {
                            const osc = audioCtx.createOscillator();
                            const gain = audioCtx.createGain();
                            osc.type = 'sine';
                            osc.frequency.setValueAtTime(freq, audioCtx.currentTime);
                            gain.gain.setValueAtTime(0.1, audioCtx.currentTime);
                            gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.6);
                            osc.connect(gain);
                            gain.connect(audioCtx.destination);
                            osc.start();
                            osc.stop(audioCtx.currentTime + 0.6);
                        }, idx * 120);
                    });
                } else if (status === 'ready') {
                    const notes = [783.99, 1046.50];
                    notes.forEach((freq, idx) => {
                        setTimeout(() => {
                            const osc = audioCtx.createOscillator();
                            const gain = audioCtx.createGain();
                            osc.type = 'sine';
                            osc.frequency.setValueAtTime(freq, audioCtx.currentTime);
                            gain.gain.setValueAtTime(0.12, audioCtx.currentTime);
                            gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.8);
                            osc.connect(gain);
                            gain.connect(audioCtx.destination);
                            osc.start();
                            osc.stop(audioCtx.currentTime + 0.8);
                        }, idx * 100);
                    });
                }
            } catch (e) {
                console.warn(e);
            }
        },

        openDetail(orderId) {
            this.fetchOrderDetails(orderId);
            // Setup polling for status changes
            if (this.pollingInterval) clearInterval(this.pollingInterval);
            this.pollingInterval = setInterval(() => {
                if (this.selectedOrder) {
                    this.fetchOrderDetails(this.selectedOrder.id, true);
                }
            }, 5000);
        },

        closeDetail() {
            this.showModal = false;
            if (this.pollingInterval) {
                clearInterval(this.pollingInterval);
                this.pollingInterval = null;
            }
        }
     }">
    
    <div class="mb-12">
        <h1 class="text-4xl font-bold text-coffee-dark mb-2">My Orders</h1>
        <p class="text-gray-500">Track your current and past coffee experiences.</p>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-[3rem] p-20 text-center shadow-xl border border-gray-100">
            <div class="bg-orange-50 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6 text-orange-500">
                <i class="fa-solid fa-mug-hot text-4xl"></i>
            </div>
            <h2 class="text-2xl font-bold mb-4">No Orders Yet</h2>
            <p class="text-gray-400 mb-10 max-w-xs mx-auto">Looks like you haven't ordered anything yet. Our beans are waiting for you!</p>
            <a href="/menu" class="bg-coffee-dark text-white px-10 py-4 rounded-full font-bold hover:bg-orange-600 transition inline-block shadow-lg">Browse Menu</a>
        </div>
    @else
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="bg-white rounded-[2rem] p-8 shadow-lg border border-gray-100 flex flex-col md:flex-row justify-between items-center gap-6 hover:shadow-xl transition group">
                    <div class="flex items-center space-x-6 w-full md:w-auto">
                        <div class="bg-orange-50 p-4 rounded-2xl text-orange-600 group-hover:scale-110 transition">
                            <i class="fa-solid fa-receipt text-2xl"></i>
                        </div>
                        <div>
                            <div class="text-sm text-gray-400 font-bold uppercase tracking-widest mb-1">#ORD-{{ $order->id }}</div>
                            <div class="text-xl font-bold text-coffee-dark">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                            <div class="text-xs text-gray-400 mt-1">{{ $order->created_at->format('d M Y, H:i') }}</div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4 w-full md:w-auto justify-between md:justify-end">
                        <span class="px-6 py-2 rounded-full text-xs font-bold uppercase tracking-widest
                            {{ $order->status == 'pending' ? 'bg-orange-100 text-orange-700' : '' }}
                            {{ $order->status == 'paid' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $order->status == 'processing' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $order->status == 'ready' ? 'bg-purple-100 text-purple-700' : '' }}
                            {{ $order->status == 'completed' ? 'bg-gray-100 text-gray-700' : '' }}
                            {{ $order->status == 'cancelled' ? 'bg-red-100 text-red-700' : '' }}
                        ">
                            {{ $order->status }}
                        </span>
                        
                        <button @click="openDetail({{ $order->id }})" class="bg-gray-50 text-coffee-dark px-6 py-2 rounded-full font-bold text-sm hover:bg-coffee-dark hover:text-white transition">Details</button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Dynamic Order Details Modal with Tracker -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4" aria-modal="true" role="dialog">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" @click="closeDetail()"></div>

        <!-- Content Box -->
        <div x-show="showModal" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl overflow-hidden relative z-10 border border-gray-100">
            
            <!-- Modal Header -->
            <div class="px-8 py-6 border-b border-gray-50 flex justify-between items-center bg-gray-50">
                <div>
                    <h3 class="text-xl font-bold text-coffee-dark" x-text="'Order Detail #ORD-' + (selectedOrder ? selectedOrder.id : '')"></h3>
                    <p class="text-xs text-gray-400 mt-1" x-text="selectedOrder ? new Date(selectedOrder.created_at).toLocaleString('id-ID') : ''"></p>
                </div>
                <button @click="closeDetail()" class="h-10 w-10 bg-white rounded-full flex items-center justify-center text-gray-400 hover:text-coffee-dark transition shadow-sm border border-gray-100">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-8 space-y-8 max-h-[calc(100vh-200px)] overflow-y-auto">
                <!-- Stepper Progress Tracker -->
                <div class="bg-orange-50/50 p-6 rounded-2xl border border-orange-100">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-6 sm:gap-2">
                        <!-- Step 1: Placed -->
                        <div class="flex flex-col items-center flex-1">
                            <div :class="selectedOrder && ['pending', 'paid', 'processing', 'ready', 'completed'].includes(selectedOrder.status) ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-400'"
                                 class="h-10 w-10 rounded-full flex items-center justify-center text-xs font-bold shadow transition duration-300">
                                <i class="fa-solid fa-receipt"></i>
                            </div>
                            <span class="text-[10px] font-bold mt-1 text-gray-700">Placed</span>
                        </div>

                        <!-- Line -->
                        <div class="hidden sm:block h-0.5 flex-1 bg-gray-200 relative">
                            <div :class="selectedOrder && ['paid', 'processing', 'ready', 'completed'].includes(selectedOrder.status) ? 'w-full' : 'w-0'"
                                 class="absolute inset-0 bg-orange-500 transition-all duration-500"></div>
                        </div>

                        <!-- Step 2: In Kitchen -->
                        <div class="flex flex-col items-center flex-1">
                            <div :class="selectedOrder && ['processing', 'ready', 'completed'].includes(selectedOrder.status) ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-400'"
                                 class="h-10 w-10 rounded-full flex items-center justify-center text-xs font-bold shadow transition duration-300">
                                <i :class="selectedOrder && selectedOrder.status === 'processing' ? 'fa-solid fa-fire animate-pulse' : 'fa-solid fa-fire'"></i>
                            </div>
                            <span :class="selectedOrder && selectedOrder.status === 'processing' ? 'text-orange-600 font-extrabold' : 'text-gray-400'" class="text-[10px] mt-1 transition">Preparing</span>
                        </div>

                        <!-- Line -->
                        <div class="hidden sm:block h-0.5 flex-1 bg-gray-200 relative">
                            <div :class="selectedOrder && ['ready', 'completed'].includes(selectedOrder.status) ? 'w-full' : 'w-0'"
                                 class="absolute inset-0 bg-orange-500 transition-all duration-500"></div>
                        </div>

                        <!-- Step 3: Ready -->
                        <div class="flex flex-col items-center flex-1">
                            <div :class="selectedOrder && ['ready', 'completed'].includes(selectedOrder.status) ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-400'"
                                 class="h-10 w-10 rounded-full flex items-center justify-center text-xs font-bold shadow transition duration-300">
                                <i :class="selectedOrder && selectedOrder.status === 'ready' ? 'fa-solid fa-mug-hot animate-bounce' : 'fa-solid fa-mug-hot'"></i>
                            </div>
                            <span :class="selectedOrder && selectedOrder.status === 'ready' ? 'text-orange-600 font-extrabold' : 'text-gray-400'" class="text-[10px] mt-1 transition">Ready</span>
                        </div>

                        <!-- Line -->
                        <div class="hidden sm:block h-0.5 flex-1 bg-gray-200 relative">
                            <div :class="selectedOrder && ['completed'].includes(selectedOrder.status) ? 'w-full' : 'w-0'"
                                 class="absolute inset-0 bg-orange-500 transition-all duration-500"></div>
                        </div>

                        <!-- Step 4: Finished -->
                        <div class="flex flex-col items-center flex-1">
                            <div :class="selectedOrder && selectedOrder.status === 'completed' ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-400'"
                                 class="h-10 w-10 rounded-full flex items-center justify-center text-xs font-bold shadow transition duration-300">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <span :class="selectedOrder && selectedOrder.status === 'completed' ? 'text-green-600 font-extrabold' : 'text-gray-400'" class="text-[10px] mt-1 transition">Finished</span>
                        </div>
                    </div>
                </div>

                <!-- Customer & Table Info -->
                <template x-if="selectedOrder && (selectedOrder.customer_name || selectedOrder.table_number)">
                    <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100 flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="h-10 w-10 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800 text-sm" x-text="selectedOrder.customer_name || 'Guest'"></p>
                                <template x-if="selectedOrder.notes">
                                    <p class="text-[10px] text-gray-400 italic mt-0.5" x-text="selectedOrder.notes"></p>
                                </template>
                            </div>
                        </div>
                        <template x-if="selectedOrder.table_number">
                            <span class="px-3 py-1.5 bg-orange-100 text-orange-700 text-[10px] rounded-lg font-bold uppercase tracking-wider">
                                <i class="fa-solid fa-chair mr-1"></i><span x-text="selectedOrder.table_number"></span>
                            </span>
                        </template>
                    </div>
                </template>

                <!-- Items list -->
                <div>
                    <h4 class="font-bold text-coffee-dark mb-4 text-sm uppercase tracking-wider">Ordered Items</h4>
                    <div class="divide-y divide-gray-100">
                        <template x-for="item in (selectedOrder ? selectedOrder.items : [])" :key="item.id">
                            <div class="py-4 flex justify-between items-center">
                                <div class="flex items-center space-x-4">
                                    <div class="h-10 w-10 bg-gray-50 border border-gray-100 rounded-xl flex items-center justify-center font-bold text-coffee-dark text-xs" x-text="item.quantity + 'x'"></div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-sm" x-text="item.product ? item.product.name : 'Product'"></p>
                                        <p class="text-xs text-gray-400" x-text="'Rp ' + (item.price).toLocaleString('id-ID')"></p>
                                    </div>
                                </div>
                                <p class="font-bold text-coffee-dark text-sm" x-text="'Rp ' + (item.price * item.quantity).toLocaleString('id-ID')"></p>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Details Summary -->
                <div class="border-t border-gray-100 pt-6 space-y-3">
                    <div class="flex justify-between text-xs text-gray-500">
                        <span>Payment Method</span>
                        <span class="font-bold text-coffee-dark uppercase" x-text="selectedOrder ? selectedOrder.payment_method : ''"></span>
                    </div>
                    <div class="flex justify-between text-base font-extrabold text-coffee-dark">
                        <span>Total Paid</span>
                        <span class="text-orange-600 text-lg" x-text="selectedOrder ? 'Rp ' + (selectedOrder.total_price).toLocaleString('id-ID') : ''"></span>
                    </div>
                </div>
            </div>
            
            <!-- Close Footer -->
            <div class="px-8 py-5 border-t border-gray-50 bg-gray-50 flex justify-between items-center">
                <template x-if="selectedOrder && ['paid', 'processing', 'ready', 'completed'].includes(selectedOrder.status)">
                    <a :href="'/orders/' + selectedOrder.id + '/invoice'" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-2xl text-xs font-bold transition flex items-center space-x-1.5 shadow-sm">
                        <i class="fa-solid fa-file-invoice"></i>
                        <span>Print Invoice</span>
                    </a>
                </template>
                <button @click="closeDetail()" class="bg-coffee-dark text-white px-6 py-2.5 rounded-2xl text-sm font-bold hover:bg-orange-500 transition ml-auto">
                    Close Details
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
