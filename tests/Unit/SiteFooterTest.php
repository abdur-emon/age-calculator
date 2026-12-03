<?php

namespace Tests\Unit;

use App\View\Components\SiteFooter;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SiteFooterTest extends TestCase
{
    private function facts(string $date): array
    {
        return SiteFooter::todayFacts(CarbonImmutable::createFromFormat('!Y-m-d', $date, 'UTC'));
    }

    public function test_facts_for_an_ordinary_day(): void
    {
        $this->assertSame([
            'facts' => [
                'date' => '4 December 2026',
                'dayOfYear' => '338 of 365',
                'week' => 'Week 49',
                'quarter' => 'Q4 2026',
                'newYear' => '2027',
                'nextLeap' => '2028',
                'nextDecade' => '2030',
                'year' => '2026',
            ],
            'dates' => [
                'today' => '2026-12-04',
                'startOfYear' => '2026-01-01',
                'weekStart' => '2026-11-30',
                'quarterStart' => '2026-10-01',
                'newYear' => '2027-01-01',
                'nextLeap' => '2028-02-29',
                'nextDecade' => '2030-01-01',
            ],
        ], $this->facts('2026-12-04'));
    }

    /** The next 29 February is always strictly after today; 2100 is not a leap year. */
    #[DataProvider('leapDays')]
    public function test_next_leap_day(string $today, string $expected): void
    {
        $this->assertSame($expected, $this->facts($today)['dates']['nextLeap']);
    }

    public static function leapDays(): array
    {
        return [
            'leap year, before Feb 29' => ['2028-02-28', '2028-02-29'],
            'on Feb 29' => ['2028-02-29', '2032-02-29'],
            'leap year, after Feb 29' => ['2028-03-01', '2032-02-29'],
            'century skip' => ['2097-01-01', '2104-02-29'],
            '2000 is a leap year' => ['1999-06-01', '2000-02-29'],
        ];
    }

    /** ISO weeks belong to the year of their Thursday, so they can cross New Year. */
    #[DataProvider('isoWeeks')]
    public function test_iso_week_and_its_monday(string $today, string $week, string $monday): void
    {
        $result = $this->facts($today);

        $this->assertSame($week, $result['facts']['week']);
        $this->assertSame($monday, $result['dates']['weekStart']);
    }

    public static function isoWeeks(): array
    {
        return [
            'week 53 in December' => ['2026-12-31', 'Week 53', '2026-12-28'],
            'week 53 continues into January' => ['2027-01-03', 'Week 53', '2026-12-28'],
            'week 1 starts in December' => ['2024-12-30', 'Week 1', '2024-12-30'],
            'Sunday ends the week' => ['2026-12-06', 'Week 49', '2026-11-30'],
        ];
    }

    public function test_year_boundaries(): void
    {
        $this->assertSame('366 of 366', $this->facts('2028-12-31')['facts']['dayOfYear']);
        $this->assertSame('1 of 365', $this->facts('2027-01-01')['facts']['dayOfYear']);
        $this->assertSame('Q1 2027', $this->facts('2027-03-31')['facts']['quarter']);
        $this->assertSame('2027-04-01', $this->facts('2027-04-01')['dates']['quarterStart']);
        $this->assertSame('2030-01-01', $this->facts('2029-12-31')['dates']['nextDecade']);
        $this->assertSame('2040-01-01', $this->facts('2030-01-01')['dates']['nextDecade']);
    }
}
