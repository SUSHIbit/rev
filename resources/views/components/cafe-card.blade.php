@props([
    'cafe',
    'size' => 'md',
    'showDescription' => true
])

@php
    $sizes = [
        'sm' => [
            'card' => 'p-4',
            'title' => 'text-base',
            'text' => 'text-sm',
            'rating' => 'sm'
        ],
        'md' => [
            'card' => 'p-6',
            'title' => 'text-lg',
            'text' => 'text-base',
            'rating' => 'md'
        ],
        'lg' => [
            'card' => 'p-8',
            'title' => 'text-xl',
            'text' => 'text-lg',
            'rating' => 'lg'
        ]
    ];
    
    $currentSize = $sizes[$size] ?? $sizes['md'];
@endphp

<div {{ $attributes->merge(['class' => 'card hover:shadow-lg transition-shadow duration-200']) }}>
    <div class="{{ $currentSize['card'] }}">
        <!-- Cafe Header -->
        <div class="flex items-start justify-between mb-3">
            <div class="flex-1 min-w-0">
                <h3 class="font-semibold text-slate-900 {{ $currentSize['title'] }} mb-1">
                    <a href="{{ route('cafes.show', $cafe->slug) }}" 
                       class="hover:text-slate-700 transition-colors">
                        {{ $cafe->name }}
                    </a>
                </h3>
                <p class="text-slate-600 {{ $currentSize['text'] }} flex items-center">
                    <svg class="w-4 h-4 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    {{ $cafe->city }}, {{ $cafe->country }}
                </p>
            </div>
        </div>

        <!-- Overall Rating -->
        @if($cafe->total_reviews > 0)
            <div class="flex items-center mb-3">
                <x-star-rating :rating="$cafe->overall_rating" 
                              :size="$currentSize['rating']" 
                              readonly 
                              show-value />
                <span class="ml-2 text-slate-500 {{ $currentSize['text'] }}">
                    ({{ $cafe->total_reviews }} {{ Str::plural('review', $cafe->total_reviews) }})
                </span>
            </div>
        @else
            <div class="flex items-center mb-3">
                <x-star-rating :rating="0" 
                              :size="$currentSize['rating']" 
                              readonly />
                <span class="ml-2 text-slate-500 {{ $currentSize['text'] }}">
                    No reviews yet
                </span>
            </div>
        @endif

        <!-- Category Ratings (if reviews exist) -->
        @if($cafe->total_reviews > 0)
            <div class="grid grid-cols-2 gap-2 mb-4 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-600">Coffee:</span>
                    <span class="font-medium text-slate-900">{{ number_format($cafe->avg_coffee_rating, 1) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-600">Food:</span>
                    <span class="font-medium text-slate-900">{{ number_format($cafe->avg_food_rating, 1) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-600">Atmosphere:</span>
                    <span class="font-medium text-slate-900">{{ number_format($cafe->avg_atmosphere_rating, 1) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-600">Service:</span>
                    <span class="font-medium text-slate-900">{{ number_format($cafe->avg_service_rating, 1) }}</span>
                </div>
            </div>
        @endif

        <!-- Description -->
        @if($showDescription && $cafe->description)
            <p class="text-slate-600 {{ $currentSize['text'] }} line-clamp-2 mb-4">
                {{ $cafe->description }}
            </p>
        @endif

        <!-- Footer -->
        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
            <span class="text-slate-500 text-sm">
                Added by {{ $cafe->creator->name }}
            </span>
            <div class="flex items-center space-x-2">
                <a href="{{ route('cafes.show', $cafe->slug) }}" 
                   class="btn btn-outline btn-sm">
                    View Details
                </a>
            </div>
        </div>
    </div>
</div>