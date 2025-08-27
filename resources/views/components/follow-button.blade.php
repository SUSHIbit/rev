@props([
    'user',
    'size' => 'md'
])

@php
    $sizeClasses = [
        'sm' => 'px-3 py-1 text-sm',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-6 py-3 text-base'
    ];
    
    $currentSize = $sizeClasses[$size] ?? $sizeClasses['md'];
    $isFollowing = auth()->check() ? auth()->user()->isFollowing($user) : false;
@endphp

@auth
<div x-data="followButton({{ $user->id }}, {{ $isFollowing ? 'true' : 'false' }})">
    <button 
        @click="toggle()"
        :disabled="loading"
        :class="{
            'btn-primary': !following && !loading,
            'btn-secondary': following && !loading,
            'opacity-50 cursor-not-allowed': loading
        }"
        class="{{ $currentSize }} font-medium rounded-lg transition-colors duration-200 focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
        
        <span x-show="!loading">
            <span x-show="!following">Follow</span>
            <span x-show="following">Following</span>
        </span>
        
        <span x-show="loading" class="flex items-center">
            <svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span x-show="!following">Following...</span>
            <span x-show="following">Unfollowing...</span>
        </span>
    </button>
</div>

<script>
function followButton(userId, initialFollowing = false) {
    return {
        following: initialFollowing,
        loading: false,
        
        async toggle() {
            if (this.loading) return;
            
            this.loading = true;
            
            try {
                const response = await fetch(`/api/users/${userId}/follow`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    this.following = data.following;
                } else {
                    console.error('Follow action failed:', data.message);
                }
            } catch (error) {
                console.error('Follow action error:', error);
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endauth