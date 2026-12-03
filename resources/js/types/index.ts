export type Direction = 'past' | 'future' | 'same';

export interface AgeResult {
  years: number;
  months: number;
  days: number;
  totalDays: number;
  totalWeeks: number;
  totalHours: number;
  totalSeconds: number;
  direction: Direction;
  humanReadable: string;
}

/** The inputs restored on load and saved to cookies + URL. */
export interface AppState {
  targetDate: string | null;
  fromDate: string | null;
}
