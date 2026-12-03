@php
    $line = 'border-white/10';
    $navLink = 'inline-flex items-center gap-2 py-1 text-sm text-slate-400 transition-colors hover:text-white';
    $badge = 'tabular-nums whitespace-nowrap rounded-xs border border-sky-400/40 px-1.5 py-px font-mono text-[11px] text-sky-300';
    $arrowLink = 'mt-2 inline-flex items-center gap-1 py-1 text-sm font-medium text-sky-300 transition-colors hover:text-sky-200';
    $heading = 'font-mono text-[10px] uppercase tracking-widest text-slate-400';
    $tile = 'flex flex-col rounded-xs border border-white/10 bg-white/[0.03] px-3 py-2 transition-colors hover:border-sky-500/40 hover:bg-white/[0.06]';
    $repo = 'https://github.com/abdur-emon/age-calculator';
    $calc = fn (array $query) => route('calculator', $query);
@endphp

<footer class="relative z-20 mt-20 border-t border-white/10 bg-night text-slate-400">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        {{-- About + quick calculation --}}
        <div class="grid grid-cols-1 border-b {{ $line }} md:grid-cols-2">
            <div class="py-10 md:pr-10">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3 text-white">
                    <span class="inline-flex h-8 w-8 items-center justify-center overflow-hidden rounded-sm border border-white/10 bg-white/5" aria-hidden="true">
                        <img src="{{ asset('images/logo.png') }}" alt="" class="h-full w-full object-contain p-1">
                    </span>
                    <span class="text-base font-black uppercase tracking-widest">Age Calculator</span>
                </a>
                <p class="mt-4 max-w-md text-[15px] leading-relaxed text-slate-400">
                    The exact time between any two dates — in years, months and days, plus total days, weeks,
                    hours and seconds — calculated in your browser.
                </p>
                <p class="mt-7 {{ $heading }}">Ask AI about Age Calculator</p>
                <ul class="mt-3 flex flex-wrap gap-2">
                    @foreach ($askAi as $assistant => $url)
                        <li>
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 rounded-xs border border-white/10 bg-white/[0.02] px-3 py-2 text-[13px] font-medium text-slate-300 transition-colors hover:border-sky-500/40 hover:text-white">
                                <svg class="h-3.5 w-3.5 text-sky-300" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M10 1.5l1.9 5.1 5.1 1.9-5.1 1.9L10 15.5l-1.9-5.1L3 8.5l5.1-1.9L10 1.5zM15.5 13l.8 2.2 2.2.8-2.2.8-.8 2.2-.8-2.2-2.2-.8 2.2-.8.8-2.2z" />
                                </svg>
                                {{ $assistant }}<span class="sr-only">(opens in a new tab)</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="border-t {{ $line }} py-10 md:border-l md:border-t-0 md:pl-10">
                <h2 class="text-base font-bold text-white">Calculate any date</h2>
                <p class="mt-1 text-sm text-slate-400">Pick a day to see exactly how long ago — or how far away — it is.</p>
                <form action="{{ route('calculator') }}" method="get" class="mt-5 flex max-w-md gap-2">
                    <label for="footer-date" class="sr-only">Date</label>
                    <input id="footer-date" name="date" type="date" required
                        class="min-w-0 flex-1 rounded-xs border border-white/15 bg-white/[0.03] px-4 py-2.5 font-mono text-sm tabular-nums text-white [color-scheme:dark] transition-colors focus:border-sky-400 focus:outline-hidden">
                    <button type="submit"
                        class="cyber-button-primary shrink-0 rounded-xs px-5 py-2.5 font-mono text-sm uppercase tracking-widest">Calculate</button>
                </form>
                <p class="mt-7 flex items-center gap-2 {{ $heading }}">
                    <span class="h-1.5 w-1.5 rounded-full bg-sky-400 animate-pulse" aria-hidden="true"></span>Today
                </p>
                <div class="mt-3">
                    <ul class="grid grid-cols-2 gap-1.5">
                        @foreach ([
                            ['Date', 'date', 'today'],
                            ['Day of the year', 'dayOfYear', 'startOfYear'],
                            ['ISO week', 'week', 'weekStart'],
                            ['Quarter', 'quarter', 'quarterStart'],
                        ] as [$label, $fact, $date])
                            <li>
                                <a href="{{ $calc(['date' => $dates[$date]]) }}" data-fact-date="{{ $date }}" class="{{ $tile }}">
                                    <span class="text-xs text-slate-400">{{ $label }}</span>
                                    <span class="tabular-nums text-sm font-medium leading-snug text-white" data-fact="{{ $fact }}">{{ $facts[$fact] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        {{-- Link columns --}}
        <nav aria-label="Footer" class="grid grid-cols-2 border-b {{ $line }} md:grid-cols-4">
            <div class="py-8 md:px-6 md:pl-0">
                <h3 class="{{ $heading }}">Explore</h3>
                <ul class="mt-4">
                    <li><a href="{{ url('/') }}" class="{{ $navLink }}">Home</a></li>
                    <li><a href="{{ route('calculator') }}" class="{{ $navLink }}">Calculator <span class="{{ $badge }}">Live</span></a></li>
                    <li><a href="{{ $calc(['date' => '2000-02-29']) }}" class="{{ $navLink }}">Leap-day birthday <span class="{{ $badge }}">29 Feb</span></a></li>
                    <li>
                        <a href="{{ $repo }}" target="_blank" rel="noopener noreferrer" class="{{ $navLink }}">Source code <span class="{{ $badge }}">Open</span><span class="sr-only">(opens in a new tab)</span></a>
                    </li>
                </ul>
            </div>
            <div class="py-8 md:px-6 md:border-l md:border-white/10">
                <h3 class="{{ $heading }}">Count down</h3>
                <ul class="mt-4">
                    <li><a href="{{ $calc(['date' => $dates['newYear']]) }}" data-fact-date="newYear" class="{{ $navLink }}">New Year <span class="{{ $badge }}" data-fact="newYear">{{ $facts['newYear'] }}</span></a></li>
                    <li><a href="{{ $calc(['date' => $dates['nextLeap']]) }}" data-fact-date="nextLeap" class="{{ $navLink }}">Next leap day <span class="{{ $badge }}" data-fact="nextLeap">{{ $facts['nextLeap'] }}</span></a></li>
                    <li><a href="{{ $calc(['date' => $dates['nextDecade']]) }}" data-fact-date="nextDecade" class="{{ $navLink }}">Next decade <span class="{{ $badge }}" data-fact="nextDecade">{{ $facts['nextDecade'] }}</span></a></li>
                </ul>
                <a href="{{ route('calculator') }}" class="{{ $arrowLink }}">Pick any date <span aria-hidden="true">→</span></a>
            </div>
            <div class="py-8 md:px-6 md:border-l md:border-white/10">
                <h3 class="{{ $heading }}">Look back</h3>
                <ul class="mt-4">
                    <li><a href="{{ $calc(['date' => '1969-07-20']) }}" class="{{ $navLink }}">Moon landing</a></li>
                    <li><a href="{{ $calc(['date' => '1989-11-09']) }}" class="{{ $navLink }}">Fall of the Berlin Wall</a></li>
                    <li><a href="{{ $calc(['date' => '1991-08-06']) }}" class="{{ $navLink }}">The web goes public</a></li>
                    <li><a href="{{ $calc(['date' => '2000-01-01']) }}" class="{{ $navLink }}">The year 2000</a></li>
                </ul>
                <a href="{{ $calc(['date' => '1969-07-20', 'from' => '2000-01-01']) }}" class="{{ $arrowLink }}">Compare two dates <span aria-hidden="true">→</span></a>
            </div>
            <div class="py-8 md:border-l md:border-white/10 md:pl-6">
                <h3 class="{{ $heading }}">Count from a decade</h3>
                <ul class="mt-4 grid grid-cols-4 gap-1.5 max-[359px]:grid-cols-3">
                    @foreach (range(1950, 2020, 10) as $decade)
                        <li>
                            <a href="{{ $calc(['date' => $decade.'-01-01']) }}" title="Since 1 January {{ $decade }}" aria-label="Since 1 January {{ $decade }}"
                                class="flex h-9 items-center justify-center rounded-xs border border-white/10 bg-white/[0.02] font-mono text-xs text-slate-300 transition-colors hover:border-sky-300/60 hover:bg-sky-500/10 hover:text-white">'{{ substr($decade, 2) }}s</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </nav>

        {{-- Stats + highlights --}}
        <div class="grid grid-cols-1 border-b {{ $line }} md:grid-cols-2">
            <div class="flex flex-col items-start gap-4 py-8 sm:flex-row sm:items-center sm:justify-between md:pr-10">
                <p class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-slate-400">
                    <span><span class="tabular-nums font-medium text-white">7</span> measurements</span>
                    <span class="h-1 w-1 rounded-full bg-slate-400" aria-hidden="true"></span>
                    <span><span class="tabular-nums font-medium text-white">5,712</span> tests</span>
                    <span class="h-1 w-1 rounded-full bg-slate-400" aria-hidden="true"></span>
                    <span><span class="tabular-nums font-medium text-white">0</span> sign-ups</span>
                </p>
                <a href="{{ $repo }}#how-the-calculation-works" target="_blank" rel="noopener noreferrer"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-xs border border-sky-400/50 px-3.5 py-2 text-sm font-medium text-sky-200 transition-colors hover:bg-sky-500/10">How it works <span aria-hidden="true">→</span><span class="sr-only">(opens in a new tab)</span></a>
            </div>
            <ul class="grid grid-cols-2 border-t {{ $line }} md:border-l md:border-t-0">
                @foreach (['Runs in your browser', 'Leap-year aware', 'Shareable links', 'Free, no sign-up'] as $i => $highlight)
                    <li @class([
                        'flex items-center gap-2.5 px-4 py-4 text-sm text-slate-400 sm:px-5',
                        "border-l {$line}" => $i % 2 === 1,
                        "border-t {$line}" => $i >= 2,
                    ])>
                        <svg class="h-4 w-4 shrink-0 text-sky-300" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0L3.3 9.7a1 1 0 1 1 1.4-1.4l3.3 3.3 6.8-6.8a1 1 0 0 1 1.4 0z" clip-rule="evenodd" />
                        </svg>{{ $highlight }}
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Credit + copyright --}}
        <div class="flex flex-col items-center gap-5 py-10 text-center">
            <div class="flex w-full items-center gap-6">
                <span class="hidden h-px flex-1 bg-white/10 sm:block" aria-hidden="true"></span>
                <a href="https://abduremon.com/" target="_blank" rel="noopener"
                    class="group mx-auto inline-flex max-w-full shrink-0 flex-wrap items-baseline justify-center gap-x-1.5 gap-y-0.5 rounded-2xl border border-sky-400/35 bg-sky-500/[0.09] px-3 py-2.5 transition-colors max-[359px]:px-2.5 max-[359px]:tracking-tight hover:border-sky-300/70 hover:bg-white/10 sm:rounded-full sm:px-5">
                    <span class="text-[11px] text-slate-400 min-[360px]:text-xs sm:text-sm">Designed and developed by</span>
                    <span class="inline-flex items-baseline gap-1.5 whitespace-nowrap">
                        <span class="text-xs font-medium text-white transition-colors group-hover:text-sky-200 min-[360px]:text-[13px] sm:text-[15px]">Abdur Rahman Emon</span>
                        <svg class="hidden h-3.5 w-3.5 shrink-0 self-center text-sky-300 transition-transform sm:block group-hover:-translate-y-0.5 group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 13l6-6M8 7h5v5" />
                        </svg>
                    </span>
                    <span class="sr-only">(opens abduremon.com in a new tab)</span>
                </a>
                <span class="hidden h-px flex-1 bg-white/10 sm:block" aria-hidden="true"></span>
            </div>
            <p class="tabular-nums text-[13px] text-slate-400">
                © <span data-fact="year">{{ $facts['year'] }}</span> Age Calculator · v2.1<span class="mx-1.5 hidden sm:inline" aria-hidden="true">·</span><span class="block sm:inline">Spans count whole calendar days; the time of day is ignored.</span>
            </p>
        </div>
    </div>
</footer>
