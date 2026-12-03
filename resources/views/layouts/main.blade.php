<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-pt-20">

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

    <!-- Vite Assets (pages without the calculator pass ['entries' => [...]] to skip app.ts;
         nav.ts (the mobile menu) and footer.ts (the footer's local "Today" dates) load on every page) -->
    @vite([...($entries ?? ['resources/css/app.css', 'resources/js/app.ts']), 'resources/js/nav.ts', 'resources/js/footer.ts'])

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

    <x-site-header />

    <main class="@yield('main-class', 'relative z-10 pt-20 pb-10')">
        @yield('content')
    </main>

    <x-site-footer />
</body>

</html>
