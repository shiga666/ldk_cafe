<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LDK Cafe - Premium Coffee Experience</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .bg-coffee-dark { background-color: #2C1810; }
        .bg-coffee-light { background-color: #F5EBE0; }
        .text-coffee { color: #4E342E; }
        .border-coffee { border-color: #8D6E63; }
        .glass { background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); }
        [x-cloak] { display: none !important; }
        .hero-gradient { background: linear-gradient(rgba(44, 24, 16, 0.7), rgba(44, 24, 16, 0.7)), url('https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&q=80&w=1600'); background-size: cover; background-position: center; }
    </style>
    <!-- Midtrans Snap.js (Sandbox) -->
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
</head>
<body class="bg-coffee-light text-coffee min-h-screen">

    <!-- Navigation -->
    <nav class="fixed w-full z-[60] bg-[#2C1810]/95 backdrop-blur-md border-b border-white/10 shadow-lg" x-data="{ mobileMenu: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-bold text-white tracking-wider">LDK<span class="text-orange-400">.CAFE</span></a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8 text-white font-medium">
                    <a href="/" class="hover:text-orange-400 transition">Home</a>
                    <a href="/#about" class="hover:text-orange-400 transition">About</a>
                    <a href="/menu" class="hover:text-orange-400 transition">Menu</a>
                    <div class="flex items-center space-x-4">
                        <button @click="$store.cart.toggle()" class="relative p-2">
                            <i class="fa-solid fa-cart-shopping text-xl"></i>
                            <span x-show="$store.cart.items.length > 0" x-text="$store.cart.items.length" class="absolute top-0 right-0 bg-orange-500 text-white text-[10px] rounded-full h-4 w-4 flex items-center justify-center font-bold"></span>
                        </button>
                        
                        @if(!Auth::check() || Auth::user()->email === 'universal@ldkcafe.com')
                            <a href="/login" class="bg-orange-500 px-6 py-2 rounded-full hover:bg-orange-600 transition shadow-lg">Login</a>
                        @else
                            <div class="flex items-center space-x-4" x-data="{ open: false }">
                                <button @click="open = !open" class="flex items-center space-x-2 bg-white/10 px-4 py-2 rounded-full hover:bg-white/20 transition">
                                    <span class="font-bold text-sm">{{ Auth::user()->name }}</span>
                                    <i class="fa-solid fa-chevron-down text-xs"></i>
                                </button>
                                <div x-show="open" @click.away="open = false" class="absolute top-16 right-0 w-48 bg-white rounded-2xl shadow-2xl py-2 text-coffee-dark border border-gray-100">
                                    @if(in_array(Auth::user()->role, ['superadmin', 'cashier', 'chef']))
                                        <a href="/dashboard/admin" class="block px-6 py-3 hover:bg-gray-50 transition font-bold">Dashboard</a>
                                    @endif
                                    <a href="/orders" class="block px-6 py-3 hover:bg-gray-50 transition">My Orders</a>
                                    <form action="/logout" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-6 py-3 hover:bg-gray-50 transition text-red-600 font-bold">Logout</button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Mobile Button -->
                <div class="md:hidden flex items-center">
                    <button @click="mobileMenu = !mobileMenu" class="text-white mr-4">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                    <button @click="$store.cart.toggle()" class="text-white relative p-2">
                        <i class="fa-solid fa-cart-shopping text-2xl"></i>
                        <span x-show="$store.cart.items.length > 0" x-text="$store.cart.items.length" class="absolute top-0 right-0 bg-orange-500 text-white text-[10px] rounded-full h-5 w-5 flex items-center justify-center font-bold"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenu" x-cloak class="md:hidden bg-[#2C1810]/95 backdrop-blur-md absolute w-full text-white pb-6 px-4 space-y-4 shadow-2xl border-b border-white/10">
            <a href="/" class="block py-2">Home</a>
            <a href="/#about" class="block py-2">About</a>
            <a href="/menu" class="block py-2">Menu</a>
            @if(!Auth::check() || Auth::user()->email === 'universal@ldkcafe.com')
                <a href="/login" class="block bg-orange-500 text-center py-3 rounded-xl">Login</a>
            @else
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-red-500 text-center py-3 rounded-xl">Logout</button>
                </form>
            @endif
        </div>
    </nav>

    <!-- Global Cart Sidebar (Fixed UI) -->
    <div x-data x-show="$store.cart.open" x-cloak class="fixed inset-0 z-[100] overflow-hidden" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" @click="$store.cart.toggle()"></div>
        <div class="fixed inset-y-0 right-0 pl-10 max-w-full flex">
            <div x-show="$store.cart.open" 
                 x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700" 
                 x-transition:enter-start="translate-x-full" 
                 x-transition:enter-end="translate-x-0" 
                 x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700" 
                 x-transition:leave-start="translate-x-0" 
                 x-transition:leave-end="translate-x-full" 
                 class="w-screen max-w-md bg-white shadow-2xl flex flex-col h-full">
                
                <div class="flex-1 py-6 overflow-y-auto px-4 sm:px-6">
                    <div class="flex items-start justify-between border-b pb-4">
                        <h2 class="text-2xl font-bold text-gray-900" id="slide-over-title">Your Order</h2>
                        <button @click="$store.cart.toggle()" class="p-2 text-gray-400 hover:text-gray-500 transition">
                            <i class="fa-solid fa-xmark text-2xl"></i>
                        </button>
                    </div>

                    <div class="mt-8">
                        <div class="flow-root">
                            <ul role="list" class="-my-6 divide-y divide-gray-100">
                                <template x-for="item in $store.cart.items" :key="item.id">
                                    <li class="py-6 flex">
                                        <div class="flex-shrink-0 w-20 h-20 border border-gray-200 rounded-xl overflow-hidden">
                                            <img :src="item.image || 'https://images.unsplash.com/photo-1541167760496-162955ed8a9f?auto=format&fit=crop&q=80&w=100'" class="w-full h-full object-cover">
                                        </div>
                                        <div class="ml-4 flex-1 flex flex-col">
                                            <div>
                                                <div class="flex justify-between text-base font-bold text-gray-900">
                                                    <h3 x-text="item.name"></h3>
                                                    <p class="ml-4" x-text="'Rp ' + (item.price * item.qty).toLocaleString('id-ID')"></p>
                                                </div>
                                            </div>
                                            <div class="flex-1 flex items-end justify-between text-sm">
                                                <div class="flex items-center space-x-3 bg-gray-100 px-3 py-1 rounded-full">
                                                    <button @click="$store.cart.updateQty(item.id, -1)" class="text-gray-500 hover:text-orange-500"><i class="fa-solid fa-minus text-xs"></i></button>
                                                    <span class="font-bold w-4 text-center" x-text="item.qty"></span>
                                                    <button @click="$store.cart.updateQty(item.id, 1)" class="text-gray-500 hover:text-orange-500"><i class="fa-solid fa-plus text-xs"></i></button>
                                                </div>
                                                <button @click="$store.cart.removeItem(item.id)" class="font-medium text-red-600 hover:text-red-500 transition">Remove</button>
                                            </div>
                                        </div>
                                    </li>
                                </template>
                            </ul>
                            <div x-show="$store.cart.items.length === 0" class="text-center py-20 text-gray-400">
                                <i class="fa-solid fa-mug-hot text-5xl mb-4 opacity-20"></i>
                                <p>Your cart is empty.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 py-6 px-4 sm:px-6 bg-gray-50">
                    <div class="flex justify-between text-lg font-bold text-gray-900">
                        <p>Total Estimate</p>
                        <p x-text="'Rp ' + $store.cart.total().toLocaleString('id-ID')"></p>
                    </div>
                    <p class="mt-0.5 text-sm text-gray-500 font-medium">Taxes and shipping calculated at checkout.</p>
                    <div class="mt-6">
                        <a href="/checkout" :class="$store.cart.items.length === 0 ? 'opacity-50 pointer-events-none' : ''" class="w-full flex justify-center items-center px-6 py-4 border border-transparent rounded-full shadow-lg text-lg font-bold text-white bg-coffee-dark hover:bg-orange-600 transition">
                            Checkout My Order
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine Store Initialization -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('cart', {
                items: JSON.parse(localStorage.getItem('cart_items') || '[]'),
                open: false,
                toggle() { this.open = !this.open },
                
                async load() {
                    try {
                        const res = await fetch('/api/cart', {
                            headers: { 'Accept': 'application/json' }
                        });
                        const data = await res.json();
                        if (data.success && data.data && data.data.items) {
                            this.items = data.data.items.map(item => ({
                                id: item.product.id,
                                name: item.product.name,
                                price: item.product.price,
                                image: item.product.image,
                                qty: item.quantity
                            }));
                            this.save();
                        }
                    } catch (e) {
                        console.error('Failed to load cart from DB:', e);
                    }
                },

                async addItem(product) {
                    let found = this.items.find(i => i.id === product.id);
                    if (found) {
                        found.qty++;
                        this.items = [...this.items];
                    } else {
                        this.items = [...this.items, {...product, qty: 1}];
                    }
                    this.save();
                    this.open = true;
                    // Sync with backend in background (don't block UI)
                    this.syncWithBackend(product.id, found ? found.qty : 1, found ? 'update' : 'add');
                },

                async updateQty(id, delta) {
                    let item = this.items.find(i => i.id === id);
                    if (item) {
                        item.qty += delta;
                        if (item.qty <= 0) {
                            await this.removeItem(id);
                        } else {
                            this.items = [...this.items]; // Force Alpine reactivity
                            this.save();
                            await this.syncWithBackend(id, item.qty, 'update');
                        }
                    }
                },

                async removeItem(id) {
                    this.items = this.items.filter(i => i.id !== id);
                    this.save();
                    await this.syncWithBackend(id, 0, 'remove');
                },

                total() {
                    return this.items.reduce((sum, i) => sum + (i.price * i.qty), 0);
                },

                save() {
                    localStorage.setItem('cart_items', JSON.stringify(this.items));
                },

                async syncWithBackend(productId, quantity, action) {
                    let url = '/api/cart/add';
                    let method = 'POST';
                    let body = { product_id: productId, quantity: quantity };

                    if (action === 'update') {
                        url = '/api/cart/update';
                        method = 'PUT';
                    } else if (action === 'remove') {
                        url = '/api/cart/remove';
                        method = 'DELETE';
                        body = { product_id: productId };
                    }

                    try {
                        await fetch(url, {
                            method: method,
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify(body)
                        });
                    } catch (e) {
                        console.error('Backend cart sync error:', e);
                    }
                }
            });

            // Initial load of cart from DB
            Alpine.store('cart').load();
        })
    </script>

    <main>
        @yield('content')
    </main>

    <footer class="bg-coffee-dark text-white py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-2xl font-bold mb-4">LDK.CAFE</h2>
            <p class="text-gray-400 mb-8 max-w-md mx-auto">Brewing the finest beans for your ultimate caffeine satisfaction since 2026.</p>
            <div class="flex justify-center space-x-6 mb-8 text-xl">
                <a href="#" class="hover:text-orange-400"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" class="hover:text-orange-400"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" class="hover:text-orange-400"><i class="fa-brands fa-tiktok"></i></a>
            </div>
            <div class="border-t border-gray-800 pt-8 text-sm text-gray-500">
                &copy; 2026 LDK Cafe System. All Rights Reserved.
            </div>
        </div>
    </footer>

</body>
</html>
