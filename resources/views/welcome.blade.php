@extends('layouts.main', ['entries' => ['resources/css/app.css']])

@section('description', 'Calculate the precise time between any two dates with beautiful visualizations.')

@section('nav')
    <a href="{{ route('calculator') }}"
        class="text-sm font-mono tracking-wider text-slate-400 animate-glitch transition-all">INITIALIZE_APP</a>
@endsection

@section('main-class', 'min-h-screen flex flex-col justify-center items-center relative z-10 px-4 pt-20')

@section('content')
        <div class="text-center max-w-4xl mx-auto flex flex-col items-center">
            <!-- Tech Badge -->
            <div
                class="inline-flex items-center gap-2 py-1.5 px-4 rounded-full border border-sky-500/30 bg-sky-500/10 text-sky-400 text-xs font-mono tracking-widest uppercase mb-8 shadow-[0_0_15px_rgba(56,189,248,0.15)] animate-float-fast">
                <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                Age Calculator v2.0
            </div>

            <h1
                class="text-4xl min-[360px]:text-5xl md:text-7xl font-extrabold tracking-tight text-white mb-6 leading-tight md:leading-none uppercase relative animate-flicker">
                Age <br class="hidden md:block" />
                <span
                    class="text-transparent bg-clip-text bg-linear-to-r from-sky-400 via-indigo-400 to-sky-400 animate-glitch cursor-crosshair">Calculator</span>

                <!-- Corner brackets decoration -->
                <span class="absolute -top-4 -left-4 w-8 h-8 border-t-2 border-l-2 border-sky-500/30"></span>
                <span class="absolute -bottom-4 -right-4 w-8 h-8 border-b-2 border-r-2 border-sky-500/30"></span>
            </h1>

            <p class="text-lg md:text-xl text-slate-400 mb-12 max-w-2xl leading-relaxed md:leading-7">
                A high-precision temporal calculator engineered to compute the exact span between dates.
            </p>

            <div class="flex flex-col sm:flex-row gap-6 w-full sm:w-auto">
                <a href="{{ route('calculator') }}"
                    class="cyber-button-primary w-full sm:w-auto px-10 py-4 rounded-xs font-mono tracking-wider uppercase flex items-center justify-center gap-3 group">
                    LAUNCH_SYSTEM
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </a>
            </div>

        </div>
@endsection

@section('footer')
    <footer
        class="border-t border-white/5 bg-slate-950/80 backdrop-blur-xs py-10 text-center z-20 relative mt-16 group">
        <div
            class="flex items-center justify-center gap-4 opacity-80 hover:opacity-100 transition-opacity duration-700">
            <div class="h-[1px] w-12 bg-linear-to-r from-transparent to-sky-500/20"></div>

            <p class="text-slate-400 text-[10px] font-mono uppercase tracking-[0.3em]">
                Developed_by // <span class="text-sky-400 group-hover:text-sky-300 transition-colors">Abdur Rahman Emon</span>
            </p>
            <div class="h-[1px] w-12 bg-linear-to-l from-transparent to-sky-500/20"></div>
        </div>
    </footer>
@endsection
