@php
    $repo = 'https://github.com/abdur-emon/age-calculator';
    $onCalculator = request()->routeIs('calculator');
    // On the calculator the call to action jumps to its date field instead of reloading the page.
    $cta = $onCalculator ? '#target-date' : route('calculator');
    $links = [
        ['label' => 'Home', 'href' => route('home'), 'current' => request()->routeIs('home')],
        ['label' => 'Calculator', 'href' => route('calculator'), 'current' => $onCalculator],
        ['label' => 'How it works', 'href' => $repo.'#how-the-calculation-works', 'current' => false, 'external' => true],
        ['label' => 'Source code', 'href' => $repo, 'current' => false, 'external' => true],
    ];
    $chevron = 'M8 5l5 5-5 5';
    $external = 'M7 13l6-6M8 7h5v5';
@endphp

<header class="fixed inset-x-0 top-0 z-40 border-b border-white/10 bg-slate-950/75 backdrop-blur-md">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-3 px-4 sm:px-6">
        {{-- Brand --}}
        <a href="{{ route('home') }}" class="group flex min-w-0 items-center gap-3">
            <span aria-hidden="true"
                class="h-9 w-9 shrink-0 overflow-hidden rounded-lg bg-[#020c10] ring-1 ring-sky-400/30 shadow-[0_0_18px_rgba(56,189,248,0.25)] transition duration-300 group-hover:rotate-3 group-hover:scale-105 group-hover:ring-sky-300/60">
                <img src="{{ asset('images/logo.png') }}" alt="" class="h-full w-full scale-[1.4] object-cover">
            </span>
            <span class="min-w-0 truncate text-base font-bold tracking-tight text-white">Age <span class="text-sky-300">Calculator</span></span>
        </a>

        {{-- Main links (laptop and up; smaller screens use the menu button) --}}
        <nav aria-label="Main" class="hidden items-center gap-0.5 rounded-full border border-white/10 bg-white/[0.03] p-1 text-sm lg:flex">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}"
                    @if ($link['current']) aria-current="page" @endif
                    @if ($link['external'] ?? false) target="_blank" rel="noopener" @endif
                    @class([
                        'inline-flex items-center gap-1 whitespace-nowrap rounded-full px-3.5 py-1.5 font-medium transition-colors',
                        'bg-white text-slate-950' => $link['current'],
                        'text-slate-300 hover:bg-white/10 hover:text-white' => ! $link['current'],
                    ])>
                    {{ $link['label'] }}
                    @if ($link['external'] ?? false)
                        <svg class="h-3.5 w-3.5 text-slate-500" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $external }}" /></svg>
                        <span class="sr-only">(opens in a new tab)</span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Call to action + mobile menu button --}}
        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ $cta }}"
                class="hidden items-center gap-1.5 rounded-full bg-sky-400 px-4 py-2 text-sm font-semibold text-slate-950 shadow-[0_0_18px_rgba(56,189,248,0.3)] transition hover:bg-sky-300 hover:shadow-[0_0_24px_rgba(56,189,248,0.5)] sm:inline-flex">
                Calculate a date <span aria-hidden="true">→</span>
            </a>
            <button id="menu-toggle" type="button" aria-label="Open menu" aria-controls="mobile-menu" aria-expanded="false"
                class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/10 text-slate-300 transition-colors hover:bg-white/10 hover:text-white lg:hidden">
                <svg id="menu-icon-open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
                <svg id="menu-icon-close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu (toggled by resources/js/nav.ts) --}}
    <nav id="mobile-menu" aria-label="Main" class="hidden border-t border-white/10 bg-slate-950/95 px-4 pb-4 pt-2 lg:hidden">
        <ul class="flex flex-col gap-1 text-base">
            @foreach ($links as $link)
                <li>
                    <a href="{{ $link['href'] }}"
                        @if ($link['current']) aria-current="page" @endif
                        @if ($link['external'] ?? false) target="_blank" rel="noopener" @endif
                        @class([
                            'flex items-center justify-between rounded-xl px-3 py-2.5 font-medium transition-colors',
                            'bg-white text-slate-950' => $link['current'],
                            'text-slate-300 hover:bg-white/10 hover:text-white' => ! $link['current'],
                        ])>
                        <span>{{ $link['label'] }}@if ($link['external'] ?? false)<span class="sr-only"> (opens in a new tab)</span>@endif</span>
                        <svg class="h-4 w-4 text-slate-500" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ ($link['external'] ?? false) ? $external : $chevron }}" /></svg>
                    </a>
                </li>
            @endforeach
        </ul>
        <a href="{{ $cta }}"
            class="mt-3 flex items-center justify-center gap-1.5 rounded-xl bg-sky-400 px-4 py-3 text-sm font-semibold text-slate-950 transition-colors hover:bg-sky-300">
            Calculate a date <span aria-hidden="true">→</span>
        </a>
    </nav>
</header>
