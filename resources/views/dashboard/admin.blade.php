@extends('layouts.dashboard')

@section('content')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="mb-10 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Business Overview</h1>
        <p class="text-gray-500">Track your cafe's performance and manage core assets.</p>
    </div>
    <div class="text-sm bg-orange-100 text-orange-800 px-4 py-2 rounded-full font-bold">
        <i class="fa-solid fa-clock mr-1"></i> Live Data Sync Active
    </div>
</div>

<!-- Key Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
    <!-- Stat 1 -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-md transition duration-300">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-110 transition">
            <i class="fa-solid fa-money-bill-trend-up text-6xl text-coffee-dark"></i>
        </div>
        <div class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Total Sales</div>
        <div class="text-3xl font-bold text-coffee-dark">Rp {{ number_format($stats['total_sales'], 0, ',', '.') }}</div>
        <div class="mt-4 text-green-500 text-xs font-bold flex items-center">
            <i class="fa-solid fa-arrow-up mr-1"></i> Healthy cashflow
        </div>
    </div>

    <!-- Stat 2 -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-md transition duration-300">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-110 transition">
            <i class="fa-solid fa-box-archive text-6xl text-coffee-dark"></i>
        </div>
        <div class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Total Orders</div>
        <div class="text-3xl font-bold text-coffee-dark">{{ $stats['orders_count'] }}</div>
        <div class="mt-4 text-gray-400 text-xs font-bold">Processed overall</div>
    </div>

    <!-- Stat 3 -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-md transition duration-300">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-110 transition">
            <i class="fa-solid fa-mug-hot text-6xl text-coffee-dark"></i>
        </div>
        <div class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Active Products</div>
        <div class="text-3xl font-bold text-coffee-dark">{{ $stats['products_count'] }}</div>
        <div class="mt-4 text-blue-500 text-xs font-bold">
            <a href="/dashboard/products" class="hover:underline">Manage Menu &rarr;</a>
        </div>
    </div>

    <!-- Stat 4 -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-md transition duration-300">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-110 transition">
            <i class="fa-solid fa-star text-6xl text-coffee-dark"></i>
        </div>
        <div class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Avg Rating</div>
        <div class="text-3xl font-bold text-coffee-dark">{{ number_format($stats['avg_rating'], 1) }} <span class="text-sm font-normal text-gray-400">/ 5</span></div>
        <div class="mt-4 text-orange-500 text-xs font-bold">
            <a href="/dashboard/reviews" class="hover:underline">
                <i class="fa-solid fa-comment mr-1"></i> {{ $stats['reviews_count'] }} Reviews &rarr;
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
    <!-- Chart -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 lg:col-span-2 flex flex-col justify-between">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800">Sales Analytics</h3>
            <span class="text-xs text-gray-400 font-semibold">Live Sales History</span>
        </div>
        <div class="relative w-full" style="height: 250px;">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 flex flex-col justify-between">
        <div>
            <h3 class="text-xl font-bold mb-6 text-gray-800">Recent Orders</h3>
            <div class="space-y-6">
                @forelse($recentOrders as $order)
                <div class="flex items-center justify-between border-b border-gray-50 pb-4 last:border-0 last:pb-0">
                    <div class="flex items-center space-x-4">
                        <div class="h-10 w-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-bold">
                            {{ strtoupper(substr($order->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="text-sm font-bold text-gray-800">{{ $order->user->name }}</div>
                            <div class="text-xs text-gray-400">{{ $order->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-bold text-coffee-dark">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                        <span class="inline-block px-2 py-0.5 text-[10px] font-bold rounded-full uppercase 
                            {{ $order->status == 'pending' ? 'bg-orange-100 text-orange-700' : '' }}
                            {{ $order->status == 'paid' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $order->status == 'cancelled' ? 'bg-red-100 text-red-700' : '' }}
                        ">
                            {{ $order->status }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-gray-400">No orders found.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Low Stock warning -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
        <h3 class="text-xl font-bold mb-6 text-gray-800"><i class="fa-solid fa-triangle-exclamation text-orange-500 mr-2"></i> Low Stock Alerts</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="pb-3 text-xs font-bold text-gray-400 uppercase">Product</th>
                        <th class="pb-3 text-xs font-bold text-gray-400 uppercase">Stock</th>
                        <th class="pb-3 text-xs font-bold text-gray-400 uppercase text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($lowStockProducts as $product)
                    <tr>
                        <td class="py-4 font-bold text-sm text-gray-800">{{ $product->name }}</td>
                        <td class="py-4">
                            <span class="px-2 py-1 rounded-lg text-xs font-bold {{ $product->stock <= 5 ? 'bg-red-100 text-red-700' : 'bg-orange-100 text-orange-700' }}">
                                {{ $product->stock }} Left
                            </span>
                        </td>
                        <td class="py-4 text-right">
                            <a href="/dashboard/products" class="text-xs text-orange-500 hover:underline font-bold">Restock</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="py-8 text-center text-gray-400 text-sm">All products are well stocked.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Navigation -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
        <h3 class="text-xl font-bold mb-6 text-gray-800">Quick Operations</h3>
        <div class="grid grid-cols-2 gap-4">
            <a href="/dashboard/pos" class="flex flex-col items-center justify-center p-6 bg-orange-50 hover:bg-orange-100 rounded-2xl border border-orange-100 transition group">
                <i class="fa-solid fa-cash-register text-3xl text-orange-500 mb-3 group-hover:scale-110 transition"></i>
                <span class="font-bold text-orange-900 text-sm text-center">New POS Order</span>
            </a>
            <a href="/dashboard/cashier" class="flex flex-col items-center justify-center p-6 bg-coffee-dark/5 hover:bg-coffee-dark/10 rounded-2xl border border-coffee-dark/10 transition group">
                <i class="fa-solid fa-receipt text-3xl text-coffee-dark mb-3 group-hover:scale-110 transition"></i>
                <span class="font-bold text-coffee-dark text-sm text-center">Active Orders</span>
            </a>
            <a href="/dashboard/products" class="flex flex-col items-center justify-center p-6 bg-blue-50 hover:bg-blue-100 rounded-2xl border border-blue-100 transition group">
                <i class="fa-solid fa-mug-hot text-3xl text-blue-500 mb-3 group-hover:scale-110 transition"></i>
                <span class="font-bold text-blue-900 text-sm text-center">Manage Products</span>
            </a>
            <a href="/dashboard/users" class="flex flex-col items-center justify-center p-6 bg-green-50 hover:bg-green-100 rounded-2xl border border-green-100 transition group">
                <i class="fa-solid fa-users text-3xl text-green-500 mb-3 group-hover:scale-110 transition"></i>
                <span class="font-bold text-green-900 text-sm text-center">Manage Users</span>
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        // Prepare sales data from controller
        const dates = {!! json_encode($salesData->pluck('date')) !!};
        const totals = {!! json_encode($salesData->pluck('total')) !!};
        
        // Add default data if empty
        const chartLabels = dates.length ? dates : ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        const chartData = totals.length ? totals : [0, 0, 0, 0, 0, 0, 0];

        const gradient = ctx.createLinearGradient(0, 0, 0, 200);
        gradient.addColorStop(0, 'rgba(249, 115, 22, 0.4)');
        gradient.addColorStop(1, 'rgba(249, 115, 22, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Sales (Rp)',
                    data: chartData,
                    borderColor: '#f97316',
                    borderWidth: 3,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#f97316',
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            },
                            font: {
                                family: 'Outfit'
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                family: 'Outfit'
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
