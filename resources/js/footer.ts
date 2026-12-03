import { todayFacts, type DateKey, type FactKey } from '@/utils/todayFacts';

/**
 * The footer is rendered for the server's date (UTC). Recompute its "Today" tiles
 * and count-down links for the visitor's local date, like the calculator does.
 */
function localiseFooter(): void {
  const now = new Date();
  const { facts, dates } = todayFacts(now.getFullYear(), now.getMonth() + 1, now.getDate());

  document.querySelectorAll<HTMLElement>('[data-fact]').forEach((element) => {
    const value = facts[element.dataset.fact as FactKey];
    if (value !== undefined) {
      element.textContent = value;
    }
  });

  document.querySelectorAll<HTMLAnchorElement>('[data-fact-date]').forEach((link) => {
    const date = dates[link.dataset.factDate as DateKey];
    if (date !== undefined) {
      const url = new URL(link.href);
      url.searchParams.set('date', date);
      link.href = url.toString();
    }
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', localiseFooter);
} else {
  localiseFooter();
}
