<x-app-layout>
    <x-slot name="title">Discover Cafes</x-slot>
    
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                    Discover Cafes
                </h2>
                <p class="mt-1 text-sm text-slate-600">
                    {{ $cafes->total() }} cafes found
                </p>
            </div>
            <div class="mt-4 sm:mt-0">
                <a href="{{ route('cafes.create') }}" class="btn btn-primary btn-md">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add New Cafe
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Search and Filters -->
            <div class="mb-8 bg-white rounded-lg shadow-sm border border-slate-200 p-6">
                <form method="GET" action="{{ route('cafes.index') }}" class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <label for="search" class="block text-sm font-semibold text-slate-700 mb-2">Search Cafes</label>
                        <input type="text" 
                               name="search" 
                               id="search"
                               value="{{ request('search') }}"
                               placeholder="Search by name, city, or description..."
                               class="w-full border-slate-300 rounded-md shadow-sm focus:border-slate-500 focus:ring-slate-500 focus:ring-1">
                    </div>
                    <div class="md:w-48">
                        <label for="city" class="block text-sm font-semibold text-slate-700 mb-2">City</label>
                        <input type="text" 
                               name="city" 
                               id="city"
                               value="{{ request('city') }}"
                               placeholder="Filter by city..."
                               class="w-full border-slate-300 rounded-md shadow-sm focus:border-slate-500 focus:ring-slate-500 focus:ring-1">
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="btn btn-primary btn-md">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Search
                        </button>
                        @if(request()->hasAny(['search', 'city']))
                            <a href="{{ route('cafes.index') }}" class="btn btn-outline btn-md">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Clear
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Cafe Grid -->
            @if($cafes->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    @foreach($cafes as $cafe)
                        <x-cafe-card :cafe="$cafe" />
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="flex justify-center">
                    {{ $cafes->appends(request()->query())->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="max-w-md mx-auto">
                        <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-slate-900 mb-3">No cafes found</h3>
                        <p class="text-slate-600 mb-8">
                            @if(request()->hasAny(['search', 'city']))
                                No cafes match your search criteria. Try adjusting your filters or be the first to add this cafe!
                            @else
                                Be the first to add a cafe to our platform and help build the community!
                            @endif
                        </p>
                        <a href="{{ route('cafes.create') }}" class="btn btn-primary btn-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Add New Cafe
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>