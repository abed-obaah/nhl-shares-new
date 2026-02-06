<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'NHL IceShares' }}</title>
    <link rel="icon" href="{{ asset('NHLIceSharesIcon.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased">
    <nav>
        <div class="container nav-content">
            <a href="/" class="nav-logo">
                <img src="{{ asset('NHLIceSharesLogo.png') }}" alt="NHL IceShares" style="height: 2.5rem; width: auto;">
            </a>
            <div class="nav-links">
                <a href="/">Home</a>
                <a href="/learn">Learn</a>
                <a href="/marketplace">Marketplace</a>
                @auth
                    <a href="/dashboard">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-outline"
                            style="padding: 0.25rem 0.75rem; font-size: 0.9rem;">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}" class="btn-primary" style="padding: 0.5rem 1rem;">Sign Up</a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>

    <footer style="margin-top: 4rem; padding: 2rem 0; border-top: 1px solid rgba(255,255,255,0.05);">
        <div class="container">
            <p class="text-muted" style="text-align: center;">&copy; {{ date('Y') }} NHL IceShares using Ripple
                Blockchain. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>