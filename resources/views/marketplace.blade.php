<x-landing-layout>
    <div class="bg-white py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center mb-16">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Marketplace</h2>
                <p class="mt-4 text-lg leading-8 text-gray-600">
                    Explore official NHL advertising slots available for investment. Login to purchase shares and track
                    real-time performance.
                </p>
            </div>

            @foreach($categories as $category)
                <div class="mb-24">
                    <div class="border-b border-gray-200 pb-5 mb-10 flex items-end justify-between">
                        <div>
                            <h3 class="text-2xl font-bold leading-6 text-gray-900">{{ $category->name }}</h3>
                            <p class="mt-2 max-w-4xl text-sm text-gray-500">{{ $category->tagline }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
                        @forelse($category->assets as $asset)
                            <div
                                class="group relative rounded-3xl bg-white border border-gray-200 shadow-sm hover:shadow-lg transition-shadow duration-300 p-6 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-4">
                                        <span
                                            class="inline-flex items-center rounded-md bg-primary/10 px-2 py-1 text-xs font-medium text-primary ring-1 ring-inset ring-primary/20">
                                            {{ $asset->season ?? '2024-2025' }}
                                        </span>
                                        <span class="text-xs text-gray-500 font-medium">Week 8</span>
                                    </div>

                                    <h3 class="text-xl font-bold text-gray-900 mb-6 group-hover:text-primary transition-colors">
                                        <a href="#">
                                            <span class="absolute inset-0"></span>
                                            {{ $asset->name }}
                                        </a>
                                    </h3>

                                    <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                                        <div>
                                            <p class="text-gray-500">Share Price</p>
                                            <p class="font-bold text-gray-900">${{ number_format($asset->initial_price, 2) }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-gray-500">Available</p>
                                            <p class="font-bold text-gray-900">{{ number_format($asset->shares_available) }}</p>
                                        </div>
                                        <div class="col-span-2 pt-4 border-t border-gray-100 flex justify-between items-center">
                                            <div>
                                                <p class="text-gray-500 text-xs uppercase tracking-wide">Demand</p>
                                                <p class="font-bold text-red-600">High</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-gray-500 text-xs uppercase tracking-wide">Resale Pot.</p>
                                                <p class="font-bold text-green-600">3-5x</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <a href="{{ route('login') }}"
                                        class="relative flex items-center justify-center rounded-full bg-primary px-8 py-3 text-sm font-semibold text-gray-900 shadow-sm hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary w-full transition-colors z-10">
                                        Login to Buy
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div
                                class="col-span-full text-center py-12 bg-gray-50 rounded-3xl border border-dashed border-gray-300">
                                <p class="text-gray-500">No active listings in this category.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-landing-layout>