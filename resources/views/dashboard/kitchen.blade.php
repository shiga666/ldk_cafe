@extends('layouts.dashboard')

@section('content')
<div class="h-full flex flex-col" x-data="{
    orders: [],
    loading: true,
    alarmMuted: false,
    errorMessage: '',
    lastPaidCount: 0,
    
    // Synthesize a clean, retro kitchen bell sound (ding-dong chime)
    playKitchenBell() {
        if (this.alarmMuted) return;
        try {
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            
            // First note (ding)
            const osc1 = audioCtx.createOscillator();
            const gain1 = audioCtx.createGain();
            osc1.type = 'sine';
            osc1.frequency.setValueAtTime(587.33, audioCtx.currentTime); // D5
            gain1.gain.setValueAtTime(0.12, audioCtx.currentTime);
            gain1.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.8);
            osc1.connect(gain1);
            gain1.connect(audioCtx.destination);
            osc1.start();
            osc1.stop(audioCtx.currentTime + 0.8);

            // Second note (dong)
            setTimeout(() => {
                const osc2 = audioCtx.createOscillator();
                const gain2 = audioCtx.createGain();
                osc2.type = 'sine';
                osc2.frequency.setValueAtTime(698.46, audioCtx.currentTime); // F5
                gain2.gain.setValueAtTime(0.12, audioCtx.currentTime);
                gain2.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.8);
                osc2.connect(gain2);
                gain2.connect(audioCtx.destination);
                osc2.start();
                osc2.stop(audioCtx.currentTime + 0.8);
            }, 180);
        } catch (e) {
            console.warn('Web Audio API is not supported or blocked by browser policies.', e);
        }
    },

    async fetchOrders() {
        try {
            const res = await fetch('/dashboard/api/kitchen/orders');
            if (!res.ok) throw new Error('Failed to load orders.');
            const result = await res.json();
            if (result.success) {
                this.orders = result.data;
                this.errorMessage = '';
                
                // Count current paid (incoming) orders
                const currentPaidCount = this.orders.filter(o => o.status === 'paid').length;
                if (currentPaidCount > this.lastPaidCount) {
                    this.playKitchenBell();
                }
                this.lastPaidCount = currentPaidCount;
            }
        } catch (err) {
            this.errorMessage = 'Network connection interrupted. Reconnecting...';
        } finally {
            this.loading = false;
        }
    },

    async updateStatus(orderId, newStatus) {
        try {
            const res = await fetch(`/dashboard/orders/${orderId}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status: newStatus })
            });
            const data = await res.json();
            if (data.success) {
                await this.fetchOrders();
            } else {
                alert('Failed to update status: ' + data.message);
            }
        } catch (err) {
            alert('An error occurred while updating status. Please try again.');
        }
    },

    getTimeElapsed(createdAt) {
        const diffMs = new Date() - new Date(createdAt);
        const diffMins = Math.floor(diffMs / 60000);
        if (diffMins < 1) return 'Just now';
        return `${diffMins}m ago`;
    },

    isOverdue(createdAt) {
        const diffMs = new Date() - new Date(createdAt);
        return diffMs > 600000; // Over 10 minutes
    },

    init() {
        this.fetchOrders();
        // Poll kitchen orders every 4 seconds
        setInterval(() => this.fetchOrders(), 4000);
    }
}">
    <!-- Top Stats and Controls Header -->
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
        <div>
            <h1 class="text-3xl font-bold text-coffee-dark mb-1">Kitchen Order Board</h1>
            <p class="text-sm text-gray-400">Live order monitor with automatic customer notification status updates.</p>
        </div>
        
        <!-- Controls -->
        <div class="flex items-center space-x-4">
            <button @click="alarmMuted = !alarmMuted" 
                    :class="alarmMuted ? 'bg-red-50 text-red-600 border-red-100' : 'bg-orange-50 text-orange-600 border-orange-100'"
                    class="flex items-center space-x-2 px-4 py-2.5 rounded-full border text-sm font-semibold transition hover:opacity-90">
                <i :class="alarmMuted ? 'fa-solid fa-volume-xmark' : 'fa-solid fa-volume-high'"></i>
                <span x-text="alarmMuted ? 'Muted' : 'Sound Enabled'"></span>
            </button>

            <div class="flex items-center space-x-2 bg-gray-50 px-4 py-2.5 rounded-full border border-gray-100">
                <span class="relative flex h-3.5 w-3.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-green-500"></span>
                </span>
                <span class="text-xs text-gray-500 font-bold uppercase tracking-wider">Live Monitoring</span>
            </div>
        </div>
    </div>

    <!-- Error Banner -->
    <div x-show="errorMessage" x-cloak class="mb-6 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl flex items-center justify-between shadow-inner">
        <div class="flex items-center space-x-3">
            <i class="fa-solid fa-triangle-exclamation text-lg animate-pulse"></i>
            <span class="font-semibold text-sm" x-text="errorMessage"></span>
        </div>
        <div class="animate-spin rounded-full h-4 w-4 border-2 border-red-500 border-t-transparent"></div>
    </div>

    <!-- Kitchen Columns -->
    <div class="flex-1 grid grid-cols-1 lg:grid-cols-2 gap-8 overflow-hidden h-[calc(100vh-250px)]">
        
        <!-- COLUMN 1: INCOMING TICKETS -->
        <div class="flex flex-col h-full bg-white rounded-[2.5rem] border border-gray-100 shadow-xl overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-50 bg-orange-50/50 flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <div class="h-10 w-10 bg-orange-500 text-white rounded-full flex items-center justify-center shadow-lg shadow-orange-100">
                        <i class="fa-solid fa-circle-down"></i>
                    </div>
                    <div>
                        <h2 class="font-extrabold text-coffee-dark text-lg leading-tight">Incoming Tickets</h2>
                        <p class="text-xs text-gray-400">Awaiting kitchen confirmation</p>
                    </div>
                </div>
                <span class="bg-orange-500 text-white font-bold text-sm px-4 py-1.5 rounded-full" 
                      x-text="orders.filter(o => o.status === 'paid').length">0</span>
            </div>

            <!-- Ticket List -->
            <div class="flex-1 overflow-y-auto p-6 space-y-6">
                <template x-for="order in orders.filter(o => o.status === 'paid')" :key="order.id">
                    <div :class="isOverdue(order.created_at) ? 'border-red-300 bg-red-50/10' : 'border-gray-100 hover:border-orange-200'"
                         class="bg-white rounded-3xl p-6 border-2 shadow-sm transition duration-300">
                        <div class="flex justify-between items-start mb-4 border-b border-gray-50 pb-4">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-widest text-orange-500" x-text="'#ORD-' + order.id"></span>
                                <div class="flex items-center space-x-2 mt-0.5">
                                    <h3 class="font-bold text-gray-800 text-base" x-text="order.customer_name || (order.user ? order.user.name : 'Guest Customer')"></h3>
                                    <template x-if="order.table_number">
                                        <span class="px-2 py-0.5 bg-orange-100 text-orange-700 text-[10px] rounded font-bold uppercase tracking-wider">
                                            <i class="fa-solid fa-chair mr-1"></i><span x-text="order.table_number"></span>
                                        </span>
                                    </template>
                                </div>
                            </div>
                            <div class="text-right">
                                <span :class="isOverdue(order.created_at) ? 'text-red-500 animate-pulse font-bold' : 'text-gray-400 font-semibold'"
                                      class="text-xs flex items-center space-x-1">
                                    <i class="fa-regular fa-clock"></i>
                                    <span x-text="getTimeElapsed(order.created_at)"></span>
                                </span>
                            </div>
                        </div>

                        <!-- Ticket Items -->
                        <div class="space-y-3 mb-4">
                            <template x-for="item in order.items" :key="item.id">
                                <div class="flex justify-between text-sm">
                                    <div class="flex items-center space-x-3">
                                        <span class="h-6 w-6 bg-gray-100 rounded-full flex items-center justify-center font-bold text-coffee-dark text-xs" x-text="item.quantity"></span>
                                        <span class="font-semibold text-gray-700" x-text="item.product ? item.product.name : 'Unknown Product'"></span>
                                    </div>
                                    <span class="text-xs text-gray-400 uppercase tracking-widest" x-text="item.product ? item.product.category : ''"></span>
                                </div>
                            </template>
                        </div>

                        <!-- Special Notes -->
                        <template x-if="order.notes">
                            <div class="mb-6 bg-amber-50/50 border border-amber-100 px-4 py-3 rounded-2xl text-xs text-amber-800 flex items-start space-x-2">
                                <i class="fa-regular fa-comment-dots mt-0.5"></i>
                                <div>
                                    <span class="font-bold uppercase tracking-wide block text-[9px] mb-0.5">Catatan Dapur</span>
                                    <span class="italic font-medium" x-text="order.notes"></span>
                                </div>
                            </div>
                        </template>

                        <!-- Action Button -->
                        <button @click="updateStatus(order.id, 'processing')"
                                class="w-full bg-coffee-dark hover:bg-orange-500 text-white font-bold py-3.5 rounded-2xl transition shadow-lg shadow-gray-100 flex items-center justify-center space-x-2">
                            <i class="fa-solid fa-utensils"></i>
                            <span>Accept & Prepare</span>
                        </button>
                    </div>
                </template>

                <div x-show="orders.filter(o => o.status === 'paid').length === 0" 
                     class="h-full flex flex-col items-center justify-center py-20 text-center text-gray-300">
                    <i class="fa-solid fa-mug-hot text-5xl mb-4 opacity-30"></i>
                    <p class="font-medium">No new orders waiting.</p>
                </div>
            </div>
        </div>

        <!-- COLUMN 2: ACTIVE / PREPARING -->
        <div class="flex flex-col h-full bg-white rounded-[2.5rem] border border-gray-100 shadow-xl overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-50 bg-blue-50/50 flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <div class="h-10 w-10 bg-blue-500 text-white rounded-full flex items-center justify-center shadow-lg shadow-blue-100">
                        <i class="fa-solid fa-fire-burner animate-pulse"></i>
                    </div>
                    <div>
                        <h2 class="font-extrabold text-coffee-dark text-lg leading-tight">In Preparation</h2>
                        <p class="text-xs text-gray-400">Currently being prepared by the chef</p>
                    </div>
                </div>
                <span class="bg-blue-500 text-white font-bold text-sm px-4 py-1.5 rounded-full" 
                      x-text="orders.filter(o => o.status === 'processing').length">0</span>
            </div>

            <!-- Ticket List -->
            <div class="flex-1 overflow-y-auto p-6 space-y-6">
                <template x-for="order in orders.filter(o => o.status === 'processing')" :key="order.id">
                    <div class="bg-white rounded-3xl p-6 border-2 border-blue-100 hover:border-blue-200 shadow-sm transition duration-300">
                        <div class="flex justify-between items-start mb-4 border-b border-gray-50 pb-4">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-widest text-blue-500" x-text="'#ORD-' + order.id"></span>
                                <div class="flex items-center space-x-2 mt-0.5">
                                    <h3 class="font-bold text-gray-800 text-base" x-text="order.customer_name || (order.user ? order.user.name : 'Guest Customer')"></h3>
                                    <template x-if="order.table_number">
                                        <span class="px-2 py-0.5 bg-orange-100 text-orange-700 text-[10px] rounded font-bold uppercase tracking-wider">
                                            <i class="fa-solid fa-chair mr-1"></i><span x-text="order.table_number"></span>
                                        </span>
                                    </template>
                                </div>
                            </div>
                            <div class="text-right">
                                <span :class="isOverdue(order.created_at) ? 'text-red-500 animate-pulse font-bold' : 'text-gray-400 font-semibold'"
                                      class="text-xs flex items-center space-x-1">
                                    <i class="fa-regular fa-clock"></i>
                                    <span x-text="getTimeElapsed(order.created_at)"></span>
                                </span>
                            </div>
                        </div>

                        <!-- Ticket Items -->
                        <div class="space-y-3 mb-4">
                            <template x-for="item in order.items" :key="item.id">
                                <div class="flex justify-between text-sm">
                                    <div class="flex items-center space-x-3">
                                        <span class="h-6 w-6 bg-blue-50 rounded-full flex items-center justify-center font-bold text-blue-700 text-xs" x-text="item.quantity"></span>
                                        <span class="font-semibold text-gray-700" x-text="item.product ? item.product.name : 'Unknown Product'"></span>
                                    </div>
                                    <span class="text-xs text-gray-400 uppercase tracking-widest" x-text="item.product ? item.product.category : ''"></span>
                                </div>
                            </template>
                        </div>

                        <!-- Special Notes -->
                        <template x-if="order.notes">
                            <div class="mb-6 bg-amber-50/50 border border-amber-100 px-4 py-3 rounded-2xl text-xs text-amber-800 flex items-start space-x-2">
                                <i class="fa-regular fa-comment-dots mt-0.5"></i>
                                <div>
                                    <span class="font-bold uppercase tracking-wide block text-[9px] mb-0.5">Catatan Dapur</span>
                                    <span class="italic font-medium" x-text="order.notes"></span>
                                </div>
                            </div>
                        </template>

                        <!-- Action Button -->
                        <button @click="updateStatus(order.id, 'ready')"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-2xl transition shadow-lg shadow-blue-100 flex items-center justify-center space-x-2">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Mark Ready</span>
                        </button>
                    </div>
                </template>

                <div x-show="orders.filter(o => o.status === 'processing').length === 0" 
                     class="h-full flex flex-col items-center justify-center py-20 text-center text-gray-300">
                    <i class="fa-solid fa-fire text-5xl mb-4 opacity-30"></i>
                    <p class="font-medium">No items currently in preparation.</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
