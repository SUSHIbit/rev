<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>
    
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                    Welcome back, {{ auth()->user()->name }}!
                </h2>
                <p class="mt-1 text-sm text-slate-600">
                    You're a {{ auth()->user()->title }} with {{ auth()->user()->review_count }} reviews
                </p>
            </div>
            <div class="mt-4 sm:mt-0 flex space-x-3">
                <a href="#" class="btn-primary">
                    Write Review
                </a>
                <a href="#" class="btn-outline">
                    Add Cafe
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="card">
                    <div class="card-body">
                        <div class="flex items-center">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-slate-900">{{ auth()->user()->review_count }}</h3>
                                <p class="text-sm text-slate-600">Reviews Written</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="flex items-center">
                            <div class="p-2 bg-green-100 rounded-lg">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-slate-900">{{ auth()->user()->follower_count }}</h3>
                                <p class="text-sm text-slate-600">Followers</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="flex items-center">
                            <div class="p-2 bg-purple-100 rounded-lg">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-slate-900">0</h3>
                                <p class="text-sm text-slate-600">Total Likes</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="flex items-center">
                            <div class="p-2 bg-yellow-100 rounded-lg">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-slate-900">{{ auth()->user()->title }}</h3>
                                <p class="text-sm text-slate-600">Current Title</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity & Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Reviews -->
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-slate-900">Your Recent Reviews</h3>
                            <a href="#" class="text-sm text-slate-600 hover:text-slate-900">View all</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- We'll populate this with actual reviews later -->
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                            <p class="text-slate-600 mb-4">You haven't written any reviews yet</p>
                            <a href="#" class="btn-primary">Write Your First Review</a>
                        </div>
                    </div>
                </div>

                <!-- Activity Feed -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-lg font-semibold text-slate-900">Activity Feed</h3>
                    </div>
                    <div class="card-body">
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <p class="text-slate-600 mb-4">Follow other reviewers to see their activity here</p>
                            <a href="#" class="btn-outline">Discover Reviewers</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Progress towards next title -->
            @php
                $nextTitleRequirements = [
                    'Intern' => ['next' => 'Junior Reviewer', 'required' => 5],
                    'Junior Reviewer' => ['next' => 'Senior Reviewer', 'required' => 15],
                    'Senior Reviewer' => ['next' => 'Expert Critic', 'required' => 30],
                    'Expert Critic' => ['next' => 'Master Reviewer', 'required' => 50],
                    'Master Reviewer' => ['next' => 'Legend', 'required' => 100],
                ];
                
                $currentTitle = auth()->user()->title;
                $currentReviews = auth()->user()->review_count;
                $nextTitle = $nextTitleRequirements[$currentTitle] ?? null;
                
                // Calculate progress class (rounded to nearest 10%)
                $progressClass = 'progress-0';
                if ($nextTitle) {
                    $percentage = min(100, ($currentReviews / $nextTitle['required']) * 100);
                    $roundedPercentage = round($percentage, -1); // Round to nearest 10
                    $progressClass = 'progress-' . $roundedPercentage;
                }
            @endphp

            @if($nextTitle)
                <div class="mt-8 card">
                    <div class="card-body">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">Progress to {{ $nextTitle['next'] }}</h3>
                                <p class="text-sm text-slate-600">{{ $currentReviews }} / {{ $nextTitle['required'] }} reviews</p>
                            </div>
                            <span class="badge badge-primary">{{ $nextTitle['required'] - $currentReviews }} reviews to go!</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-3">
                            <div class="bg-slate-900 h-3 rounded-full transition-all duration-500 {{ $progressClass }}"></div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>