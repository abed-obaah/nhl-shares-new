<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NHL IceShares')</title>
    <link rel="icon" href="{{ asset('NHLIceSharesIcon.png') }}" type="image/png">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#FCA311',
                        'primary-hover': '#e59400',
                        secondary: '#334155',
                        'bg-dark': '#f8fafc',
                        'bg-card': '#ffffff',
                        'text-main': '#111827',
                        'text-muted': '#4b5563',
                        gray: {
                            900: '#111827',
                            800: '#1f2937',
                            700: '#374151',
                            600: '#4b5563',
                            500: '#6b7280',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js CDN -->
    <script src="//unpkg.com/alpinejs" defer></script>
    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">

    <style>
        :root {
            /* NHL IceShares Palette */
            --color-bg-dark: #f8fafc;
            --color-bg-card: #ffffff;
            --color-primary: #FCA311;
            /* Golden Yellow */
            --color-primary-hover: #e59400;
            --color-secondary: #334155;
            --color-accent: #ff4081;
            /* Metric spikes / alerts */

            --color-text-main: #111827;
            --color-text-muted: #4b5563;

            --font-main: 'Inter', sans-serif;

            --radius-sm: 4px;
            --radius-md: 8px;
            --radius-lg: 16px;

            --shadow-card: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-glow: 0 0 15px rgba(252, 163, 17, 0.2);
        }

        body {
            background-color: #f9fafb;
            color: var(--color-text-main);
            font-family: var(--font-main);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* Utilities */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius-md);
            font-weight: 600;
            transition: all 0.2s ease;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }

        .btn-primary {
            background: var(--color-primary);
            color: #111827;
            box-shadow: var(--shadow-glow);
        }

        .btn-primary:hover {
            background: var(--color-primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(252, 163, 17, 0.3);
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="h-full font-sans antialiased text-gray-900 bg-gray-50">
    <x-loader />
    <script>
        document.addEventListener('submit', function (e) {
            if (!e.defaultPrevented) {
                window.dispatchEvent(new CustomEvent('page-loading'));
            }
        });
    </script>
    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm text-center mb-10">
            <a href="/">
                <img class="mx-auto h-16 w-auto" src="{{ asset('NHLIceSharesLogo.png') }}" alt="NHL IceShares">
            </a>
        </div>

        @yield('content')
    </div>
</body>

</html>