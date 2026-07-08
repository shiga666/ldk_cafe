@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient min-h-screen flex items-center justify-center text-center px-4">
    <div class="max-w-3xl" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 100)">
        <h1 x-show="loaded" x-transition:enter="transition ease-out duration-1000" x-transition:enter-start="opacity-0 transform translate-y-10" class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
            Elevate Your <br> <span class="text-orange-400">Coffee Ritual</span>
        </h1>
        <p x-show="loaded" x-transition:enter="transition ease-out duration-1000 delay-300" class="text-xl text-gray-200 mb-10 max-w-xl mx-auto">
            Experience the perfect blend of artisanal beans and modern comfort at LDK Cafe.
        </p>
        <div x-show="loaded" x-transition:enter="transition ease-out duration-1000 delay-500" class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="/menu" class="bg-orange-500 text-white px-10 py-4 rounded-full font-bold text-lg hover:bg-orange-600 transition transform hover:scale-105 shadow-2xl">
                Order Now
            </a>
            <a href="#about" class="glass text-white px-10 py-4 rounded-full font-bold text-lg hover:bg-white/30 transition">
                Our Story
            </a>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            <div class="flex-1">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&q=80&w=800" class="rounded-[3rem] shadow-2xl relative z-10">
                    <div class="absolute -bottom-6 -right-6 w-64 h-64 bg-orange-100 rounded-full -z-0"></div>
                </div>
            </div>
            <div class="flex-1">
                <h2 class="text-4xl font-bold mb-6 text-coffee-dark">The Story Behind <br> Our Perfect Brew</h2>
                <p class="text-gray-500 mb-6 leading-relaxed">
                    Started as a small gathering of coffee enthusiasts, LDK Cafe has grown into a sanctuary for those who appreciate the finer notes of a well-roasted bean. Our journey began in 2024 with a simple mission: to bridge the gap between artisanal excellence and everyday comfort.
                </p>
                <div class="space-y-4 mb-10">
                    <div class="flex items-center space-x-4">
                        <div class="bg-orange-500/10 p-3 rounded-xl text-orange-600"><i class="fa-solid fa-seedling"></i></div>
                        <p class="font-bold">Sourced from The Best Producers</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="bg-orange-500/10 p-3 rounded-xl text-orange-600"><i class="fa-solid fa-fire-burner"></i></div>
                        <p class="font-bold">In-house Small Batch Roasting</p>
                    </div>
                </div>
                <button class="border-2 border-coffee-dark text-coffee-dark px-10 py-4 rounded-full font-bold hover:bg-coffee-dark hover:text-white transition">Read More</button>
            </div>
        </div>
    </div>
</section>

<!-- Reviews Section -->
<section class="py-24 bg-coffee-light">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">What They Say</h2>
            <p class="text-gray-500">Love from our regular caffeine seekers.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-[2rem] shadow-xl relative group">
                <div class="absolute -top-4 right-8 bg-orange-500 text-white p-4 rounded-2xl shadow-lg group-hover:-translate-y-2 transition">
                    <i class="fa-solid fa-quote-right text-2xl"></i>
                </div>
                <div class="flex text-orange-400 mb-6">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="text-gray-600 italic mb-8">"The best Latte in town. The atmosphere is so cozy, perfect for working or just relaxing with friends."</p>
                <div class="flex items-center space-x-4">
                    <div class="h-12 w-12 rounded-full bg-gray-200"></div>
                    <div>
                        <p class="font-bold text-coffee-dark">Andi Rosa</p>
                        <p class="text-xs text-gray-400">Regular Member</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-[2rem] shadow-xl relative group">
                <div class="absolute -top-4 right-8 bg-orange-500 text-white p-4 rounded-2xl shadow-lg group-hover:-translate-y-2 transition">
                    <i class="fa-solid fa-quote-right text-2xl"></i>
                </div>
                <div class="flex text-orange-400 mb-6">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="text-gray-600 italic mb-8">"Their food are out of this world!"</p>
                <div class="flex items-center space-x-4">
                    <div class="h-12 w-12 rounded-full bg-gray-200"></div>
                    <div>
                        <p class="font-bold text-coffee-dark">Wanwan</p>
                        <p class="text-xs text-gray-400">Coffee Enthusiast</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-[2rem] shadow-xl relative group">
                <div class="absolute -top-4 right-8 bg-orange-500 text-white p-4 rounded-2xl shadow-lg group-hover:-translate-y-2 transition">
                    <i class="fa-solid fa-quote-right text-2xl"></i>
                </div>
                <div class="flex text-orange-400 mb-6">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="text-gray-600 italic mb-8">"I love their non-coffee selection too. The iced tea is so refreshing and the service is always top notch."</p>
                <div class="flex items-center space-x-4">
                    <div class="h-12 w-12 rounded-full bg-gray-200"></div>
                    <div>
                        <p class="font-bold text-coffee-dark">Kamorii Kiriko</p>
                        <p class="text-xs text-gray-400">Regular Customer</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Categories -->
<section class="py-24 max-w-7xl mx-auto px-4">
    <div class="text-center mb-16">
        <h2 class="text-4xl font-bold mb-4">Crafted Just for You</h2>
        <div class="w-20 h-1 bg-orange-500 mx-auto"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Category Card -->
        <div class="group relative overflow-hidden rounded-3xl h-96 shadow-2xl cursor-pointer">
            <img src="https://images.unsplash.com/photo-1541167760496-162955ed8a9f?auto=format&fit=crop&q=80&w=800" class="absolute inset-0 w-full h-full object-cover transition duration-500 group-hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
            <div class="absolute bottom-8 left-8 text-white">
                <h3 class="text-2xl font-bold">Signature Coffee</h3>
                <p class="text-gray-300">Single origin & house blends</p>
            </div>
        </div>

        <div class="group relative overflow-hidden rounded-3xl h-96 shadow-2xl cursor-pointer">
            <img src="https://images.unsplash.com/photo-1550617931-e17a7b70dce2?auto=format&fit=crop&q=80&w=800" class="absolute inset-0 w-full h-full object-cover transition duration-500 group-hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
            <div class="absolute bottom-8 left-8 text-white">
                <h3 class="text-2xl font-bold">Fresh Cooked Meals</h3>
                <p class="text-gray-300">With Fresh Ing</p>
            </div>
        </div>

        <div class="group relative overflow-hidden rounded-3xl h-96 shadow-2xl cursor-pointer">
            <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&q=80&w=800" class="absolute inset-0 w-full h-full object-cover transition duration-500 group-hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
            <div class="absolute bottom-8 left-8 text-white">
                <h3 class="text-2xl font-bold">Non-Caffeine</h3>
                <p class="text-gray-300">Teas & refreshing juices</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="bg-coffee-dark py-20 rounded-[3rem] mx-4 mb-20 text-white text-center">
    <h2 class="text-4xl font-bold mb-6">Join the Member Club</h2>
    <p class="text-gray-400 mb-10 max-w-2xl mx-auto px-4">Get 20% discount on your first order and earn points for every sip.</p>
    <a href="/register" class="bg-white text-coffee px-12 py-4 rounded-full font-bold text-lg hover:bg-gray-200 transition inline-block">
        Sign Up Free
    </a>
</section>
@endsection
