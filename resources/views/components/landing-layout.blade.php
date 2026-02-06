<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'NHL IceShares' }}</title>
    <link rel="icon" href="{{ asset('NHLIceSharesIcon.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Force light mode overrides for landing page */
        body {
            background-color: #ffffff !important;
            color: #111827 !important;
        }

        /* Scroll Animation Utilities */
        /* Default state: Visible (Fallback) */
        .scroll-trigger {
            opacity: 1;
            transform: translateY(0);
            transition: all 1s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Progressive Enhancement: Only hide if JS is loaded */
        .js-loaded .scroll-trigger {
            opacity: 0;
            transform: translateY(2rem);
        }

        /* When visible class is added by observer */
        .js-loaded .scroll-trigger.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .delay-100 {
            transition-delay: 100ms;
        }

        .delay-200 {
            transition-delay: 200ms;
        }

        .delay-300 {
            transition-delay: 300ms;
        }

        .delay-500 {
            transition-delay: 500ms;
        }

        /* Custom scrollbar to match clean aesthetic */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Progressive Enhancement: Enable animations
            document.body.classList.add('js-loaded');

            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target); // Only animate once
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.scroll-trigger').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
</head>

<body class="antialiased font-sans">
    <x-loader />
    <script>
        document.addEventListener('submit', function (e) {
            if (!e.defaultPrevented) {
                window.dispatchEvent(new CustomEvent('page-loading'));
            }
        });
    </script>

    <!-- Navbar -->
    <header class="absolute inset-x-0 top-0 z-50">
        <nav class="flex items-center justify-between p-6 lg:px-8" aria-label="Global">
            <div class="flex lg:flex-1">
                <a href="/" class="-m-1.5 p-1.5">
                    <span class="sr-only">NHL IceShares</span>
                    <img class="h-10 w-auto" src="{{ asset('NHLIceSharesLogo.png') }}" alt="NHL IceShares">
                </a>
            </div>
            <div class="flex lg:hidden">
                <button type="button"
                    class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-700">
                    <span class="sr-only">Open main menu</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>
            <div class="hidden lg:flex lg:gap-x-12">
                <a href="#marketplace"
                    class="text-sm font-semibold leading-6 text-gray-900 hover:text-gray-600 transition">Marketplace</a>
                <a href="#how-it-works"
                    class="text-sm font-semibold leading-6 text-gray-900 hover:text-gray-600 transition">How It
                    Works</a>
                <a href="#faq"
                    class="text-sm font-semibold leading-6 text-gray-900 hover:text-gray-600 transition">FAQ</a>
            </div>
            <div class="hidden lg:flex lg:flex-1 lg:justify-end gap-4">
                <a href="/login" class="text-sm font-semibold leading-6 text-gray-900 self-center">Log in</a>
                <a href="/register"
                    class="rounded-full bg-black px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-800 transition flex items-center gap-1">
                    Get Started <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </nav>
    </header>

    <main class="isolate">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white" aria-labelledby="footer-heading">
        <h2 id="footer-heading" class="sr-only">Footer</h2>
        <div class="mx-auto max-w-7xl px-6 pb-8 pt-16 sm:pt-24 lg:px-8 lg:pt-32">
            <div class="border-t border-gray-900/10 pt-8 md:flex md:items-center md:justify-between">
                <div class="flex space-x-6 md:order-2">
                    <!-- Socials placeholders -->
                </div>
                <p class="mt-8 text-xs leading-5 text-gray-500 md:order-1 md:mt-0">&copy; {{ date('Y') }} NHL IceShares.
                    All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>

</html>