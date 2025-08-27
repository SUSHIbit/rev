import './bootstrap';
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';

// Register Alpine plugins
Alpine.plugin(focus);

// Start Alpine
window.Alpine = Alpine;
Alpine.start();

// Global helper functions for our app
window.formatRating = function(rating) {
    return parseFloat(rating).toFixed(1);
};

window.getRatingStars = function(rating) {
    const fullStars = Math.floor(rating);
    const hasHalfStar = rating % 1 >= 0.5;
    const emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);
    
    return {
        full: fullStars,
        half: hasHalfStar,
        empty: emptyStars
    };
};