<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - LDK Cafe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .bg-coffee-dark { background-color: #2C1810; }
        .sidebar-active { background-color: #4E342E; border-left: 4px solid #F97316; }
    </style>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-coffee-dark text-white flex-shrink-0 hidden lg:flex flex-col">
        <div class="p-6 text-2xl font-bold border-b border-white/10">
            LDK<span class="text-orange-500">.DASH</span>
        </div>
        <nav class="flex-1 mt-6 px-4 space-y-2 overflow-y-auto">
            @if(in_array(auth()->user()->role, ['superadmin']))
            <a href="/dashboard/admin" class="flex items-center px-4 py-3 rounded-xl hover:bg-white/10 transition group {{ Request::is('dashboard/admin*') ? 'sidebar-active' : '' }}">
                <i class="fa-solid fa-chart-line w-8"></i> Overview
            </a>
            @endif
            
            <div class="pt-4 pb-2 px-4 text-xs font-bold text-gray-500 uppercase">Operations</div>
            <a href="/dashboard/cashier" class="flex items-center px-4 py-3 rounded-xl hover:bg-white/10 transition group {{ Request::is('dashboard/cashier*') ? 'sidebar-active' : '' }}">
                <i class="fa-solid fa-receipt w-8"></i> Active Orders
            </a>
            <a href="/dashboard/pos" class="flex items-center px-4 py-3 rounded-xl hover:bg-white/10 transition group {{ Request::is('dashboard/pos*') ? 'sidebar-active' : '' }}">
                <i class="fa-solid fa-cash-register w-8"></i> New Order (POS)
            </a>
            @if(in_array(auth()->user()->role, ['superadmin', 'chef']))
            <a href="/dashboard/kitchen" class="flex items-center px-4 py-3 rounded-xl hover:bg-white/10 transition group {{ Request::is('dashboard/kitchen*') ? 'sidebar-active' : '' }}">
                <i class="fa-solid fa-fire-burner w-8"></i> Kitchen Board
            </a>
            @endif
            
            @if(in_array(auth()->user()->role, ['superadmin']))
            <div class="pt-4 pb-2 px-4 text-xs font-bold text-gray-500 uppercase">Management</div>
            <a href="/dashboard/products" class="flex items-center px-4 py-3 rounded-xl hover:bg-white/10 transition group {{ Request::is('dashboard/products*') ? 'sidebar-active' : '' }}">
                <i class="fa-solid fa-mug-hot w-8"></i> Products
            </a>
            <a href="/dashboard/users" class="flex items-center px-4 py-3 rounded-xl hover:bg-white/10 transition group {{ Request::is('dashboard/users*') ? 'sidebar-active' : '' }}">
                <i class="fa-solid fa-users w-8"></i> Users
            </a>
            <a href="/dashboard/reviews" class="flex items-center px-4 py-3 rounded-xl hover:bg-white/10 transition group {{ Request::is('dashboard/reviews*') ? 'sidebar-active' : '' }}">
                <i class="fa-solid fa-star w-8"></i> Reviews
            </a>
            @endif
        </nav>
        <div class="p-4 border-t border-white/10">
            <a href="/" class="flex items-center px-4 py-3 text-gray-400 hover:text-white">
                <i class="fa-solid fa-arrow-left w-8"></i> Back to Site
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="h-16 bg-white border-b flex items-center justify-between px-8">
            <div class="flex items-center lg:hidden">
                <button class="text-coffee-dark text-xl"><i class="fa-solid fa-bars"></i></button>
                <span class="ml-4 font-bold">LDK.DASH</span>
            </div>
            <div class="text-sm font-medium text-gray-500">Welcome back, <span class="text-coffee-dark font-bold">{{ auth()->user()->name }}</span> ({{ ucfirst(auth()->user()->role) }})</div>
            <div class="flex items-center space-x-4">
                <form action="/logout" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-gray-400 hover:text-red-500 transition text-sm font-bold flex items-center space-x-1">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Logout</span>
                    </button>
                </form>
                <div class="h-8 w-8 rounded-full bg-orange-500 flex items-center justify-center text-white font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>
        
        <main class="flex-1 overflow-y-auto p-8">
            @yield('content')
        </main>
    </div>

</body>
</html>
