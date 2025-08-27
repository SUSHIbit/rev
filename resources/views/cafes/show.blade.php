<x-app-layout>
    <x-slot name="title">{{ $cafe->name }}</x-slot>
    
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Cafe Header -->
            <div class="bg-white rounded-lg shadow-sm border border-slate-200 mb-8">
                <div class="p-8">
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-4">
                                <h1 class="text-3xl font-bold text-slate-900 mr-4">{{ $cafe->name }}</h1>
                                @if($cafe->total_reviews > 0)
                                    <div class="flex items-center">
                                        <x-star-rating :rating="$cafe->overall_rating" size="lg" readonly show-value />
                                        <span class="ml-2 text-slate-600">({{ $cafe->total_reviews }} {{ Str::plural('review', $cafe->total_reviews) }})</span>
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center text-slate-600 mb-4">
                                <svg class="w-5 h-5 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span>{{ $cafe->full_address }}</span>
                            </div>

                            @if($cafe->description)
                                <p class="text-slate-700 mb-6">{{ $cafe->description }}</p>
                            @endif

                            <!-- Contact Information -->
                            <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-6 space-y-2 sm:space-y-0 text-sm">
                                @if($cafe->phone)
                                    <div class="flex items-center text-slate-600">
                                        <svg class="w-4 h-4 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                        </svg>
                                        {{ $cafe->phone }}
                                    </div>
                                @endif
                                @if($cafe->website)
                                    <a href="{{ $cafe->website }}" target="_blank" class="flex items-center text-slate-600 hover:text-slate-900">
                                        <svg class="w-4 h-4 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                        </svg>
                                        Visit Website
                                    </a>
                                @endif
                                <div class="flex items-center text-slate-500">
                                    <span>Added by {{ $cafe->creator->name }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-6 lg:mt-0 lg:ml-8 flex flex-col space-y-3">
                            <a href="#" class="btn-primary">
                                Write Review
                            </a>
                            <a href="{{ route('cafes.index') }}" class="btn-outline">
                                Back to Cafes
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category Ratings Overview -->
            @if($cafe->total_reviews > 0)
                <div class="bg-white rounded-lg shadow-sm border border-slate-200 mb-8 p-6">
                    <h2 class="text-xl font-semibold text-slate-900 mb-4">Rating Breakdown</h2>
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-slate-900">{{ number_format($cafe->avg_coffee_rating, 1) }}</div>
                            <div class="text-sm text-slate-600 mb-1">Coffee Quality</div>
                            <x-star-rating :rating="$cafe->avg_coffee_rating" size="sm" readonly />
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-slate-900">{{ number_format($cafe->avg_food_rating, 1) }}</div>
                            <div class="text-sm text-slate-600 mb-1">Food Quality</div>
                            <x-star-rating :rating="$cafe->avg_food_rating" size="sm" readonly />
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-slate-900">{{ number_format($cafe->avg_atmosphere_rating, 1) }}</div>
                            <div class="text-sm text-slate-600 mb-1">Atmosphere</div>
                            <x-star-rating :rating="$cafe->avg_atmosphere_rating" size="sm" readonly />
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-slate-900">{{ number_format($cafe->avg_service_rating, 1) }}</div>
                            <div class="text-sm text-slate-600 mb-1">Service</div>
                            <x-star-rating :rating="$cafe->avg_service_rating" size="sm" readonly />
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-slate-900">{{ number_format($cafe->avg_value_rating, 1) }}</div>
                            <div class="text-sm text-slate-600 mb-1">Value for Money</div>
                            <x-star-rating :rating="$cafe->avg_value_rating" size="sm" readonly />
                        </div>
                    </div>
                </div>
            @endif

            <!-- Reviews Section -->
            <div class="bg-white rounded-lg shadow-sm border border-slate-200">
                <div class="p-6 border-b border-slate-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-semibold text-slate-900">
                            Reviews ({{ $cafe->reviews->count() }})
                        </h2>
                        <a href="#" class="btn-primary">
                            Write Review
                        </a>
                    </div>
                </div>

                @if($cafe->reviews->count() > 0)
                    <div class="divide-y divide-slate-200">
                        @foreach($cafe->reviews as $review)
                            <!-- We'll create the ReviewCard component in Phase 5 -->
                            <div class="p-6">
                                <div class="flex items-start space-x-3">
                                    <x-user-profile :user="$review->user" size="sm" :show-bio="false" :show-stats="false" :show-follow-button="false" />
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between mb-2">
                                            <x-star-rating :rating="$review->overall_rating" size="sm" readonly show-value />
                                            <span class="text-sm text-slate-500">{{ $review->created_at->diffForHumans() }}</span>
                                        </div>
                                        @if($review->review_text)
                                            <p class="text-slate-700">{{ $review->review_text }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-12 text-center">
                        <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-slate-900 mb-2">No reviews yet</h3>
                        <p class="text-slate-600 mb-6">Be the first to share your experience at {{ $cafe->name }}!</p>
                        <a href="#" class="btn-primary">
                            Write the First Review
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>