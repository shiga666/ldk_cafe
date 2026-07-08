@extends('layouts.app')

@section('content')
<div class="pt-32 pb-20 max-w-7xl mx-auto px-4" x-data="{ active: 'all' }">
    <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
        <div>
            <h1 class="text-5xl font-bold mb-4">Our Menu</h1>
            <p class="text-gray-500">Discover our carefully curated selection of beans and treats.</p>
        </div>
        
        <!-- Filter Tabs -->
        <div class="flex flex-wrap gap-3">
            <button @click="active = 'all'" :class="active === 'all' ? 'bg-orange-500 text-white' : 'bg-white text-coffee hover:bg-gray-100'" class="px-6 py-2 rounded-full font-semibold transition shadow-md">All</button>
            <button @click="active = 'coffee'" :class="active === 'coffee' ? 'bg-orange-500 text-white' : 'bg-white text-coffee hover:bg-gray-100'" class="px-6 py-2 rounded-full font-semibold transition shadow-md">Coffee</button>
            <button @click="active = 'pastry'" :class="active === 'pastry' ? 'bg-orange-500 text-white' : 'bg-white text-coffee hover:bg-gray-100'" class="px-6 py-2 rounded-full font-semibold transition shadow-md">Pastry</button>
        </div>
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        @foreach($products as $product)
        <div x-show="active === 'all' || active === '{{ strtolower($product->category) }}'"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="bg-white rounded-[2rem] p-6 shadow-xl border border-gray-100 flex flex-col group hover:shadow-2xl transition duration-300">
            <div class="relative mb-6 overflow-hidden rounded-2xl aspect-square">
                <img src="{{ $product->image ?? 'https://images.unsplash.com/photo-1541167760496-162955ed8a9f?auto=format&fit=crop&q=80&w=400' }}" 
                     class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <span class="absolute top-4 right-4 bg-white/90 glass px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest">{{ $product->category }}</span>
            </div>
            
            <h3 class="text-xl font-bold mb-2">{{ $product->name }}</h3>
            <p class="text-gray-400 text-sm mb-6 flex-grow">{{ Str::limit($product->description, 60) }}</p>
            
            <div class="flex justify-between items-center mt-auto pt-4 border-t border-gray-50">
                <span class="text-2xl font-bold text-orange-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                <button 
                    @click="$store.cart.addItem({
                        id: {{ $product->id }},
                        name: {{ json_encode($product->name) }},
                        price: {{ $product->price }},
                        image: {{ json_encode($product->image ?? 'https://images.unsplash.com/photo-1541167760496-162955ed8a9f?auto=format&fit=crop&q=80&w=400') }}
                    })"
                    class="bg-coffee-dark text-white h-12 w-12 rounded-full flex items-center justify-center hover:bg-orange-500 transition shadow-lg active:scale-95">
                    <i class="fa-solid fa-plus"></i>
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
