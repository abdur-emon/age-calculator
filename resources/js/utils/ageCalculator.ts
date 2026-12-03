/**
 * Age Calculator Utility
 *
 * Client-side date calculations (dependency-free).
 *
 * Why client-side calculations?
 * - Instant feedback (no server round-trip)
 * - Reduces server load
 * - Works offline
 * - "Today" is the visitor's local date, not the server's
 *
 * The algorithm mirrors app/Services/AgeCalculatorService.php exactly:
 * strict YYYY-MM-DD calendar dates, measured from the earlier date to the
 * later one, whole months added without overflow (Jan 31 + 1 month = Feb 28/29),
 * then the remaining days.
 *
 * All arithmetic runs on UTC midnights. Local time is only used to read
 * "today". This keeps results identical in every timezone: no 23/25-hour DST
 * days, and no broken spans across days a zone skipped entirely (e.g.
 * Kiribati on 1994-12-31, Samoa on 2011-12-30).
 *
 * Invariant: earlier + (years * 12 + months) months + days days === later.
 */

import type { AgeResult, Direction } from '@/types';

const ISO_DATE = /^(\d{4})-(\d{2})-(\d{2})$/;
const MS_PER_DAY = 86_400_000;

/**
 * Calculate the distance between two dates
 *
 * @throws Error when either date is not a valid YYYY-MM-DD calendar date
 */
export function calculateAge(
  targetDateStr: string,
  fromDateStr?: string
): AgeResult {
  const targetDate = parseDateString(targetDateStr);
  const fromDate = fromDateStr ? parseDateString(fromDateStr) : localToday();

  if (!targetDate || !fromDate) {
    throw new Error('INVALID_CHRONOLOGY');
  }

  const direction = getDirection(fromDate, targetDate);

  const [earlier, later] = targetDate < fromDate ? [targetDate, fromDate] : [fromDate, targetDate];

  // Whole calendar months from `earlier` without passing `later`.
  let totalMonths =
    (later.getUTCFullYear() - earlier.getUTCFullYear()) * 12 +
    (later.getUTCMonth() - earlier.getUTCMonth());
  let anchor = addMonthsNoOverflow(earlier, totalMonths);

  if (anchor > later) {
    totalMonths--;
    anchor = addMonthsNoOverflow(earlier, totalMonths);
  }

  const years = Math.floor(totalMonths / 12);
  const months = totalMonths % 12;
  const days = daysBetween(anchor, later);

  // Calendar-day totals (every day counts as exactly 24h, matching the server).
  const totalDays = daysBetween(earlier, later);

  return {
    years,
    months,
    days,
    totalDays,
    totalWeeks: Math.round((totalDays / 7) * 100) / 100,
    totalHours: totalDays * 24,
    totalSeconds: totalDays * 86400,
    direction,
    humanReadable: formatHumanReadable(years, months, days, direction),
  };
}

/**
 * Determine the direction of the date difference
 */
function getDirection(from: Date, target: Date): Direction {
  if (target.getTime() === from.getTime()) {
    return 'same';
  }
  return target < from ? 'past' : 'future';
}

/**
 * Format a human-readable duration string
 *
 * Examples:
 * - "2 years, 3 months, 10 days ago"
 * - "1 year, 5 months from now"
 * - "Today"
 */
function formatHumanReadable(
  years: number,
  months: number,
  days: number,
  direction: Direction
): string {
  if (direction === 'same') {
    return 'Today';
  }

  const parts: string[] = [];

  if (years > 0) {
    parts.push(`${years} ${years === 1 ? 'year' : 'years'}`);
  }

  if (months > 0) {
    parts.push(`${months} ${months === 1 ? 'month' : 'months'}`);
  }

  if (days > 0) {
    parts.push(`${days} ${days === 1 ? 'day' : 'days'}`);
  }

  const suffix = direction === 'past' ? ' ago' : ' from now';

  return parts.join(', ') + suffix;
}

/** A UTC midnight for the given calendar date. */
function utcDate(year: number, monthIndex: number, day: number): Date {
  // setUTCFullYear avoids Date.UTC mapping years 0–99 to 1900–1999.
  const date = new Date(0);
  date.setUTCFullYear(year, monthIndex, day);
  return date;
}

/** The visitor's local calendar date, as a UTC midnight. */
function localToday(): Date {
  const now = new Date();
  return utcDate(now.getFullYear(), now.getMonth(), now.getDate());
}

/** Add calendar months, clamping to the last day of shorter months (Jan 31 + 1 = Feb 28/29). */
function addMonthsNoOverflow(date: Date, count: number): Date {
  const monthIndex = date.getUTCMonth() + count;
  const year = date.getUTCFullYear() + Math.floor(monthIndex / 12);
  const month = ((monthIndex % 12) + 12) % 12;
  const lastDay = utcDate(year, month + 1, 0).getUTCDate();
  return utcDate(year, month, Math.min(date.getUTCDate(), lastDay));
}

/** Whole days between two UTC midnights (UTC days are always exactly 24h). */
function daysBetween(start: Date, end: Date): number {
  return Math.round((end.getTime() - start.getTime()) / MS_PER_DAY);
}

/**
 * Parse a strict YYYY-MM-DD string into a UTC midnight, or null if it is
 * not a real calendar date (e.g. "tomorrow", "2025-02-30").
 */
function parseDateString(dateStr: string): Date | null {
  const match = ISO_DATE.exec(dateStr);
  if (!match) {
    return null;
  }

  const [year, month, day] = [Number(match[1]), Number(match[2]), Number(match[3])];
  const date = utcDate(year, month - 1, day);

  // Round-trip check rejects overflowed dates such as 2025-02-30 → Mar 2.
  if (date.getUTCFullYear() !== year || date.getUTCMonth() !== month - 1 || date.getUTCDate() !== day) {
    return null;
  }

  return date;
}

/**
 * Validate a date string
 */
export function isValidDateString(dateStr: string): boolean {
  return parseDateString(dateStr) !== null;
}
