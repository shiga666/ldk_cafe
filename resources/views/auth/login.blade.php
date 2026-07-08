@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 hero-gradient">
    <div class="max-w-md w-full bg-white/90 backdrop-blur-md p-10 rounded-[3rem] shadow-2xl">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-coffee-dark">Welcome Back</h2>
            <p class="text-gray-500 mt-2">Enter your details to enjoy your coffee.</p>
        </div>

        <form action="/login" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                <input type="email" name="email" required class="w-full px-6 py-4 rounded-2xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition" placeholder="name@example.com">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-6 py-4 rounded-2xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition" placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center">
                    <input type="checkbox" class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                    <span class="ml-2 text-gray-600">Remember me</span>
                </label>
                <a href="#" class="text-orange-600 font-bold hover:underline">Forgot Password?</a>
            </div>

            <button type="submit" class="w-full bg-coffee-dark text-white py-4 rounded-2xl font-bold text-lg hover:bg-orange-600 transition shadow-lg active:scale-95">
                Sign In
            </button>
        </form>

        <div class="mt-10 text-center">
            <p class="text-gray-500">Don't have an account? <a href="/register" class="text-orange-600 font-bold hover:underline">Register here</a></p>
        </div>

        <!-- Google Login Option -->
        <div class="mt-8 pt-8 border-t border-gray-200">
            <button class="w-full bg-white border border-gray-300 text-gray-700 py-4 rounded-2xl font-bold flex items-center justify-center space-x-3 hover:bg-gray-50 transition">
                <img src="https://www.svgrepo.com/show/355037/google.svg" class="w-5 h-5">
                <span>Sign in with Google</span>
            </button>
        </div>
    </div>
</div>
@endsection
