import Cookies from 'js-cookie';
import type { AppState } from '@/types';
import { isValidDateString } from '@/utils/ageCalculator';

const COOKIE_KEYS = {
  TARGET_DATE: 'age_calc_target_date',
  FROM_DATE: 'age_calc_from_date',
} as const;

// Cookie names used before the rebrand; removed on sight so they don't linger.
const LEGACY_COOKIE_KEYS = ['howlong_target_date', 'howlong_from_date'] as const;

const URL_PARAMS = {
  DATE: 'date',
  FROM: 'from',
} as const;

// Only mark cookies Secure on HTTPS; browsers drop Secure cookies set over plain HTTP (local dev).
const cookieOptions = (): Cookies.CookieAttributes => ({
  expires: 30,
  sameSite: 'Lax',
  secure: window.location.protocol === 'https:',
});

const validOrNull = (value: string | null | undefined): string | null =>
  value && isValidDateString(value) ? value : null;

/**
 * Resolve the starting inputs. Priority: URL parameters, then saved cookies,
 * then empty. The origin date always comes from the same source as the
 * target date so a shared link is never mixed with stale saved state.
 */
export function getInitialState(): AppState {
  LEGACY_COOKIE_KEYS.forEach((key) => Cookies.remove(key));

  const urlParams = new URLSearchParams(window.location.search);

  const urlTarget = validOrNull(urlParams.get(URL_PARAMS.DATE));
  if (urlTarget) {
    return {
      targetDate: urlTarget,
      fromDate: validOrNull(urlParams.get(URL_PARAMS.FROM)),
    };
  }

  const cookieTarget = validOrNull(Cookies.get(COOKIE_KEYS.TARGET_DATE));
  if (cookieTarget) {
    return {
      targetDate: cookieTarget,
      fromDate: validOrNull(Cookies.get(COOKIE_KEYS.FROM_DATE)),
    };
  }

  return { targetDate: null, fromDate: null };
}

/** Save the given inputs to cookies and the URL; null clears a value. */
export function saveState(state: Partial<AppState>): void {
  if (state.targetDate !== undefined) {
    if (state.targetDate) {
      Cookies.set(COOKIE_KEYS.TARGET_DATE, state.targetDate, cookieOptions());
    } else {
      Cookies.remove(COOKIE_KEYS.TARGET_DATE);
    }
  }

  if (state.fromDate !== undefined) {
    if (state.fromDate) {
      Cookies.set(COOKIE_KEYS.FROM_DATE, state.fromDate, cookieOptions());
    } else {
      Cookies.remove(COOKIE_KEYS.FROM_DATE);
    }
  }

  updateUrlParams(state);
}

function updateUrlParams(state: Partial<AppState>): void {
  const url = new URL(window.location.href);
  const params = url.searchParams;

  if (state.targetDate !== undefined) {
    if (state.targetDate) {
      params.set(URL_PARAMS.DATE, state.targetDate);
    } else {
      params.delete(URL_PARAMS.DATE);
    }
  }

  if (state.fromDate !== undefined) {
    if (state.fromDate) {
      params.set(URL_PARAMS.FROM, state.fromDate);
    } else {
      params.delete(URL_PARAMS.FROM);
    }
  }

  window.history.replaceState({}, '', url.toString());
}

/** Forget the saved inputs (cookies and URL parameters). */
export function clearState(): void {
  saveState({ targetDate: null, fromDate: null });
}
