<x-app-layout>
    <x-slot name="title">Add New Cafe</x-slot>
    
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-900 leading-tight">
            Add New Cafe
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm border border-slate-200">
                <form method="POST" action="{{ route('cafes.store') }}" class="p-8">
                    @csrf

                    <!-- Cafe Name -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-slate-700 mb-2">
                            Cafe Name *
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name"
                               value="{{ old('name', $prefillName) }}"
                               required
                               class="w-full border-slate-300 rounded-md shadow-sm focus:border-slate-500 focus:ring-slate-500"
                               placeholder="Enter the cafe name">
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <label for="description" class="block text-sm font-medium text-slate-700 mb-2">
                            Description
                        </label>
                        <textarea name="description" 
                                  id="description"
                                  rows="3"
                                  class="w-full border-slate-300 rounded-md shadow-sm focus:border-slate-500 focus:ring-slate-500"
                                  placeholder="Brief description of the cafe (optional)">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <!-- Address -->
                    <div class="mb-6">
                        <label for="address" class="block text-sm font-medium text-slate-700 mb-2">
                            Street Address *
                        </label>
                        <input type="text" 
                               name="address" 
                               id="address"
                               value="{{ old('address') }}"
                               required
                               class="w-full border-slate-300 rounded-md shadow-sm focus:border-slate-500 focus:ring-slate-500"
                               placeholder="Enter the street address">
                        <x-input-error :messages="$errors->get('address')" class="mt-2" />
                    </div>

                    <!-- Location Fields -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="city" class="block text-sm font-medium text-slate-700 mb-2">
                                City *
                            </label>
                            <input type="text" 
                                   name="city" 
                                   id="city"
                                   value="{{ old('city') }}"
                                   required
                                   class="w-full border-slate-300 rounded-md shadow-sm focus:border-slate-500 focus:ring-slate-500"
                                   placeholder="City">
                            <x-input-error :messages="$errors->get('city')" class="mt-2" />
                        </div>

                        <div>
                            <label for="state" class="block text-sm font-medium text-slate-700 mb-2">
                                State/Province
                            </label>
                            <input type="text" 
                                   name="state" 
                                   id="state"
                                   value="{{ old('state') }}"
                                   class="w-full border-slate-300 rounded-md shadow-sm focus:border-slate-500 focus:ring-slate-500"
                                   placeholder="State or Province (optional)">
                            <x-input-error :messages="$errors->get('state')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="country" class="block text-sm font-medium text-slate-700 mb-2">
                            Country *
                        </label>
                        <input type="text" 
                               name="country" 
                               id="country"
                               value="{{ old('country') }}"
                               required
                               class="w-full border-slate-300 rounded-md shadow-sm focus:border-slate-500 focus:ring-slate-500"
                               placeholder="Country">
                        <x-input-error :messages="$errors->get('country')" class="mt-2" />
                    </div>

                    <!-- Optional Contact Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label for="phone" class="block text-sm font-medium text-slate-700 mb-2">
                                Phone Number
                            </label>
                            <input type="text" 
                                   name="phone" 
                                   id="phone"
                                   value="{{ old('phone') }}"
                                   class="w-full border-slate-300 rounded-md shadow-sm focus:border-slate-500 focus:ring-slate-500"
                                   placeholder="Phone number (optional)">
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>

                        <div>
                            <label for="website" class="block text-sm font-medium text-slate-700 mb-2">
                                Website
                            </label>
                            <input type="url" 
                                   name="website" 
                                   id="website"
                                   value="{{ old('website') }}"
                                   class="w-full border-slate-300 rounded-md shadow-sm focus:border-slate-500 focus:ring-slate-500"
                                   placeholder="https://example.com (optional)">
                            <x-input-error :messages="$errors->get('website')" class="mt-2" />
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('cafes.index') }}" class="btn-outline">
                            Cancel
                        </a>
                        <button type="submit" class="btn-primary">
                            Add Cafe
                        </button>
                    </div>
                </form>
            </div>

            <!-- Duplicate Detection Notice -->
            <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex">
                    <svg class="w-5 h-5 text-blue-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-blue-800 mb-1">Before adding a new cafe</h3>
                        <p class="text-sm text-blue-700">
                            Please search to make sure this cafe doesn't already exist on our platform. We'll automatically check for similar cafes when you submit this form.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>