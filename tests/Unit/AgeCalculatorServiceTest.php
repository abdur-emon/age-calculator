<?php

namespace Tests\Unit;

use App\Services\AgeCalculatorService;
use Carbon\CarbonImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class AgeCalculatorServiceTest extends TestCase
{
    private AgeCalculatorService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AgeCalculatorService;
    }

    protected function tearDown(): void
    {
        CarbonImmutable::setTestNow();
        parent::tearDown();
    }

    public function test_calculates_future_date_correctly(): void
    {
        $result = $this->service->calculate('2030-01-01', '2025-01-01');

        $this->assertSame(5, $result['years']);
        $this->assertSame(0, $result['months']);
        $this->assertSame(0, $result['days']);
        $this->assertSame('future', $result['direction']);
    }

    public function test_calculates_past_date_correctly(): void
    {
        $result = $this->service->calculate('2020-01-01', '2025-01-01');

        $this->assertSame(5, $result['years']);
        $this->assertSame(0, $result['months']);
        $this->assertSame(0, $result['days']);
        $this->assertSame('past', $result['direction']);
    }

    public function test_calculates_same_date(): void
    {
        $result = $this->service->calculate('2025-01-01', '2025-01-01');

        $this->assertSame(0, $result['totalDays']);
        $this->assertSame('same', $result['direction']);
        $this->assertSame('Today', $result['humanReadable']);
    }

    public function test_human_readable_includes_direction(): void
    {
        $this->assertSame('5 years from now', $this->service->calculate('2030-01-01', '2025-01-01')['humanReadable']);
        $this->assertSame('5 years ago', $this->service->calculate('2020-01-01', '2025-01-01')['humanReadable']);
    }

    public function test_direction_is_relative_to_from_not_now(): void
    {
        // Both dates are in the past relative to "today", but target is AFTER from,
        // so the direction must be 'future' (target lies ahead of the origin date).
        $result = $this->service->calculate('2023-01-01', '2020-01-01');

        $this->assertSame('future', $result['direction']);
        $this->assertSame('3 years from now', $result['humanReadable']);

        $reverse = $this->service->calculate('2020-01-01', '2023-01-01');

        $this->assertSame('past', $reverse['direction']);
        $this->assertSame('3 years ago', $reverse['humanReadable']);
    }

    public function test_multi_component_breakdown(): void
    {
        // Jan 15 + 2y 3m 5d = Apr 20
        $result = $this->service->calculate('2027-04-20', '2025-01-15');

        $this->assertSame([2, 3, 5], [$result['years'], $result['months'], $result['days']]);
        $this->assertSame('2 years, 3 months, 5 days from now', $result['humanReadable']);
    }

    public function test_calculates_totals_correctly(): void
    {
        $result = $this->service->calculate('2026-01-01', '2025-01-01');

        $this->assertSame(365, $result['totalDays']);
        $this->assertSame(52.14, $result['totalWeeks']);
        $this->assertSame(8760, $result['totalHours']);
        $this->assertSame(31536000, $result['totalSeconds']);
    }

    public function test_handles_leap_year(): void
    {
        $result = $this->service->calculate('2025-02-28', '2024-02-28');

        $this->assertSame(1, $result['years']);
        $this->assertSame(366, $result['totalDays']);
    }

    /**
     * Month-end and leap-day cases where the old server and client disagreed.
     *
     * @return array<string, array{string, string, array{int, int, int}}>
     */
    public static function monthEndCases(): array
    {
        return [
            'Jan 31 → Feb 28 is one month (clamped)' => ['2023-02-28', '2023-01-31', [0, 1, 0]],
            'Jan 31 → Mar 1' => ['2023-03-01', '2023-01-31', [0, 1, 1]],
            'Jan 30 → Mar 1' => ['2023-03-01', '2023-01-30', [0, 1, 1]],
            'Mar 31 → Apr 30 is one month' => ['2023-04-30', '2023-03-31', [0, 1, 0]],
            'leap day → next Feb 28 is one year' => ['2025-02-28', '2024-02-29', [1, 0, 0]],
            'leap day → next Mar 1' => ['2025-03-01', '2024-02-29', [1, 0, 1]],
            'leap day birthday, day before 11th month' => ['2023-01-28', '2000-02-29', [22, 10, 30]],
            'Jan 28 → following leap day' => ['2024-02-29', '2023-01-28', [1, 1, 1]],
        ];
    }

    /** @param array{int, int, int} $expected */
    #[DataProvider('monthEndCases')]
    public function test_month_end_and_leap_day_breakdown(string $target, string $from, array $expected): void
    {
        $result = $this->service->calculate($target, $from);
        $this->assertSame($expected, [$result['years'], $result['months'], $result['days']]);

        // Swapping the dates flips the direction but never the magnitude.
        $reverse = $this->service->calculate($from, $target);
        $this->assertSame($expected, [$reverse['years'], $reverse['months'], $reverse['days']]);
    }

    public function test_breakdown_always_adds_back_up_and_is_symmetric(): void
    {
        $dates = [
            '2000-02-29', '2023-01-28', '2023-01-31', '2023-02-28', '2023-03-01', '2023-03-31',
            '2023-04-30', '2024-01-31', '2024-02-29', '2024-03-31', '2024-12-31', '2025-03-09',
        ];

        foreach ($dates as $a) {
            foreach ($dates as $b) {
                $r = $this->service->calculate($a, $b);
                $earlier = CarbonImmutable::parse(min($a, $b), 'UTC');
                $rebuilt = $earlier
                    ->addMonthsNoOverflow($r['years'] * 12 + $r['months'])
                    ->addDays($r['days'])
                    ->format('Y-m-d');

                $this->assertSame(max($a, $b), $rebuilt, "breakdown of {$a} vs {$b} does not add back up");
                $this->assertLessThan(12, $r['months']);

                $s = $this->service->calculate($b, $a);
                $this->assertSame([$r['years'], $r['months'], $r['days'], $r['totalDays']], [$s['years'], $s['months'], $s['days'], $s['totalDays']]);
            }
        }
    }

    public function test_totals_are_integers_in_calendar_days(): void
    {
        $result = $this->service->calculate('2025-03-10', '2025-03-09'); // US DST weekend

        $this->assertSame(1, $result['totalDays']);
        $this->assertSame(24, $result['totalHours']);
        $this->assertSame(86400, $result['totalSeconds']);
    }

    public function test_defaults_from_to_today(): void
    {
        CarbonImmutable::setTestNow('2025-01-01 15:30:00');

        $result = $this->service->calculate('2030-01-01');

        $this->assertSame('5 years from now', $result['humanReadable']);
    }

    public function test_validates_dates_strictly(): void
    {
        $this->assertTrue($this->service->isValidDate('2025-01-01'));
        $this->assertTrue($this->service->isValidDate('2024-02-29'));

        foreach (['invalid-date', '2025-13-01', '2025-02-30', '2025-02-29', 'tomorrow', 'next friday', '+5 years', '2025-1-01', '2025-01-01 10:00', '', '1'] as $bad) {
            $this->assertFalse($this->service->isValidDate($bad), "'{$bad}' should be rejected");
        }

        $this->assertFalse($this->service->isValidDate(['2025-01-01']));
        $this->assertFalse($this->service->isValidDate(null));
    }

    public function test_calculate_rejects_invalid_dates(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->calculate('2025-02-30', '2025-01-01');
    }
}
