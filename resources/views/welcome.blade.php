<x-app-layout>
    <x-slot name="title">Welcome</x-slot>

    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-slate-50 to-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="text-center">
                <h1 class="text-4xl lg:text-6xl font-bold text-slate-900 mb-6 text-balance">
                    Discover Your Perfect 
                    <span class="text-slate-700">Coffee Experience</span>
                </h1>
                <p class="text-xl text-slate-600 mb-8 max-w-2xl mx-auto text-balance">
                    Join thousands of coffee lovers sharing authentic reviews of cafes worldwide. Find your next favorite spot or share your discoveries.
                </p>
                
                <!-- Search Bar -->
                <div class="max-w-md mx-auto mb-8">
                    <x-search-bar />
                </div>
                
                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    @guest
                        <a href="{{ route('register') }}" class="btn-primary btn-lg">
                            Join the Community
                        </a>
                        <a href="{{ route('login') }}" class="btn-outline btn-lg">
                            Sign In
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn-primary btn-lg">
                            Go to Dashboard
                        </a>
                        <a href="{{ route('cafes.index') }}" class="btn-outline btn-lg">
                            Explore Cafes
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 mb-4">Why Choose CafeReview?</h2>
                <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                    Our platform makes it easy to discover great cafes and share your experiences with a community of fellow coffee enthusiasts.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 mb-2">Smart Search</h3>
                    <p class="text-slate-600">
                        Find cafes by location, rating, or atmosphere. Our intelligent search helps you discover exactly what you're looking for.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.364 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.364-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 mb-2">Detailed Reviews</h3>
                    <p class="text-slate-600">
                        Rate cafes across 5 categories: coffee quality, food, atmosphere, service, and value. Add photos and detailed experiences.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 mb-2">Vibrant Community</h3>
                    <p class="text-slate-600">
                        Follow fellow coffee lovers, like reviews, and build your reputation as a trusted reviewer in the community.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Popular Reviews Section -->
    <div class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 mb-4">Popular Reviews</h2>
                <p class="text-lg text-slate-600">See what the community is saying about their favorite cafes</p>
            </div>
            
            <!-- Placeholder for popular reviews -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @for($i = 1; $i <= 3; $i++)
                <div class="card">
                    <div class="card-body">
                        <div class="flex items-center mb-3">
                            <div class="w-10 h-10 bg-slate-200 rounded-full flex items-center justify-center mr-3">
                                <span class="font-semibold text-slate-600">{{ chr(64 + $i) }}</span>
                            </div>
                            <div>
                                <div class="font-medium text-slate-900">Sample Reviewer {{ $i }}</div>
                                <div class="text-sm text-slate-500">Expert Critic</div>
                            </div>
                        </div>
                        <h3 class="font-semibold text-slate-900 mb-2">Sample Cafe {{ $i }}</h3>
                        <div class="flex items-center mb-2">
                            <x-star-rating :rating="4.5" size="sm" readonly />
                            <span class="ml-2 text-sm text-slate-600">4.5 overall</span>
                        </div>
                        <p class="text-slate-600 text-sm line-clamp-3">
                            This is a sample review to show how the review cards will look. In the actual app, this will contain real user reviews with their authentic experiences.
                        </p>
                        <div class="mt-4 flex items-center justify-between text-sm text-slate-500">
                            <span>2 days ago</span>
                            <div class="flex items-center space-x-3">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                    </svg>
                                    {{ 15 + $i }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @endfor
            </div>
            
            <div class="text-center mt-8">
                <a href="{{ route('cafes.index') }}" class="btn-outline">Browse All Cafes</a>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="py-16 bg-white">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-slate-900 mb-4">Ready to Start Reviewing?</h2>
            <p class="text-lg text-slate-600 mb-8">
                Join our community of coffee enthusiasts and start sharing your cafe experiences today.
            </p>
            @guest
                <a href="{{ route('register') }}" class="btn-primary btn-lg">
                    Get Started Free
                </a>
            @else
                <a href="{{ route('cafes.create') }}" class="btn-primary btn-lg">
                    Add Your First Cafe
                </a>
            @endguest
        </div>
    </div>
</x-app-layout>