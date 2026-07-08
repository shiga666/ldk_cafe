@extends('layouts.dashboard')

@section('content')
<div class="h-full flex flex-col md:flex-row gap-8" x-data="{ 
    cart: [], 
    products: {{ $products->toJson() }},
    customerName: '',
    tableNumber: '',
    search: '',
    addToCart(product) {
        let item = this.cart.find(i => i.id === product.id);
        if(item) {
            if(item.qty >= product.stock) {
                alert('Cannot exceed available stock!');
                return;
            }
            item.qty++;
        } else {
            this.cart.push({...product, qty: 1});
        }
    },
    removeFromCart(id) {
        this.cart = this.cart.filter(i => i.id !== id);
    },
    get total() {
        return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
    },
    async placeOrder() {
        if(this.cart.length === 0) return;
        
        try {
            const response = await fetch('/dashboard/pos/order', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    items: this.cart.map(item => ({ id: item.id, qty: item.qty })),
                    customer_name: this.customerName || 'Walk-in Customer',
                    table_number: this.tableNumber ? 'Table ' + this.tableNumber : 'Counter'
                })
            });
            
            const data = await response.json();
            
            if (response.ok && data.success) {
                alert('POS Order created successfully! Order ID: #ORD-' + data.order_id);
                this.cart = []; // Reset cart
                window.location.href = '/dashboard/cashier';
            } else {
                alert('Failed to place order: ' + (data.message || 'Unknown error'));
            }
        } catch (error) {
            console.error(error);
            alert('An error occurred while processing the order.');
        }
    }
}">
    <!-- Product Selection (Left) -->
    <div class="flex-1 flex flex-col">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Point of Sale</h1>
            <p class="text-gray-500">Quickly create new orders for walk-in customers.</p>
        </div>

        <div class="mb-6 relative">
            <input type="text" x-model="search" placeholder="Search products..." class="w-full pl-12 pr-4 py-3 rounded-2xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition outline-none shadow-sm">
            <i class="fa-solid fa-magnifying-glass absolute left-5 top-4 text-gray-400"></i>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-3 gap-6 overflow-y-auto pr-2 pb-10" style="max-height: calc(100vh - 300px);">
            <template x-for="product in products.filter(p => p.name.toLowerCase().includes(search.toLowerCase()))" :key="product.id">
                <div @click="addToCart(product)" class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm cursor-pointer hover:border-orange-500 hover:shadow-md transition group">
                    <img :src="product.image || 'https://images.unsplash.com/photo-1541167760496-162955ed8a9f?auto=format&fit=crop&q=80&w=200'" class="w-full h-32 object-cover rounded-xl mb-4">
                    <h3 class="font-bold text-sm mb-1" x-text="product.name"></h3>
                    <div class="flex justify-between items-center">
                        <span class="text-orange-600 font-bold" x-text="'Rp ' + parseInt(product.price).toLocaleString('id-ID')"></span>
                        <span class="text-xs text-gray-400" x-text="'Stock: ' + product.stock"></span>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Order Summary (Right) -->
    <div class="w-full md:w-96 flex flex-col">
        <div class="bg-white rounded-3xl shadow-xl flex flex-col flex-1 border border-gray-100 overflow-hidden">
            <div class="p-6 border-b">
                <h2 class="text-xl font-bold flex items-center mb-4">
                    <i class="fa-solid fa-cart-shopping mr-3 text-orange-500"></i> Current Order
                </h2>
                <div class="space-y-3">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wide mb-1">Nama Pelanggan</label>
                        <input type="text" x-model="customerName" placeholder="Nama pelanggan (misal: Budi)" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-200 transition outline-none text-sm font-medium">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wide mb-1">No. Meja (kosongkan jika takeaway)</label>
                        <input type="text" x-model="tableNumber" placeholder="Nomor meja (misal: 05)" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-200 transition outline-none text-sm font-medium">
                    </div>
                </div>
            </div>
            
            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <template x-for="item in cart" :key="item.id">
                    <div class="flex justify-between items-center group">
                        <div class="flex-1">
                            <div class="font-bold text-sm" x-text="item.name"></div>
                            <div class="text-xs text-gray-400" x-text="'Rp ' + parseInt(item.price).toLocaleString('id-ID') + ' x ' + item.qty"></div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <button @click="item.qty > 1 ? item.qty-- : removeFromCart(item.id)" class="text-gray-400 hover:text-red-500"><i class="fa-solid fa-minus"></i></button>
                            <span class="font-bold text-sm" x-text="item.qty"></span>
                            <button @click="item.qty < item.stock ? item.qty++ : alert('Cannot exceed available stock!')" class="text-gray-400 hover:text-green-500"><i class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>
                </template>
                <div x-show="cart.length === 0" class="text-center py-20 text-gray-400">
                    <i class="fa-solid fa-mug-hot text-4xl mb-4 opacity-20"></i>
                    <p>No items added yet.</p>
                </div>
            </div>

            <div class="p-6 bg-gray-50 space-y-4">
                <div class="flex justify-between text-gray-500">
                    <span>Tax (10%)</span>
                    <span x-text="'Rp ' + (total * 0.1).toLocaleString('id-ID')"></span>
                </div>
                <div class="flex justify-between text-2xl font-bold text-coffee-dark border-t pt-4">
                    <span>Total</span>
                    <span x-text="'Rp ' + (total * 1.1).toLocaleString('id-ID')"></span>
                </div>
                <button 
                    :disabled="cart.length === 0"
                    class="w-full mt-6 bg-orange-500 text-white py-4 rounded-2xl font-bold text-lg hover:bg-orange-600 transition disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-orange-100"
                    @click="placeOrder()">
                    Place Order (Cash)
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
