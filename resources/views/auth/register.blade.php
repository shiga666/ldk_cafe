@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 hero-gradient py-20">
    <div class="max-w-md w-full bg-white/90 backdrop-blur-md p-10 rounded-[3rem] shadow-2xl">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-coffee-dark">Create Account</h2>
            <p class="text-gray-500 mt-2">Join our coffee club and get exclusive rewards.</p>
        </div>

        <form action="/register" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Full Name</label>
                <input type="text" name="name" required class="w-full px-6 py-4 rounded-2xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition" placeholder="John Doe">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                <input type="email" name="email" required class="w-full px-6 py-4 rounded-2xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition" placeholder="name@example.com">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-6 py-4 rounded-2xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition" placeholder="••••••••">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Confirm Password</label>
                <input type="password" name="password_confirmation" required class="w-full px-6 py-4 rounded-2xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition" placeholder="••••••••">
            </div>

            <div class="flex items-start">
                <input type="checkbox" required class="mt-1 rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                <span class="ml-2 text-xs text-gray-600 leading-relaxed">By signing up, I agree to the Terms of Service and Privacy Policy.</span>
            </div>

            <button type="submit" class="w-full bg-orange-500 text-white py-4 rounded-2xl font-bold text-lg hover:bg-orange-600 transition shadow-lg active:scale-95">
                Join Now
            </button>
        </form>

        <div class="mt-10 text-center">
            <p class="text-gray-500">Already a member? <a href="/login" class="text-orange-600 font-bold hover:underline">Login here</a></p>
        </div>
    </div>
</div>
@endsection
