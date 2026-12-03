<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="@yield('description', 'Age Calculator. Calculate the precise time between any two dates with beautiful visualizations.')">

    <title>@yield('title', 'Age Calculator — Calculate the time between any two dates')</title>

    <!-- Fonts (self-hosted at build time, see vite.config.js) -->
    @fonts

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Vite Assets (pages without the calculator pass ['entries' => [...]] to skip app.ts) -->
    @vite($entries ?? ['resources/css/app.css', 'resources/js/app.ts'])

    <!-- Without JavaScript the origin toggle can't work, so always show the origin date field. -->
    <noscript>
        <style>
            #from-date-container { display: block !important; }
            #from-date-toggle { display: none !important; }
        </style>
    </noscript>
</head>

<body
    class="antialiased bg-slate-950 text-slate-300 font-sans selection:bg-sky-500/30 selection:text-sky-200 overflow-x-hidden">

    <!-- Dynamic Cyber Background -->
    <div class="fixed inset-0 z-0 bg-slate-950 pointer-events-none">
        <!-- Animated Grid -->
        <div
            class="absolute inset-0 bg-grid-white/[0.02] bg-[size:50px_50px] [mask-image:linear-gradient(to_bottom,transparent,black,transparent)] animate-scan">
        </div>

        <!-- Glowing Orbs -->
        <div
            class="absolute top-1/4 left-1/4 w-96 h-96 bg-sky-600/20 rounded-full blur-[120px] mix-blend-screen animate-pulse-glow">
        </div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-indigo-600/20 rounded-full blur-[120px] mix-blend-screen animate-pulse-glow"
            style="animation-delay: 1.5s;"></div>
    </div>

    <!-- Navigation Area -->
    <nav
        class="absolute top-0 w-full px-6 py-4 flex justify-between items-center gap-1.5 z-20 border-b border-white/5 bg-slate-950/50 backdrop-blur-md">
        <a href="/" class="flex items-center gap-3 sm:gap-5 group">
            <div
                class="relative w-7 h-7 sm:w-8 sm:h-8 shrink-0 overflow-hidden rounded-sm border border-white/10 bg-white/5 backdrop-blur-xs group-hover:border-sky-500/50 transition-all duration-500">
                <img src="{{ asset('images/logo.png') }}" alt=""
                    class="w-full h-full object-contain p-1">
            </div>
            <!-- Below 360px wide only the logo icon shows (the name stays for screen readers). -->
            <div
                class="max-[359px]:sr-only text-sm sm:text-base md:text-lg font-black text-white tracking-wider sm:tracking-widest uppercase leading-tight sm:leading-6 md:leading-7">
                Age Calculator
            </div>
        </a>

        @yield('nav')
    </nav>

    <main class="@yield('main-class', 'relative z-10 pt-20 pb-10')">
        @yield('content')
    </main>

    @yield('footer')
</body>

</html>
