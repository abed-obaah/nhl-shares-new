<x-landing-layout>
    <div class="bg-gray-50 py-24 sm:py-32" x-data="{ active: null }">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center mb-16">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl mb-4">Frequently Asked Questions
                </h2>
                <p class="mt-4 text-lg leading-8 text-gray-600">Everything you need to know about NHL IceShares.</p>
            </div>

            <div class="mx-auto max-w-3xl divide-y divide-gray-200">
                <!-- Question 1 -->
                <div class="py-6">
                    <button type="button" class="flex w-full items-start justify-between text-left focus:outline-none"
                        @click="active === 1 ? active = null : active = 1">
                        <span class="text-base font-semibold leading-7 transition-colors duration-200"
                            :class="active === 1 ? 'text-primary' : 'text-gray-900'">
                            Is IceShares betting?
                        </span>
                        <span class="ml-6 flex h-7 items-center">
                            <svg class="h-6 w-6 transform transition-transform duration-200 text-gray-400"
                                :class="active === 1 ? 'rotate-45' : 'rotate-0'" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                            </svg>
                        </span>
                    </button>
                    <div class="mt-2 pr-12 overflow-hidden transition-all duration-300 ease-in-out"
                        x-show="active === 1" x-collapse>
                        <p class="text-base leading-7 text-gray-600">
                            No. IceShares is an investment platform. You are purchasing fractional ownership of real
                            advertising assets, not betting on game outcomes. The value of your shares is derived from
                            market demand for that advertising space, not the score of a game.
                        </p>
                    </div>
                </div>

                <!-- Question 2 -->
                <div class="py-6">
                    <button type="button" class="flex w-full items-start justify-between text-left focus:outline-none"
                        @click="active === 2 ? active = null : active = 2">
                        <span class="text-base font-semibold leading-7 transition-colors duration-200"
                            :class="active === 2 ? 'text-primary' : 'text-gray-900'">
                            How do I earn?
                        </span>
                        <span class="ml-6 flex h-7 items-center">
                            <svg class="h-6 w-6 transform transition-transform duration-200 text-gray-400"
                                :class="active === 2 ? 'rotate-45' : 'rotate-0'" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                            </svg>
                        </span>
                    </button>
                    <div class="mt-2 pr-12 overflow-hidden transition-all duration-300 ease-in-out"
                        x-show="active === 2" x-collapse>
                        <p class="text-base leading-7 text-gray-600">
                            You earn simply by buying early when demand is lower, and selling later when demand from
                            brands (and other investors) is higher. As the season progresses and viewership data comes
                            in, the value of prime advertising spots increases. You capture the difference (minus a 20%
                            platform fee) when you resell.
                        </p>
                    </div>
                </div>

                <!-- Question 3 -->
                <div class="py-6">
                    <button type="button" class="flex w-full items-start justify-between text-left focus:outline-none"
                        @click="active === 3 ? active = null : active = 3">
                        <span class="text-base font-semibold leading-7 transition-colors duration-200"
                            :class="active === 3 ? 'text-primary' : 'text-gray-900'">
                            When can I sell?
                        </span>
                        <span class="ml-6 flex h-7 items-center">
                            <svg class="h-6 w-6 transform transition-transform duration-200 text-gray-400"
                                :class="active === 3 ? 'rotate-45' : 'rotate-0'" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                            </svg>
                        </span>
                    </button>
                    <div class="mt-2 pr-12 overflow-hidden transition-all duration-300 ease-in-out"
                        x-show="active === 3" x-collapse>
                        <p class="text-base leading-7 text-gray-600">
                            You can list your shares on the secondary marketplace at any time. Liquidity depends on
                            market demand, but typically you will find buyers quickly during the active season.
                        </p>
                    </div>
                </div>

                <!-- Question 4 -->
                <div class="py-6">
                    <button type="button" class="flex w-full items-start justify-between text-left focus:outline-none"
                        @click="active === 4 ? active = null : active = 4">
                        <span class="text-base font-semibold leading-7 transition-colors duration-200"
                            :class="active === 4 ? 'text-primary' : 'text-gray-900'">
                            Is my investment secure?
                        </span>
                        <span class="ml-6 flex h-7 items-center">
                            <svg class="h-6 w-6 transform transition-transform duration-200 text-gray-400"
                                :class="active === 4 ? 'rotate-45' : 'rotate-0'" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                            </svg>
                        </span>
                    </button>
                    <div class="mt-2 pr-12 overflow-hidden transition-all duration-300 ease-in-out"
                        x-show="active === 4" x-collapse>
                        <p class="text-base leading-7 text-gray-600">
                            Absolutely. We use bank-grade security and encryption to protect your data and assets. All
                            ownership is recorded transparently on the Ripple blockchain.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-landing-layout>