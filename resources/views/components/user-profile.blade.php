@props([
    'user',
    'showBio' => true,
    'showStats' => true,
    'showFollowButton' => true,
    'size' => 'md'
])

@php
    $sizes = [
        'sm' => [
            'avatar' => 'w-10 h-10',
            'name' => 'text-sm',
            'title' => 'text-xs',
            'stats' => 'text-xs'
        ],
        'md' => [
            'avatar' => 'w-12 h-12',
            'name' => 'text-base',
            'title' => 'text-sm',
            'stats' => 'text-sm'
        ],
        'lg' => [
            'avatar' => 'w-16 h-16',
            'name' => 'text-lg',
            'title' => 'text-base',
            'stats' => 'text-base'
        ]
    ];
    
    $currentSize = $sizes[$size] ?? $sizes['md'];
@endphp

<div {{ $attributes->merge(['class' => 'flex items-start space-x-3']) }}>
    <!-- Avatar -->
    <div class="flex-shrink-0">
        @if($user->avatar)
            <img src="{{ Storage::url($user->avatar) }}" 
                 alt="{{ $user->name }}" 
                 class="{{ $currentSize['avatar'] }} rounded-full object-cover border-2 border-slate-200">
        @else
            <div class="{{ $currentSize['avatar'] }} rounded-full bg-slate-200 flex items-center justify-center border-2 border-slate-200">
                <span class="font-semibold text-slate-600 {{ $currentSize['name'] }}">
                    {{ substr($user->name, 0, 1) }}
                </span>
            </div>
        @endif
    </div>

    <!-- User Info -->
    <div class="flex-1 min-w-0">
        <div class="flex items-center justify-between">
            <div class="flex-1 min-w-0">
                <!-- Name and Title -->
                <div class="flex items-center space-x-2">
                    <h3 class="font-semibold text-slate-900 {{ $currentSize['name'] }} truncate">
                        {{ $user->name }}
                    </h3>
                    <span class="badge badge-primary {{ $currentSize['title'] }}">
                        {{ $user->title }}
                    </span>
                </div>

                <!-- Bio -->
                @if($showBio && $user->bio)
                    <p class="mt-1 text-slate-600 {{ $currentSize['stats'] }} line-clamp-2">
                        {{ $user->bio }}
                    </p>
                @endif

                <!-- Stats -->
                @if($showStats)
                    <div class="mt-2 flex items-center space-x-4 {{ $currentSize['stats'] }} text-slate-500">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                            {{ number_format($user->review_count) }} reviews
                        </span>
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            {{ number_format($user->follower_count) }} followers
                        </span>
                        <span class="flex items-center">
                            {{ number_format($user->following_count) }} following
                        </span>
                    </div>
                @endif
            </div>

            <!-- Follow Button -->
            @if($showFollowButton && auth()->check() && auth()->id() !== $user->id)
                <x-follow-button :user="$user" size="sm" />
            @endif
        </div>
    </div>
</div>