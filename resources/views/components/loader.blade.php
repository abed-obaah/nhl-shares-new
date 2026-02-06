<div x-data="{ loading: false }" x-show="loading" @submit.window="if (!$event.detail?.skipLoader) loading = true"
    @page-loading.window="loading = true" x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-[9999] flex items-center justify-center bg-white/80 backdrop-blur-sm" style="display: none;">

    <div class="flex flex-col items-center">
        <!-- Logo with subtle pulse -->
        <div class="relative mb-8">
            <div class="absolute inset-0 animate-ping rounded-full bg-primary/20 duration-[2000ms]"></div>
            <img class="relative h-20 w-auto animate-pulse" src="{{ asset('NHLIceSharesLogo.png') }}"
                alt="NHL IceShares">
        </div>

        <!-- Modern Loading Bar Container -->
        <div class="w-48 h-1 background-gray-100 rounded-full overflow-hidden relative">
            <div class="absolute inset-0 bg-primary/20"></div>
            <!-- Indeterminate Progress Animation -->
            <div
                class="absolute inset-y-0 left-0 bg-primary rounded-full animate-loader-progress shadow-[0_0_10px_rgba(252,163,17,0.5)]">
            </div>
        </div>

        <p class="mt-4 text-xs font-bold text-gray-400 uppercase tracking-[0.2em] animate-pulse">
            Processing Action
        </p>
    </div>

    <style>
        @keyframes loader-progress {
            0% {
                left: -40%;
                width: 40%;
            }

            50% {
                left: 40%;
                width: 60%;
            }

            100% {
                left: 100%;
                width: 20%;
            }
        }

        .animate-loader-progress {
            animation: loader-progress 1.5s infinite ease-in-out;
        }
    </style>
</div>