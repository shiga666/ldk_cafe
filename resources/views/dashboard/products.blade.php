@extends('layouts.dashboard')

@section('content')
<div x-data="{
    showAddModal: false,
    showEditModal: false,
    selectedProduct: {},
    openEditModal(product) {
        this.selectedProduct = {...product};
        this.showEditModal = true;
    }
}">
    <!-- Header -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Menu & Products</h1>
            <p class="text-gray-500">Add, edit, or remove coffee and pastry items in the system.</p>
        </div>
        <button @click="showAddModal = true" class="bg-orange-500 text-white px-6 py-3 rounded-2xl font-bold hover:bg-orange-600 transition shadow-lg shadow-orange-100 flex items-center">
            <i class="fa-solid fa-plus mr-2"></i> Add Product
        </button>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 text-green-800 rounded-xl font-bold border border-green-100 flex items-center">
        <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="mb-6 p-4 bg-red-50 text-red-800 rounded-xl font-bold border border-red-100">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Products Table -->
    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Image</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Product Name</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Price</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Stock</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($products as $product)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <img src="{{ $product->image ?? 'https://images.unsplash.com/photo-1541167760496-162955ed8a9f?auto=format&fit=crop&q=80&w=100' }}" 
                             class="w-12 h-12 rounded-xl object-cover border border-gray-100">
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-800">{{ $product->name }}</div>
                        <div class="text-xs text-gray-400 max-w-xs truncate">{{ $product->description }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-50 text-orange-700">
                            {{ $product->category }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-bold text-coffee-dark">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold 
                            {{ $product->stock > 20 ? 'bg-green-100 text-green-700' : '' }}
                            {{ $product->stock <= 20 && $product->stock > 5 ? 'bg-amber-100 text-amber-700' : '' }}
                            {{ $product->stock <= 5 ? 'bg-red-100 text-red-700' : '' }}
                        ">
                            {{ $product->stock }} items
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end space-x-2">
                            <button @click="openEditModal({{ $product->toJson() }})" class="p-2 text-blue-600 hover:bg-blue-50 rounded-xl transition">
                                <i class="fa-solid fa-pencil"></i>
                            </button>
                            <form action="/dashboard/products/{{ $product->id }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-xl transition">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-12 text-center text-gray-400">No products found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Add Product Modal -->
    <div x-show="showAddModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm" @click.away="showAddModal = false">
        <div class="bg-white rounded-[2rem] w-full max-w-xl p-8 shadow-2xl overflow-y-auto max-h-[90vh] border border-gray-100" @click.stop>
            <div class="flex justify-between items-center pb-4 border-b">
                <h3 class="text-2xl font-bold text-gray-800">Add New Product</h3>
                <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-2xl"></i></button>
            </div>
            
            <form action="/dashboard/products" method="POST" enctype="multipart/form-data" class="space-y-6 pt-6">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Product Name</label>
                    <input type="text" name="name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition">
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Category</label>
                        <select name="category" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition bg-white">
                            <option value="Coffee">Coffee</option>
                            <option value="Pastry">Pastry</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Stock</label>
                        <input type="number" name="stock" required min="0" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Price (IDR)</label>
                    <input type="number" name="price" required min="0" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Product Image (Upload File)</label>
                    <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Or Image URL</label>
                    <input type="url" name="image_url" placeholder="https://example.com/image.jpg" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition">
                </div>

                <div class="flex justify-end space-x-3 border-t pt-6">
                    <button type="button" @click="showAddModal = false" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-bold hover:bg-gray-200 transition">Cancel</button>
                    <button type="submit" class="px-6 py-3 bg-orange-500 text-white rounded-xl font-bold hover:bg-orange-600 transition shadow-lg shadow-orange-100">Save Product</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div x-show="showEditModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm" @click.away="showEditModal = false">
        <div class="bg-white rounded-[2rem] w-full max-w-xl p-8 shadow-2xl overflow-y-auto max-h-[90vh] border border-gray-100" @click.stop>
            <div class="flex justify-between items-center pb-4 border-b">
                <h3 class="text-2xl font-bold text-gray-800">Edit Product</h3>
                <button @click="showEditModal = false" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-2xl"></i></button>
            </div>
            
            <form :action="'/dashboard/products/' + selectedProduct.id + '/update'" method="POST" enctype="multipart/form-data" class="space-y-6 pt-6">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Product Name</label>
                    <input type="text" name="name" x-model="selectedProduct.name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition">
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Category</label>
                        <select name="category" x-model="selectedProduct.category" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition bg-white">
                            <option value="Coffee">Coffee</option>
                            <option value="Pastry">Pastry</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Stock</label>
                        <input type="number" name="stock" x-model="selectedProduct.stock" required min="0" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Price (IDR)</label>
                    <input type="number" name="price" x-model="selectedProduct.price" required min="0" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Description</label>
                    <textarea name="description" x-model="selectedProduct.description" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Product Image (Upload File to replace)</label>
                    <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Or Image URL</label>
                    <input type="url" name="image_url" x-model="selectedProduct.image" placeholder="https://example.com/image.jpg" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition">
                </div>

                <div class="flex justify-end space-x-3 border-t pt-6">
                    <button type="button" @click="showEditModal = false" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-bold hover:bg-gray-200 transition">Cancel</button>
                    <button type="submit" class="px-6 py-3 bg-orange-500 text-white rounded-xl font-bold hover:bg-orange-600 transition shadow-lg shadow-orange-100">Update Product</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
