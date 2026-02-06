<x-landing-layout>
    <style>
        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .animate-float-slow {
            animation: float 8s ease-in-out infinite;
        }

        .animate-float-delayed {
            animation: float 7s ease-in-out 2s infinite;
        }
    </style>

    <!-- Hero Section -->
    <div class="relative pt-20 pb-16 sm:pt-32 sm:pb-24 overflow-hidden">
        <div class="mx-auto max-w-7xl px-6 lg:px-8 text-center">

            <h1 class="scroll-trigger mx-auto max-w-4xl text-5xl font-bold tracking-tight text-gray-900 sm:text-7xl">
                Own the Hype.<br>
                <span class="text-primary">Profit from the Action.</span>
            </h1>

            <p class="scroll-trigger delay-200 mx-auto mt-6 max-w-2xl text-lg leading-8 text-gray-600">
                NHL IceShares gives fans the rare opportunity to invest into the same advertising space that powers the
                National Hockey League revenue engine — powered securely by Ripple (XRP) blockchain.
            </p>

            <div class="scroll-trigger delay-300 mt-10 flex items-center justify-center gap-x-6">
                <a href="/register"
                    class="rounded-full bg-primary px-6 py-3 text-sm font-semibold text-gray-900 shadow-sm hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary flex items-center gap-2">
                    Create Account <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                    </svg>
                </a>
                <a href="/marketplace"
                    class="rounded-full bg-white px-6 py-3 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 flex items-center gap-2">
                    Explore Marketplace <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                    </svg>
                </a>
            </div>

            <!-- Hero Image Carousel (Rounded) -->
            <div class="scroll-trigger delay-500 mt-16 flow-root sm:mt-24" x-data="{ 
                activeSlide: 0,
                slides: [
                    { id: 0, src: '{{ asset('images/hockey_action.png') }}', alt: 'Dynamic Hockey Action' },
                    { id: 1, src: '{{ asset('images/hockey_fans.png') }}', alt: 'Excited Hockey Fans' },
                    { id: 2, src: '{{ asset('images/hockey_goalie.png') }}', alt: 'Goalie Save' }
                ],
                next() { this.activeSlide = (this.activeSlide + 1) % this.slides.length },
                prev() { this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length },
                init() {
                    setInterval(() => this.next(), 6000);
                }
            }">
                <div
                    class="relative rounded-[2.5rem] bg-gray-100 p-2 lg:-m-4 lg:rounded-[3.5rem] lg:p-4 overflow-hidden group">
                    <!-- Carousel Slides -->
                    <div class="relative h-[600px] w-full overflow-hidden rounded-[2rem] lg:rounded-[3rem]">
                        <template x-for="(slide, index) in slides" :key="slide.id">
                            <div x-show="activeSlide === index" x-transition:enter="transition ease-out duration-1000"
                                x-transition:enter-start="opacity-0 scale-105"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-1000"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95" class="absolute inset-0">
                                <img :src="slide.src" :alt="slide.alt"
                                    class="h-full w-full object-cover object-center shadow-2xl ring-1 ring-gray-900/10">
                            </div>
                        </template>

                        <!-- Gradient Overlay -->
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent pointer-events-none">
                        </div>
                    </div>

                    <!-- Navigation Dots -->
                    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex space-x-2 z-20">
                        <template x-for="(slide, index) in slides" :key="slide.id">
                            <button @click="activeSlide = index" class="h-2 rounded-full transition-all duration-300"
                                :class="activeSlide === index ? 'w-8 bg-primary' : 'w-2 bg-white/50 hover:bg-white'"></button>
                        </template>
                    </div>

                    <!-- Floating Badge 1 (Top Right) -->
                    <div
                        class="hidden lg:flex absolute top-12 right-12 animate-float bg-white/90 backdrop-blur-md p-2 pl-3 pr-4 rounded-full shadow-lg items-center gap-3 border border-white/50 z-20">
                        <div
                            class="h-10 w-10 rounded-full bg-primary/20 flex items-center justify-center text-primary font-bold text-xs ring-2 ring-white">
                            NYR
                        </div>
                        <div class="text-left">
                            <p class="text-xs font-semibold text-gray-900">New York Rangers</p>
                            <p class="text-xs text-gray-500">Dasherboard Asset</p>
                        </div>
                        <span class="text-green-600 text-xs font-bold bg-green-50 px-2 py-0.5 rounded-full">+12%</span>
                    </div>

                    <!-- Floating Badge 2 (Bottom Left) -->
                    <div
                        class="hidden lg:flex absolute bottom-24 left-12 animate-float-delayed bg-white/90 backdrop-blur-md p-2 pl-3 pr-4 rounded-full shadow-lg items-center gap-3 border border-white/50 z-20">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                            class="h-10 w-10 rounded-full ring-2 ring-white object-cover">
                        <div class="text-left">
                            <p class="text-xs font-semibold text-gray-900">Brooklyn Simmons</p>
                            <p class="text-xs text-gray-500">Just bought 5 Shares</p>
                        </div>
                    </div>

                    <!-- Floating Badge 3 (Bottom Right) -->
                    <div
                        class="hidden lg:flex absolute bottom-12 right-32 animate-float-slow bg-white/90 backdrop-blur-md p-2 pl-3 pr-4 rounded-full shadow-lg items-center gap-3 border border-white/50 z-20">
                        <div
                            class="h-10 w-10 rounded-full bg-gray-900 flex items-center justify-center text-white p-2 ring-2 ring-white">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                        <div class="text-left">
                            <p class="text-xs font-semibold text-gray-900">Portfolio Value</p>
                            <p class="text-xs text-gray-500">Up 24.5% YTD</p>
                        </div>
                    </div>

                    <!-- Inline Overlay Pills (Mobile/Desktop) -->
                    <div
                        class="absolute left-6 top-6 rounded-full bg-black/10 backdrop-blur px-3 py-1 text-xs font-bold text-gray-900 ring-1 ring-inset ring-black/20 uppercase tracking-wide z-20">
                        Live Market
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="bg-white py-24 sm:py-32" id="how-it-works">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center mb-16">
                <h2 class="scroll-trigger text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">What Is NHL
                    IceShares?</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-24 items-start">
                <!-- Section 1 -->
                <div class="scroll-trigger delay-100 text-left">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Built for Fans. Backed by Real NHL Inventory.</h3>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        Some of the NHL’s most valuable digital real estate is now accessible in share form — including
                        Virtual On-Ice Logos, Dasherboards, Goal Flash overlays, Social Media Highlight Sponsorships,
                        and NHL App Banner placements.
                    </p>
                </div>

                <!-- Section 2 -->
                <div class="scroll-trigger delay-200 text-left">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">The Blockchain Behind It</h3>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        Ripple’s blockchain powers live pricing, high-speed settlement, and tamper-proof ownership
                        registration. It ensures that every share you buy is authentically yours and instantly tradable.
                    </p>
                </div>
            </div>

            <div class="mx-auto max-w-2xl text-center mb-16">
                <h2 class="scroll-trigger text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">How It Works</h2>
            </div>

            <dl class="grid max-w-xl grid-cols-1 gap-x-8 gap-y-16 lg:max-w-none lg:grid-cols-5">
                <!-- Step 1 -->
                <div class="scroll-trigger delay-100 flex flex-col items-center text-center">
                    <dt class="flex flex-col items-center gap-y-4 text-base font-semibold leading-7 text-gray-900">
                        <div
                            class="h-12 w-12 rounded-full bg-primary flex items-center justify-center text-gray-900 shadow-lg font-bold text-lg">
                            1
                        </div>
                        Buy Shares
                    </dt>
                    <dd class="mt-2 flex flex-auto flex-col text-base leading-7 text-gray-600">
                        <p class="flex-auto">Fans buy shares at early-season pricing.</p>
                    </dd>
                </div>

                <!-- Step 2 -->
                <div class="scroll-trigger delay-200 flex flex-col items-center text-center">
                    <dt class="flex flex-col items-center gap-y-4 text-base font-semibold leading-7 text-gray-900">
                        <div
                            class="h-12 w-12 rounded-full bg-primary flex items-center justify-center text-gray-900 shadow-lg font-bold text-lg">
                            2
                        </div>
                        Demand Rises
                    </dt>
                    <dd class="mt-2 flex flex-auto flex-col text-base leading-7 text-gray-600">
                        <p class="flex-auto">Demand from brands increases as the season heats up.</p>
                    </dd>
                </div>

                <!-- Step 3 -->
                <div class="scroll-trigger delay-300 flex flex-col items-center text-center">
                    <dt class="flex flex-col items-center gap-y-4 text-base font-semibold leading-7 text-gray-900">
                        <div
                            class="h-12 w-12 rounded-full bg-primary flex items-center justify-center text-gray-900 shadow-lg font-bold text-lg">
                            3
                        </div>
                        Value Up
                    </dt>
                    <dd class="mt-2 flex flex-auto flex-col text-base leading-7 text-gray-600">
                        <p class="flex-auto">Share value rises.</p>
                    </dd>
                </div>

                <!-- Step 4 -->
                <div class="scroll-trigger delay-400 flex flex-col items-center text-center">
                    <dt class="flex flex-col items-center gap-y-4 text-base font-semibold leading-7 text-gray-900">
                        <div
                            class="h-12 w-12 rounded-full bg-primary flex items-center justify-center text-gray-900 shadow-lg font-bold text-lg">
                            4
                        </div>
                        Resell
                    </dt>
                    <dd class="mt-2 flex flex-auto flex-col text-base leading-7 text-gray-600">
                        <p class="flex-auto">Users resell shares for profit.</p>
                    </dd>
                </div>

                <!-- Step 5 -->
                <div class="scroll-trigger delay-500 flex flex-col items-center text-center">
                    <dt class="flex flex-col items-center gap-y-4 text-base font-semibold leading-7 text-gray-900">
                        <div
                            class="h-12 w-12 rounded-full bg-green-600 flex items-center justify-center text-white shadow-lg font-bold text-lg">
                            5
                        </div>
                        Profit
                    </dt>
                    <dd class="mt-2 flex flex-auto flex-col text-base leading-7 text-gray-600">
                        <p class="flex-auto">Fan keeps 80% profits. NHL receives 20%.</p>
                    </dd>
                </div>
            </dl>

            <div class="mt-16 text-center">
                <a href="/register"
                    class="scroll-trigger delay-500 rounded-full bg-primary px-8 py-4 text-sm font-semibold text-gray-900 shadow-sm hover:bg-primary-hover transition">
                    Get Started Now
                </a>
            </div>
        </div>
    </div>

    <!-- FAQ Section (Clean Light Mode) -->
    <div class="bg-gray-50 py-24 sm:py-32" id="faq" x-data="{ active: 2 }">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center mb-16">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl mb-4">Frequently Asked Questions
                </h2>
                <p class="mt-4 text-lg leading-8 text-gray-600">Common questions about investing with NHL IceShares.</p>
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
            </div>
        </div>
    </div>
</x-landing-layout>