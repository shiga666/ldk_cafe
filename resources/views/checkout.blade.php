@extends('layouts.app')

@section('content')
<div class="pt-32 pb-20 max-w-7xl mx-auto px-4" x-data="{ 
    paymentMethod: 'cash',
    isProcessing: false,
    customerName: '{{ Auth::user()->name === "Guest Customer" ? "" : Auth::user()->name }}',
    orderType: 'dine_in',
    tableNumber: '',
    notes: '',
    async placeOrder() {
        this.isProcessing = true;
        const cartItems = this.$store.cart.items;
        
        if(cartItems.length === 0) {
            alert('Your cart is empty');
            this.isProcessing = false;
            return;
        }

        if (!this.customerName.trim()) {
            alert('Please enter a Customer Name so the cashier and kitchen can identify your order.');
            this.isProcessing = false;
            return;
        }

        if (this.orderType === 'dine_in' && !this.tableNumber.trim()) {
            alert('Please enter a Table Number for dine-in orders.');
            this.isProcessing = false;
            return;
        }

        try {
            // 1. Clear current database cart atomically in a single request
            await fetch('/api/cart/clear', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            // 2. Add current items to the database cart
            for (const item of cartItems) {
                await fetch('/api/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        product_id: item.id,
                        quantity: item.qty
                    })
                });
            }

            // 3. Perform checkout
            const response = await fetch('/api/orders', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    payment_method: this.paymentMethod,
                    customer_name: this.customerName,
                    table_number: this.orderType === 'dine_in' ? 'Table ' + this.tableNumber : 'Takeaway',
                    notes: this.notes
                })
            });

            const data = await response.json();
            
            if(data.success) {
                this.$store.cart.items = []; // Clear local cart
                localStorage.removeItem('cart_items');
                
                if(this.paymentMethod === 'midtrans') {
                    try {
                        const paymentRes = await fetch('/api/payment/midtrans', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ order_id: data.data.id })
                        });
                        const paymentData = await paymentRes.json();
                        
                        if (paymentData.success && paymentData.data.snap_token) {
                            window.snap.pay(paymentData.data.snap_token, {
                                onSuccess: function(result) {
                                    window.location.href = '/orders';
                                },
                                onPending: function(result) {
                                    window.location.href = '/orders';
                                },
                                onError: function(result) {
                                    alert('Payment failed!');
                                    window.location.href = '/orders';
                                },
                                onClose: function() {
                                    alert('Payment popup closed.');
                                    window.location.href = '/orders';
                                }
                            });
                        } else {
                            alert('Failed to get payment token: ' + paymentData.message);
                            window.location.href = '/orders';
                        }
                    } catch (err) {
                        console.error('Midtrans payment trigger error:', err);
                        alert('Could not connect to payment gateway.');
                        window.location.href = '/orders';
                    }
                } else {
                    window.location.href = '/orders';
                }
            } else {
                alert('Order failed: ' + data.message);
            }
        } catch (error) {
            console.error(error);
            alert('An error occurred. Please make sure you are logged in.');
        } finally {
            this.isProcessing = false;
        }
    }
}">
    <div class="flex flex-col lg:flex-row gap-16">
        <!-- Left: Order Summary -->
        <div class="flex-1">
            <h1 class="text-4xl font-bold text-coffee-dark mb-8">Checkout</h1>

            <!-- Customer & Dining Information -->
            <div class="bg-white rounded-[3rem] p-10 shadow-xl border border-gray-100 mb-8">
                <h2 class="text-xl font-bold mb-8 flex items-center">
                    <i class="fa-solid fa-user-pen mr-4 text-orange-500"></i> Informasi Pelanggan
                </h2>
                
                <div class="space-y-6">
                    <!-- Customer Name -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Nama Pemesan <span class="text-red-500">*</span></label>
                        <input 
                            type="text" 
                            x-model="customerName" 
                            placeholder="Masukkan nama Anda (misal: Budi, Sarah)" 
                            class="w-full px-6 py-4 rounded-2xl border border-gray-200 focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition outline-none text-gray-800 font-medium">
                        <p class="text-xs text-gray-400 mt-1">Digunakan kasir dan chef untuk memanggil pesanan Anda.</p>
                    </div>

                    <!-- Dining Type Segmented Control -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Tipe Pesanan</label>
                        <div class="grid grid-cols-2 gap-4">
                            <button 
                                type="button"
                                @click="orderType = 'dine_in'"
                                class="py-4 rounded-2xl font-bold border transition flex items-center justify-center space-x-2"
                                :class="orderType === 'dine_in' ? 'bg-orange-500 border-orange-500 text-white shadow-lg shadow-orange-500/20' : 'bg-gray-50 border-gray-200 text-gray-600 hover:bg-gray-100'">
                                <i class="fa-solid fa-mug-saucer"></i>
                                <span>Dine In (Makan di Tempat)</span>
                            </button>
                            <button 
                                type="button"
                                @click="orderType = 'takeaway'"
                                class="py-4 rounded-2xl font-bold border transition flex items-center justify-center space-x-2"
                                :class="orderType === 'takeaway' ? 'bg-orange-500 border-orange-500 text-white shadow-lg shadow-orange-500/20' : 'bg-gray-50 border-gray-200 text-gray-600 hover:bg-gray-100'">
                                <i class="fa-solid fa-bag-shopping"></i>
                                <span>Take Away (Bawa Pulang)</span>
                            </button>
                        </div>
                    </div>

                    <!-- Table Number (Show if Dine In) -->
                    <div x-show="orderType === 'dine_in'" x-transition>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Nomor Meja <span class="text-red-500">*</span></label>
                        <input 
                            type="text" 
                            x-model="tableNumber" 
                            placeholder="Nomor meja Anda (misal: 05, 12)" 
                            class="w-full px-6 py-4 rounded-2xl border border-gray-200 focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition outline-none text-gray-800 font-medium">
                        <p class="text-xs text-gray-400 mt-1">Tulis nomor meja tempat Anda duduk sekarang.</p>
                    </div>

                    <!-- Kitchen/Barista Notes -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Catatan Pesanan (Opsional)</label>
                        <textarea 
                            x-model="notes" 
                            rows="2"
                            placeholder="Contoh: kopi minta less sugar, es batu dipisah, dll." 
                            class="w-full px-6 py-4 rounded-2xl border border-gray-200 focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition outline-none text-gray-800 font-medium resize-none"></textarea>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-[3rem] p-10 shadow-xl border border-gray-100">
                <h2 class="text-xl font-bold mb-8 flex items-center">
                    <i class="fa-solid fa-list-ul mr-4 text-orange-500"></i> Review Your Order
                </h2>
                
                <div class="space-y-6">
                    <template x-for="item in $store.cart.items" :key="item.id">
                        <div class="flex justify-between items-center pb-6 border-b border-gray-50 last:border-0">
                            <div class="flex items-center space-x-4">
                                <img :src="item.image || 'https://images.unsplash.com/photo-1541167760496-162955ed8a9f?auto=format&fit=crop&q=80&w=100'" class="w-16 h-16 object-cover rounded-2xl">
                                <div>
                                    <p class="font-bold text-gray-800" x-text="item.name"></p>
                                    <p class="text-xs text-gray-400" x-text="item.qty + ' x Rp ' + item.price.toLocaleString('id-ID')"></p>
                                </div>
                            </div>
                            <p class="font-bold text-coffee-dark" x-text="'Rp ' + (item.price * item.qty).toLocaleString('id-ID')"></p>
                        </div>
                    </template>
                </div>

                <div x-show="$store.cart.items.length === 0" class="py-10 text-center text-gray-400">
                    Your cart is empty. <a href="/menu" class="text-orange-500 underline">Back to Menu</a>
                </div>
            </div>
        </div>

        <!-- Right: Payment & Action -->
        <div class="w-full lg:w-96">
            <div class="bg-coffee-dark text-white rounded-[3rem] p-10 shadow-2xl sticky top-32">
                <h2 class="text-xl font-bold mb-8">Order Total</h2>
                
                <div class="space-y-4 mb-8">
                    <div class="flex justify-between text-gray-400">
                        <span>Subtotal</span>
                        <span x-text="'Rp ' + $store.cart.total().toLocaleString('id-ID')"></span>
                    </div>
                    <div class="flex justify-between text-gray-400">
                        <span>Tax (10%)</span>
                        <span x-text="'Rp ' + ($store.cart.total() * 0.1).toLocaleString('id-ID')"></span>
                    </div>
                    <div class="border-t border-white/10 pt-4 flex justify-between text-2xl font-bold">
                        <span>Total</span>
                        <span x-text="'Rp ' + ($store.cart.total() * 1.1).toLocaleString('id-ID')"></span>
                    </div>
                </div>

                <div class="mb-8">
                    <p class="text-sm font-bold mb-4 text-gray-400 uppercase tracking-widest">Payment Method</p>
                    <div class="space-y-3">
                        <label class="flex items-center space-x-3 p-4 rounded-2xl border border-white/10 cursor-pointer transition" :class="paymentMethod === 'cash' ? 'bg-orange-500 border-orange-500' : 'hover:bg-white/5'">
                            <input type="radio" x-model="paymentMethod" value="cash" class="hidden">
                            <i class="fa-solid fa-money-bill-wave"></i>
                            <span class="font-bold">Pay at Cashier</span>
                        </label>
                        <label class="flex items-center space-x-3 p-4 rounded-2xl border border-white/10 cursor-pointer transition" :class="paymentMethod === 'midtrans' ? 'bg-orange-500 border-orange-500' : 'hover:bg-white/5'">
                            <input type="radio" x-model="paymentMethod" value="midtrans" class="hidden">
                            <i class="fa-solid fa-credit-card"></i>
                            <span class="font-bold">Online Payment</span>
                        </label>
                    </div>
                </div>

                <button 
                    @click="placeOrder()"
                    :disabled="isProcessing || $store.cart.items.length === 0"
                    class="w-full bg-white text-coffee-dark py-4 rounded-2xl font-bold text-lg hover:bg-orange-100 transition shadow-xl disabled:opacity-50">
                    <span x-show="!isProcessing">Confirm & Place Order</span>
                    <span x-show="isProcessing"><i class="fa-solid fa-spinner animate-spin"></i> Processing...</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
