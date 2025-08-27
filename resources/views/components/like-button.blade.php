@props([
    'review',
    'size' => 'md'
])

@php
    $sizeClasses = [
        'sm' => 'text-sm',
        'md' => 'text-base',
        'lg' => 'text-lg'
    ];
    
    $currentSize = $sizeClasses[$size] ?? $sizeClasses['md'];
    $isLiked = auth()->check() ? auth()->user()->hasLikedReview($review) : false;
    $likesCount = $review->likes_count;
@endphp

@auth
<div x-data="likeButton({{ $review->id }}, {{ $isLiked ? 'true' : 'false' }}, {{ $likesCount }})" 
     class="flex items-center space-x-1">
    <button 
        @click="toggle()"
        :disabled="loading"
        :class="{
            'text-red-500': liked && !loading,
            'text-slate-400 hover:text-red-500': !liked && !loading,
            'opacity-50 cursor-not-allowed': loading
        }"
        class="{{ $currentSize }} transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-2 rounded p-1">
        
        <svg x-show="!loading" class="w-5 h-5" :fill="liked ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
        </svg>
        
        <svg x-show="loading" class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
    </button>
    
    <span x-text="count" class="{{ $currentSize }} text-slate-600 font-medium min-w-[2rem]"></span>
</div>
@else
<div class="flex items-center space-x-1 text-slate-400">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
    </svg>
    <span class="{{ $currentSize }} text-slate-600 font-medium">{{ $likesCount }}</span>
</div>
@endauth

<script>
function likeButton(reviewId, initialLiked = false, initialCount = 0) {
    return {
        liked: initialLiked,
        count: initialCount,
        loading: false,
        
        async toggle() {
            if (this.loading) return;
            
            this.loading = true;
            
            try {
                const response = await fetch(`/api/reviews/${reviewId}/like`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    this.liked = data.liked;
                    this.count = data.likes_count;
                } else {
                    console.error('Like action failed:', data.message);
                }
            } catch (error) {
                console.error('Like action error:', error);
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>