/**
 * Calendar facts about a day for the footer's "Today" tiles and count-down links.
 * Mirrors SiteFooter::todayFacts() in app/View/Components/SiteFooter.php exactly.
 */

export type FactKey = 'date' | 'dayOfYear' | 'week' | 'quarter' | 'newYear' | 'nextLeap' | 'nextDecade' | 'year';
export type DateKey = 'today' | 'startOfYear' | 'weekStart' | 'quarterStart' | 'newYear' | 'nextLeap' | 'nextDecade';

export interface TodayFacts {
  facts: Record<FactKey, string>;
  dates: Record<DateKey, string>;
}

const MONTHS = [
  'January', 'February', 'March', 'April', 'May', 'June',
  'July', 'August', 'September', 'October', 'November', 'December',
];
const MS_PER_DAY = 86_400_000;

const isLeapYear = (year: number): boolean => (year % 4 === 0 && year % 100 !== 0) || year % 400 === 0;

const pad = (value: number, length: number): string => String(value).padStart(length, '0');
const ymd = (year: number, month: number, day: number): string => `${pad(year, 4)}-${pad(month, 2)}-${pad(day, 2)}`;

/** A UTC midnight; day/month overflow rolls over (day 0 = last day of the previous month). */
function utcDate(year: number, month: number, day: number): Date {
  const date = new Date(0);
  date.setUTCFullYear(year, month - 1, day);
  return date;
}

const formatYmd = (date: Date): string => ymd(date.getUTCFullYear(), date.getUTCMonth() + 1, date.getUTCDate());
const dayOfYear = (date: Date): number =>
  Math.round((date.getTime() - utcDate(date.getUTCFullYear(), 1, 1).getTime()) / MS_PER_DAY) + 1;

/** @param month 1–12 */
export function todayFacts(year: number, month: number, day: number): TodayFacts {
  const today = utcDate(year, month, day);
  const isoWeekday = ((today.getUTCDay() + 6) % 7) + 1; // Monday = 1 … Sunday = 7

  // ISO week: the week's Thursday decides which year (and week) it belongs to.
  const thursday = utcDate(year, month, day - isoWeekday + 4);
  const week = Math.floor((dayOfYear(thursday) - 1) / 7) + 1;

  const quarter = Math.floor((month - 1) / 3) + 1;

  // The next 29 February strictly after today.
  let leapYear = year;
  if (!(isLeapYear(year) && (month < 2 || (month === 2 && day < 29)))) {
    do {
      leapYear++;
    } while (!isLeapYear(leapYear));
  }

  const nextDecade = Math.floor(year / 10) * 10 + 10;

  return {
    facts: {
      date: `${day} ${MONTHS[month - 1]} ${year}`,
      dayOfYear: `${dayOfYear(today)} of ${isLeapYear(year) ? 366 : 365}`,
      week: `Week ${week}`,
      quarter: `Q${quarter} ${year}`,
      newYear: String(year + 1),
      nextLeap: String(leapYear),
      nextDecade: String(nextDecade),
      year: String(year),
    },
    dates: {
      today: ymd(year, month, day),
      startOfYear: ymd(year, 1, 1),
      weekStart: formatYmd(utcDate(year, month, day - (isoWeekday - 1))),
      quarterStart: ymd(year, quarter * 3 - 2, 1),
      newYear: ymd(year + 1, 1, 1),
      nextLeap: ymd(leapYear, 2, 29),
      nextDecade: ymd(nextDecade, 1, 1),
    },
  };
}
