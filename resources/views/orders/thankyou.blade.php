@extends('layouts.app')

@section('content')
<div class="pt-32 pb-20 max-w-2xl mx-auto px-4 text-center" 
     x-data="{
        orderId: {{ $latestOrder->id ?? 'null' }},
        orderStatus: '{{ $latestOrder->status ?? 'pending' }}',
        toastMessage: '',
        showToast: false,

        playCustomerChime(status) {
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                if (status === 'processing') {
                    // Kitchen accepted order: rising clean C5 -> E5 -> G5 notes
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
                    // Ready for pickup: G5 -> C6 high bell chime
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
                console.warn('Audio Context block:', e);
            }
        },

        async checkStatus() {
            if (!this.orderId) return;
            try {
                const res = await fetch('/api/orders/' + this.orderId);
                const result = await res.json();
                if (result.success && result.data) {
                    const newStatus = result.data.status;
                    if (newStatus !== this.orderStatus) {
                        this.playCustomerChime(newStatus);
                        if (newStatus === 'processing') {
                            this.triggerToast('👨‍🍳 Kitchen has accepted and is now preparing your order!');
                        } else if (newStatus === 'ready') {
                            this.triggerToast('☕ Your delicious items are ready for pickup! Proceed to the counter.');
                        } else if (newStatus === 'completed') {
                            this.triggerToast('✅ Thank you! Order marked completed.');
                        }
                        this.orderStatus = newStatus;
                    }
                }
            } catch (e) {
                console.error(e);
            }
        },

        triggerToast(msg) {
            this.toastMessage = msg;
            this.showToast = true;
            setTimeout(() => {
                this.showToast = false;
            }, 6000);
        },

        init() {
            if (this.orderId) {
                setInterval(() => this.checkStatus(), 5000);
            }
        }
     }">

    <!-- Notification Toast -->
    <div x-show="showToast" 
         x-transition:enter="transform transition ease-out duration-300"
         x-transition:enter-start="translate-y-4 opacity-0"
         x-transition:enter-end="translate-y-0 opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed bottom-10 right-10 z-[110] bg-coffee-dark text-white px-8 py-5 rounded-[2rem] shadow-2xl border border-white/10 flex items-center space-x-4 max-w-md text-left" x-cloak>
        <div class="h-10 w-10 bg-orange-500 rounded-full flex items-center justify-center text-white shrink-0">
            <i class="fa-solid fa-bell animate-swing"></i>
        </div>
        <div>
            <h4 class="font-bold text-sm text-orange-400">Order Update</h4>
            <p class="text-xs text-gray-200 mt-1" x-text="toastMessage"></p>
        </div>
    </div>

    <div class="bg-white rounded-[3rem] p-12 shadow-2xl border border-gray-100 flex flex-col items-center">
        <!-- Success Icon -->
        <div class="h-24 w-24 bg-green-50 rounded-full flex items-center justify-center text-green-500 text-5xl mb-8 shadow-inner">
            <i class="fa-solid fa-circle-check animate-bounce"></i>
        </div>

        <h1 class="text-4xl font-extrabold text-coffee-dark mb-2 tracking-tight">Order Placed Successfully!</h1>
        <p class="text-gray-500 text-base mb-8 leading-relaxed">
            Thank you for ordering at <span class="font-bold text-orange-500">LDK.CAFE</span>. Keep this page open to track your status.
        </p>

        <!-- Stepper Tracker -->
        <div class="w-full mb-10 bg-gray-50 p-8 rounded-[2rem] border border-gray-100">
            <div class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-6 text-left flex justify-between">
                <span>Live Order Tracker</span>
                <span class="text-orange-500" x-text="'ID: #ORD-' + orderId"></span>
            </div>
            
            <div class="flex flex-col sm:flex-row items-center justify-between gap-6 sm:gap-2">
                <!-- Step 1: Placed -->
                <div class="flex flex-col items-center flex-1">
                    <div :class="['pending', 'paid', 'processing', 'ready', 'completed'].includes(orderStatus) ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-400'"
                         class="h-12 w-12 rounded-full flex items-center justify-center font-bold text-sm shadow transition duration-300">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <span class="text-xs font-bold mt-2 text-gray-700">Placed</span>
                </div>

                <!-- Line -->
                <div class="hidden sm:block h-0.5 flex-1 bg-gray-200 relative">
                    <div :class="['paid', 'processing', 'ready', 'completed'].includes(orderStatus) ? 'w-full' : 'w-0'"
                         class="absolute inset-0 bg-orange-500 transition-all duration-500"></div>
                </div>

                <!-- Step 2: Preparing -->
                <div class="flex flex-col items-center flex-1">
                    <div :class="['processing', 'ready', 'completed'].includes(orderStatus) ? 'bg-orange-500 text-white ring-8 ring-orange-100' : 'bg-gray-200 text-gray-400'"
                         class="h-12 w-12 rounded-full flex items-center justify-center font-bold text-sm shadow transition duration-300">
                        <i :class="orderStatus === 'processing' ? 'fa-solid fa-fire animate-pulse' : 'fa-solid fa-fire'"></i>
                    </div>
                    <span :class="orderStatus === 'processing' ? 'text-orange-600 font-extrabold' : 'text-gray-400'" class="text-xs mt-2 transition">In Kitchen</span>
                </div>

                <!-- Line -->
                <div class="hidden sm:block h-0.5 flex-1 bg-gray-200 relative">
                    <div :class="['ready', 'completed'].includes(orderStatus) ? 'w-full' : 'w-0'"
                         class="absolute inset-0 bg-orange-500 transition-all duration-500"></div>
                </div>

                <!-- Step 3: Ready -->
                <div class="flex flex-col items-center flex-1">
                    <div :class="['ready', 'completed'].includes(orderStatus) ? 'bg-orange-500 text-white ring-8 ring-orange-100' : 'bg-gray-200 text-gray-400'"
                         class="h-12 w-12 rounded-full flex items-center justify-center font-bold text-sm shadow transition duration-300">
                        <i :class="orderStatus === 'ready' ? 'fa-solid fa-mug-hot animate-bounce' : 'fa-solid fa-mug-hot'"></i>
                    </div>
                    <span :class="orderStatus === 'ready' ? 'text-orange-600 font-extrabold' : 'text-gray-400'" class="text-xs mt-2 transition">Ready for Pickup</span>
                </div>

                <!-- Line -->
                <div class="hidden sm:block h-0.5 flex-1 bg-gray-200 relative">
                    <div :class="['completed'].includes(orderStatus) ? 'w-full' : 'w-0'"
                         class="absolute inset-0 bg-orange-500 transition-all duration-500"></div>
                </div>

                <!-- Step 4: Completed -->
                <div class="flex flex-col items-center flex-1">
                    <div :class="orderStatus === 'completed' ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-400'"
                         class="h-12 w-12 rounded-full flex items-center justify-center font-bold text-sm shadow transition duration-300">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <span :class="orderStatus === 'completed' ? 'text-green-600 font-extrabold' : 'text-gray-400'" class="text-xs mt-2 transition">Finished</span>
                </div>
            </div>
        </div>

        <!-- Customer Identity Card -->
        @if($latestOrder->customer_name || $latestOrder->table_number)
        <div class="bg-gray-50 rounded-2xl p-6 mb-8 w-full border border-gray-100 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="h-12 w-12 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center text-lg">
                    <i class="fa-solid fa-user"></i>
                </div>
                <div class="text-left">
                    <p class="font-bold text-coffee-dark text-sm">{{ $latestOrder->customer_name ?? 'Guest' }}</p>
                    @if($latestOrder->notes)
                        <p class="text-[10px] text-gray-400 italic mt-0.5">{{ $latestOrder->notes }}</p>
                    @endif
                </div>
            </div>
            @if($latestOrder->table_number)
                <span class="px-3 py-1.5 bg-orange-100 text-orange-700 text-[10px] rounded-lg font-bold uppercase tracking-wider">
                    <i class="fa-solid fa-chair mr-1"></i>{{ $latestOrder->table_number }}
                </span>
            @endif
        </div>
        @endif

        <!-- Instructions Card -->
        <div class="bg-orange-50 border border-orange-100 rounded-3xl p-6 mb-8 text-left w-full">
            <h3 class="font-bold text-orange-950 mb-2 flex items-center">
                <i class="fa-solid fa-cash-register mr-2 text-orange-600"></i> Next Step
            </h3>
            <p class="text-sm text-orange-900 leading-relaxed">
                @if($latestOrder->customer_name)
                    Pesanan atas nama <strong>{{ $latestOrder->customer_name }}</strong> telah tercatat. Silakan lakukan pembayaran di kasir atau melalui metode pembayaran online.
                @else
                    Please proceed to the cashier to make your payment. Mention that you placed a guest order, and our staff will process your transaction.
                @endif
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col gap-4 w-full">
            <template x-if="['paid', 'processing', 'ready', 'completed'].includes(orderStatus)">
                <a :href="'/orders/' + orderId + '/invoice'" target="_blank" class="w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-2xl font-bold transition shadow-lg flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>View & Print Invoice</span>
                </a>
            </template>
            <div class="flex flex-col sm:flex-row gap-4 w-full">
                <a href="/menu" class="flex-1 bg-orange-500 text-white py-4 rounded-2xl font-bold hover:bg-orange-600 transition shadow-lg shadow-orange-100">
                    Order More Items
                </a>
                <a href="/" class="flex-1 bg-gray-100 text-gray-700 py-4 rounded-2xl font-bold hover:bg-gray-200 transition">
                    Return Home
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
