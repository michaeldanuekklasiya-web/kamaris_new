<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Real Massage Bali - Home Service')</title>
    <meta name="description" content="Real Massage Bali - 24 Hour Home Service Massage in Bali">
    <link rel="icon" href="{{ asset('img/icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">
    <header class="site-header">
        <div class="container flex-between">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('img/logo.png') }}" alt="Real Massage Bali"/>
            </a>
            <button class="nav-toggle" aria-label="Toggle navigation" data-nav-toggle>
                <span></span><span></span><span></span>
            </button>
            <nav class="site-nav" data-nav>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About Us</a>
                <a href="{{ route('services') }}">Services</a>
                <a href="{{ route('blog') }}">Blog</a>
                <a href="{{ route('contact') }}">Contact</a>
                <a class="btn-primary" href="{{ route('booking') }}">Book Now</a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @if (session('status'))
            <div class="flash success">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container grid-3">
            <div>
                <h4>Real Massage Bali</h4>
                <p>24 Hour Home Service • Bali</p>
                <p>Email: realmassagebali@gmail.com</p>
                <p>Phone: +62 812-2025-9505</p>
            </div>
            <div>
                <h4>Services</h4>
                <ul>
                    <li>Balinese Massage</li>
                    <li>Thai Massage</li>
                    <li>Foot Reflexology</li>
                </ul>
            </div>
            <div>
                <h4>Follow Us</h4>
                <div class="socials">
                    <a href="#" aria-label="WhatsApp">WA</a>
                    <a href="#" aria-label="Instagram">IG</a>
                </div>
            </div>
        </div>
        <div class="container footnote">
            <p>© {{ date('Y') }} Real Massage Bali. All rights reserved.</p>
        </div>
    </footer>
    <div class="fab">
        <a href="https://wa.me/6281220259505" target="_blank" rel="noopener">WhatsApp Now</a>
    </div>
</body>
</html>


