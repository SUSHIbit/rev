@props([
    'rating' => 0,
    'maxStars' => 5,
    'size' => 'md',
    'interactive' => false,
    'readonly' => false,
    'showValue' => false,
    'name' => null,
    'required' => false
])

@php
    $sizeClasses = [
        'sm' => 'w-4 h-4',
        'md' => 'w-5 h-5',
        'lg' => 'w-6 h-6',
        'xl' => 'w-8 h-8'
    ];
    
    $starSize = $sizeClasses[$size] ?? $sizeClasses['md'];
    $rating = floatval($rating);
    $fullStars = floor($rating);
    $hasHalfStar = ($rating - $fullStars) >= 0.5;
    $emptyStars = $maxStars - $fullStars - ($hasHalfStar ? 1 : 0);
@endphp

<div class="flex items-center gap-1" 
     @if($interactive && !$readonly)
         x-data="starRating({{ $rating }}, '{{ $name }}')"
     @endif>
    
    @if($interactive && !$readonly)
        <!-- Interactive Rating -->
        @for($i = 1; $i <= $maxStars; $i++)
            <button type="button" 
                    @click="setRating({{ $i }})"
                    @mouseenter="hoverRating = {{ $i }}"
                    @mouseleave="hoverRating = 0"
                    class="star {{ $starSize }} transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-slate-400 rounded"
                    :class="{
                        'text-yellow-400': (hoverRating >= {{ $i }}) || (hoverRating === 0 && rating >= {{ $i }}),
                        'text-slate-300': (hoverRating < {{ $i }} && hoverRating > 0) || (hoverRating === 0 && rating < {{ $i }})
                    }">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
            </button>
        @endfor
        
        <!-- Hidden Input for Form Submission -->
        @if($name)
            <input type="hidden" :name="'{{ $name }}'" :value="rating" @if($required) required @endif>
        @endif
    @else
        <!-- Static/Readonly Rating -->
        @for($i = 0; $i < $fullStars; $i++)
            <svg class="star {{ $starSize }} text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
            </svg>
        @endfor
        
        @if($hasHalfStar)
            <div class="relative {{ $starSize }}">
                <svg class="star absolute inset-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                <div class="overflow-hidden w-1/2">
                    <svg class="star text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </div>
            </div>
        @endif
        
        @for($i = 0; $i < $emptyStars; $i++)
            <svg class="star {{ $starSize }} text-slate-300" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
            </svg>
        @endfor
    @endif
    
    @if($showValue)
        <span class="ml-1 text-sm text-slate-600 font-medium">
            {{ number_format($rating, 1) }}
        </span>
    @endif
</div>

@if($interactive && !$readonly)
<script>
function starRating(initialRating = 0, inputName = null) {
    return {
        rating: initialRating,
        hoverRating: 0,
        
        setRating(value) {
            this.rating = value;
            if (inputName) {
                // Trigger change event for form validation
                this.$el.querySelector(`input[name="${inputName}"]`)?.dispatchEvent(new Event('change'));
            }
        }
    }
}
</script>
@endif