@extends('layouts.dashboard')

@section('content')
<div>
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Reviews & Moderation</h1>
        <p class="text-gray-500">Monitor and moderate customer reviews and ratings for all products.</p>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 text-green-800 rounded-xl font-bold border border-green-100 flex items-center">
        <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
    </div>
    @endif

    <!-- Reviews Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($reviews as $review)
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 flex flex-col justify-between group hover:shadow-md transition duration-300">
            <div>
                <!-- Reviewer & Rating Header -->
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-bold">
                            {{ strtoupper(substr($review->user->name ?? 'Guest', 0, 1)) }}
                        </div>
                        <div>
                            <div class="font-bold text-gray-800 text-sm">{{ $review->user->name ?? 'Guest' }}</div>
                            <div class="text-[10px] text-gray-400 font-semibold">{{ $review->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    
                    <form action="/dashboard/reviews/{{ $review->id }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this review?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </div>

                <!-- Product Subject -->
                <div class="mb-3">
                    <span class="text-xs text-gray-400 font-semibold">Reviewed Product:</span>
                    <div class="text-xs font-bold text-orange-600 mt-0.5">
                        {{ $review->product->name ?? 'Deleted Product' }}
                    </div>
                </div>

                <!-- Star Rating -->
                <div class="flex items-center space-x-1 mb-3">
                    @for($i = 1; $i <= 5; $i++)
                    <i class="fa-solid fa-star text-xs {{ $i <= $review->rating ? 'text-orange-500' : 'text-gray-200' }}"></i>
                    @endfor
                </div>

                <!-- Comment Content -->
                <p class="text-gray-600 text-sm italic font-medium leading-relaxed">
                    "{{ $review->comment }}"
                </p>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white p-12 text-center text-gray-400 rounded-[2rem] border border-gray-100">
            <i class="fa-solid fa-star text-4xl mb-4 opacity-20"></i>
            <p>No customer reviews found yet.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
