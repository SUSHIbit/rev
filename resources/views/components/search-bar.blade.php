<div class="relative w-full" x-data="searchBar()" @click.away="showResults = false">
    <div class="relative">
        <input 
            type="text" 
            x-model="query"
            @input="search()"
            @focus="showResults = true"
            placeholder="Search for cafes..."
            class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:ring-slate-500 focus:border-slate-500 text-sm"
        >
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
        
        <!-- Loading Spinner -->
        <div x-show="loading" class="absolute inset-y-0 right-0 pr-3 flex items-center">
            <svg class="animate-spin h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>
    </div>

    <!-- Search Results Dropdown -->
    <div x-show="showResults && (results.length > 0 || query.length > 0)" 
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-1 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-1 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="absolute z-50 mt-1 w-full bg-white rounded-lg shadow-lg border border-slate-200 max-h-96 overflow-y-auto">
        
        <!-- Search Results -->
        <template x-if="results.length > 0">
            <div class="py-2">
                <template x-for="cafe in results" :key="cafe.id">
                    <a :href="`/cafes/${cafe.slug}`" 
                       class="flex items-center px-4 py-3 hover:bg-slate-50 transition-colors">
                        <div class="flex-1">
                            <div class="font-medium text-slate-900" x-text="cafe.name"></div>
                            <div class="text-sm text-slate-600" x-text="cafe.full_address"></div>
                            <div class="flex items-center mt-1">
                                <x-star-rating :rating="0" size="sm" readonly class="mr-2" />
                                <span class="text-xs text-slate-500" x-text="`${cafe.total_reviews} reviews`"></span>
                            </div>
                        </div>
                    </a>
                </template>
            </div>
        </template>

        <!-- No Results -->
        <template x-if="query.length > 0 && results.length === 0 && !loading">
            <div class="py-4 px-4 text-center">
                <div class="text-slate-500 text-sm mb-2">No cafes found for "<span x-text="query"></span>"</div>
                <button class="btn-primary btn-sm" @click="createNewCafe()">
                    Add New Cafe
                </button>
            </div>
        </template>

        <!-- Popular Searches (when no query) -->
        <template x-if="query.length === 0">
            <div class="py-2">
                <div class="px-4 py-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    Popular Searches
                </div>
                <a href="#" class="flex items-center px-4 py-2 hover:bg-slate-50 text-sm text-slate-700">
                    <svg class="w-4 h-4 mr-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Coffee shops near me
                </a>
                <a href="#" class="flex items-center px-4 py-2 hover:bg-slate-50 text-sm text-slate-700">
                    <svg class="w-4 h-4 mr-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                    </svg>
                    Highest rated cafes
                </a>
            </div>
        </template>
    </div>
</div>

<script>
function searchBar() {
    return {
        query: '',
        results: [],
        loading: false,
        showResults: false,
        
        search() {
            if (this.query.length < 2) {
                this.results = [];
                return;
            }
            
            this.loading = true;
            
            // Debounce search requests
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                fetch(`/api/cafes/search?q=${encodeURIComponent(this.query)}`)
                    .then(response => response.json())
                    .then(data => {
                        this.results = data.cafes || [];
                        this.loading = false;
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                        this.results = [];
                        this.loading = false;
                    });
            }, 300);
        },
        
        createNewCafe() {
            // Redirect to cafe creation page with query pre-filled
            window.location.href = `/cafes/create?name=${encodeURIComponent(this.query)}`;
        }
    }
}
</script>