<?php

namespace App\View\Components;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * The site-wide footer (<x-site-footer />).
 *
 * The "Today" tiles and the count-down links are rendered for the server's date;
 * resources/js/footer.ts recomputes them for the visitor's local date with the
 * same rules (resources/js/utils/todayFacts.ts mirrors todayFacts() below).
 */
class SiteFooter extends Component
{
    /** @var array<string, string> Text for each [data-fact] element. */
    public array $facts;

    /** @var array<string, string> Y-m-d date for each [data-fact-date] link. */
    public array $dates;

    /** @var array<string, string> "Ask AI" assistant name => prompt URL. */
    public array $askAi;

    public function __construct()
    {
        ['facts' => $this->facts, 'dates' => $this->dates] = self::todayFacts(CarbonImmutable::today());

        $question = rawurlencode('What is Age Calculator ('.url('/').'/) and what can I do with it?');

        $this->askAi = [
            'ChatGPT' => 'https://chatgpt.com/?q='.$question,
            'Claude' => 'https://claude.ai/new?q='.$question,
            'Grok' => 'https://grok.com/?q='.$question,
            'Perplexity' => 'https://www.perplexity.ai/search?q='.$question,
        ];
    }

    /**
     * Calendar facts about a day, plus the dates the footer links calculate to.
     *
     * @return array{facts: array<string, string>, dates: array<string, string>}
     */
    public static function todayFacts(CarbonImmutable $today): array
    {
        $year = $today->year;
        $quarter = $today->quarter;

        // The next 29 February strictly after today.
        $leapYear = $year;
        if (! (checkdate(2, 29, $year) && $today->format('m-d') < '02-29')) {
            do {
                $leapYear++;
            } while (! checkdate(2, 29, $leapYear));
        }

        $nextDecade = intdiv($year, 10) * 10 + 10;

        return [
            'facts' => [
                'date' => $today->format('j F Y'),
                'dayOfYear' => $today->dayOfYear.' of '.$today->daysInYear,
                'week' => 'Week '.(int) $today->format('W'),
                'quarter' => 'Q'.$quarter.' '.$year,
                'newYear' => (string) ($year + 1),
                'nextLeap' => (string) $leapYear,
                'nextDecade' => (string) $nextDecade,
                'year' => (string) $year,
            ],
            'dates' => [
                'today' => $today->format('Y-m-d'),
                'startOfYear' => sprintf('%04d-01-01', $year),
                'weekStart' => $today->subDays($today->dayOfWeekIso - 1)->format('Y-m-d'),
                'quarterStart' => sprintf('%04d-%02d-01', $year, $quarter * 3 - 2),
                'newYear' => sprintf('%04d-01-01', $year + 1),
                'nextLeap' => sprintf('%04d-02-29', $leapYear),
                'nextDecade' => sprintf('%04d-01-01', $nextDecade),
            ],
        ];
    }

    public function render(): View
    {
        return view('components.site-footer');
    }
}
