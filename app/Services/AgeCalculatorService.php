<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use InvalidArgumentException;

/**
 * AgeCalculatorService
 *
 * Handles all age and date-span calculations with precision.
 *
 * The algorithm is mirrored line-for-line in resources/js/utils/ageCalculator.ts
 * so the server render and the client recalculation always agree:
 *
 * 1. Dates are strict calendar dates (YYYY-MM-DD). All arithmetic happens on
 *    UTC midnights, so timezones and DST transitions can't skew the result.
 * 2. The span is always measured from the earlier date to the later one, so
 *    the magnitude is identical in both directions.
 * 3. Whole months = the largest number of calendar months that can be added to
 *    the earlier date without passing the later one. Adding months never
 *    overflows: Jan 31 + 1 month = Feb 28/29 (last day of the shorter month).
 * 4. Remaining days are counted exactly from that anchor to the later date.
 *
 * Invariant: earlier + (years * 12 + months) months + days days === later.
 */
class AgeCalculatorService
{
    private const DATE_PATTERN = '/^\d{4}-\d{2}-\d{2}$/';

    /**
     * Calculate the distance between two dates
     *
     * @param  string  $targetDate  The target date (Y-m-d format)
     * @param  string|null  $fromDate  The from date (Y-m-d, defaults to today in the app timezone)
     * @return array{
     *   years: int,
     *   months: int,
     *   days: int,
     *   totalDays: int,
     *   totalWeeks: float,
     *   totalHours: int,
     *   totalSeconds: int,
     *   direction: string,
     *   humanReadable: string
     * }
     *
     * @throws InvalidArgumentException When either date is not a valid Y-m-d calendar date.
     */
    public function calculate(string $targetDate, ?string $fromDate = null): array
    {
        $target = $this->parseDate($targetDate);
        $from = $fromDate !== null
            ? $this->parseDate($fromDate)
            : $this->parseDate(CarbonImmutable::today()->format('Y-m-d'));

        $direction = $this->getDirection($from, $target);

        [$earlier, $later] = $target->lessThan($from) ? [$target, $from] : [$from, $target];

        // Whole calendar months from $earlier without passing $later.
        $totalMonths = ($later->year - $earlier->year) * 12 + ($later->month - $earlier->month);
        $anchor = $earlier->addMonthsNoOverflow($totalMonths);

        if ($anchor->greaterThan($later)) {
            $totalMonths--;
            $anchor = $earlier->addMonthsNoOverflow($totalMonths);
        }

        $years = intdiv($totalMonths, 12);
        $months = $totalMonths % 12;
        $days = (int) $anchor->diffInDays($later);

        // Calendar-day totals (UTC midnights, so every day is exactly 24h).
        $totalDays = (int) $earlier->diffInDays($later);

        return [
            'years' => $years,
            'months' => $months,
            'days' => $days,
            'totalDays' => $totalDays,
            'totalWeeks' => round($totalDays / 7, 2),
            'totalHours' => $totalDays * 24,
            'totalSeconds' => $totalDays * 86400,
            'direction' => $direction,
            'humanReadable' => $this->formatHumanReadable($years, $months, $days, $direction),
        ];
    }

    /**
     * Determine the direction of the date difference
     *
     * @return string 'past', 'future', or 'same'
     */
    private function getDirection(CarbonImmutable $from, CarbonImmutable $target): string
    {
        if ($target->equalTo($from)) {
            return 'same';
        }

        // Direction is relative to $from, NOT to "now" — using isPast() here
        // would misreport direction whenever $from is a custom date.
        return $target->lessThan($from) ? 'past' : 'future';
    }

    /**
     * Format a human-readable duration string
     *
     * Examples:
     * - "2 years, 3 months, 10 days ago"
     * - "1 year, 5 months from now"
     * - "Today"
     */
    private function formatHumanReadable(int $years, int $months, int $days, string $direction): string
    {
        if ($direction === 'same') {
            return 'Today';
        }

        $parts = [];

        if ($years > 0) {
            $parts[] = $years.' '.($years === 1 ? 'year' : 'years');
        }

        if ($months > 0) {
            $parts[] = $months.' '.($months === 1 ? 'month' : 'months');
        }

        if ($days > 0) {
            $parts[] = $days.' '.($days === 1 ? 'day' : 'days');
        }

        $suffix = $direction === 'past' ? ' ago' : ' from now';

        return implode(', ', $parts).$suffix;
    }

    /**
     * Validate a date string.
     *
     * Only real calendar dates in strict Y-m-d form are accepted (what
     * <input type="date"> produces). Relative phrases like "tomorrow" and
     * impossible dates like 2025-02-30 are rejected instead of being
     * silently reinterpreted.
     */
    public function isValidDate(mixed $date): bool
    {
        if (! is_string($date)) {
            return false;
        }

        try {
            $this->parseDate($date);

            return true;
        } catch (InvalidArgumentException) {
            return false;
        }
    }

    /**
     * Parse a strict Y-m-d string into a UTC midnight.
     *
     * @throws InvalidArgumentException
     */
    private function parseDate(string $date): CarbonImmutable
    {
        if (! preg_match(self::DATE_PATTERN, $date)) {
            throw new InvalidArgumentException("Invalid date [{$date}]; expected YYYY-MM-DD.");
        }

        try {
            $parsed = CarbonImmutable::createFromFormat('!Y-m-d', $date, 'UTC');
        } catch (\Throwable) {
            $parsed = null;
        }

        // Round-trip check rejects overflowed dates such as 2025-02-30 → 2025-03-02.
        if (! $parsed || $parsed->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException("Invalid date [{$date}]; not a real calendar date.");
        }

        return $parsed;
    }
}
