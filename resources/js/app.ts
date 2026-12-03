import { calculateAge, isValidDateString } from '@/utils/ageCalculator';
import { getInitialState, saveState, clearState } from '@/utils/state';
import type { AgeResult } from '@/types';

// Same output as PHP's number_format() used in the server-rendered view.
const integerFormat = new Intl.NumberFormat('en-US');
const weeksFormat = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

/** Every element below is rendered by resources/views/age-calculator/index.blade.php. */
const byId = <T extends HTMLElement>(id: string): T => document.getElementById(id) as T;

class AgeCalculatorApp {
  /** The result currently on screen (used by Copy and Share). */
  private result: AgeResult | null = null;

  private form = byId<HTMLFormElement>('date-form');
  private targetDateInput = byId<HTMLInputElement>('target-date');
  private fromDateInput = byId<HTMLInputElement>('from-date');
  private useFromDateCheckbox = byId<HTMLInputElement>('use-from-date');
  private fromDateContainer = byId('from-date-container');
  private resultContainer = byId('result-container');
  private errorContainer = byId('error-container');
  private errorMessage = byId('error-message');
  private announcer = byId('sr-announcer');

  constructor() {
    this.setupEventListeners();
    this.restoreState();
  }

  /**
   * Fill the form from the URL parameters (or, failing that, the saved cookies)
   * and recalculate locally. This restores saved inputs on a bare /app visit, and
   * re-computes a server-rendered result against the visitor's local "today"
   * (the server only knows its own timezone).
   */
  private restoreState(): void {
    const { targetDate, fromDate } = getInitialState();
    if (!targetDate) {
      return;
    }

    this.targetDateInput.value = targetDate;

    if (fromDate) {
      this.useFromDateCheckbox.checked = true;
      this.fromDateContainer.classList.remove('hidden');
      this.fromDateInput.value = fromDate;
    }

    this.handleCalculate(false);
  }

  private setupEventListeners(): void {
    // Calculations only run on form submit (the PROCESS button), never on input.
    this.form.addEventListener('submit', (e) => {
      e.preventDefault();
      this.handleCalculate();
    });

    this.useFromDateCheckbox.addEventListener('change', () => this.toggleFromDate());

    document.addEventListener('keydown', (e) => {
      // toLowerCase: Caps Lock reports "K"; Shift/Alt combos are left to the browser.
      if ((e.metaKey || e.ctrlKey) && !e.shiftKey && !e.altKey && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        this.targetDateInput.focus();
      }
    });

    byId('reset-button').addEventListener('click', () => this.handleReset());
    byId('copy-button').addEventListener('click', () => this.handleCopy());
    byId('share-button').addEventListener('click', () => this.handleShare());
  }

  /** @param announce false for the silent recalculation on page load */
  private handleCalculate(announce: boolean = true): void {
    const targetDate = this.targetDateInput.value;
    const useFromDate = this.useFromDateCheckbox.checked;
    const fromDate = useFromDate && this.fromDateInput.value ? this.fromDateInput.value : null;

    if (!isValidDateString(targetDate)) {
      this.showError('Target date is required and must be a valid temporal coordinate.');
      return;
    }

    // An enabled-but-empty origin would silently fall back to "today".
    if (useFromDate && !fromDate) {
      this.showError('Custom origin date is enabled but empty. Enter a date or untick the option.');
      return;
    }

    if (fromDate && !isValidDateString(fromDate)) {
      this.showError('Custom origin date is invalid or out of temporal bounds.');
      return;
    }

    try {
      this.hideError();
      const result = calculateAge(targetDate, fromDate || undefined);
      this.result = result;
      saveState({ targetDate, fromDate });
      this.updateUI(result);

      if (announce) {
        this.announce(`Result: ${result.humanReadable}.`);
      }
    } catch (err) {
      // Not expected after the checks above; kept so an unforeseen bug shows a message.
      console.error('Calculation Error:', err);
      this.showError('CRITICAL_TEMPORAL_ERROR: Coordinates are out of bounds or mathematically impossible.');
    }
  }

  private showError(message: string): void {
    this.errorMessage.textContent = message;
    this.errorContainer.classList.remove('hidden');
    this.resultContainer.classList.add('hidden');
    this.announce(message);
  }

  private hideError(): void {
    this.errorContainer.classList.add('hidden');
  }

  /** Read a message out via the polite live region (#sr-announcer). */
  private announce(message: string): void {
    // Clear first so the same message twice in a row is still announced.
    this.announcer.textContent = '';
    window.setTimeout(() => {
      this.announcer.textContent = message;
    }, 50);
  }

  /** Swap a button label for a moment (e.g. "Copied!"), then restore it. */
  private flashLabel(id: string, message: string): void {
    const label = byId(id);

    // Remember the real label once, so rapid clicks never "restore" to "Copied!".
    label.dataset.originalText ??= label.textContent ?? '';
    window.clearTimeout(Number(label.dataset.timer));

    label.textContent = message;
    this.announce(message);
    label.dataset.timer = String(window.setTimeout(() => {
      label.textContent = label.dataset.originalText ?? '';
    }, 2000));
  }

  private updateUI(result: AgeResult): void {
    this.resultContainer.classList.remove('hidden');

    byId('human-readable').textContent = result.humanReadable;

    // Labels live in the server-rendered markup (data-label-past|future|same)
    // so the server render and client updates always show the same text.
    const directionText = byId('direction-text');
    const key = `label${result.direction.charAt(0).toUpperCase()}${result.direction.slice(1)}`;
    directionText.textContent = directionText.dataset[key] ?? result.direction;

    byId('years').textContent = result.years.toString();
    byId('months').textContent = result.months.toString();
    byId('days').textContent = result.days.toString();

    byId('total-days').textContent = integerFormat.format(result.totalDays);
    byId('total-weeks').textContent = weeksFormat.format(result.totalWeeks);
    byId('total-hours').textContent = integerFormat.format(result.totalHours);
    byId('total-seconds').textContent = integerFormat.format(result.totalSeconds);
  }

  private toggleFromDate(): void {
    if (this.useFromDateCheckbox.checked) {
      this.fromDateContainer.classList.remove('hidden');
      return;
    }

    this.fromDateContainer.classList.add('hidden');
    this.fromDateInput.value = '';
    saveState({ fromDate: null });

    // The shown result was measured from the old origin; hide it so it can't be
    // copied or shared with a link that no longer contains that origin.
    this.result = null;
    this.resultContainer.classList.add('hidden');
    this.hideError();
  }

  private handleReset(): void {
    clearState(); // also removes the query parameters from the URL

    this.targetDateInput.value = '';
    this.fromDateInput.value = '';
    this.useFromDateCheckbox.checked = false;
    this.fromDateContainer.classList.add('hidden');
    this.hideError();

    this.result = null;
    this.resultContainer.classList.add('hidden');
    this.announce('Form reset.');
  }

  private async handleCopy(): Promise<void> {
    const result = this.result;
    if (!result) return;

    const textToCopy = `${result.humanReadable}\n\n` +
      `Breakdown:\n` +
      `- ${result.years} Years\n` +
      `- ${result.months} Months\n` +
      `- ${result.days} Days\n\n` +
      `Totals:\n` +
      `- ${integerFormat.format(result.totalDays)} Days\n` +
      `- ${weeksFormat.format(result.totalWeeks)} Weeks\n` +
      `- ${integerFormat.format(result.totalHours)} Hours\n` +
      `- ${integerFormat.format(result.totalSeconds)} Seconds`;

    try {
      // navigator.clipboard is undefined on plain-HTTP origins; that throws here too.
      await navigator.clipboard.writeText(textToCopy);
      this.flashLabel('copy-text', 'Copied!');
    } catch (err) {
      console.error('Failed to copy text: ', err);
      this.flashLabel('copy-text', 'Copy failed');
    }
  }

  private async handleShare(): Promise<void> {
    const url = window.location.href;

    const fallbackToClipboard = async () => {
      try {
        await navigator.clipboard.writeText(url);
        this.flashLabel('share-text', 'Link Copied!');
      } catch (err) {
        console.error('Failed to copy link: ', err);
        this.flashLabel('share-text', 'Copy failed');
      }
    };

    if (!navigator.share) {
      await fallbackToClipboard();
      return;
    }

    try {
      await navigator.share({
        title: 'Age Calculator Result',
        text: this.result?.humanReadable ?? 'Check out this date calculation!',
        url,
      });
    } catch (err) {
      // The user closed the share sheet: do nothing. Any other failure: copy the link instead.
      if (!(err instanceof Error && err.name === 'AbortError')) {
        await fallbackToClipboard();
      }
    }
  }
}

// app.ts is only loaded by the calculator page, but stay safe if it is ever included elsewhere.
const start = () => {
  if (document.getElementById('date-form')) {
    new AgeCalculatorApp();
  }
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', start);
} else {
  start();
}
