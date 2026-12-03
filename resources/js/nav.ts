/** Opens and closes the header's mobile menu (below the lg breakpoint). */
function initMobileMenu(): void {
  const toggle = document.getElementById('menu-toggle');
  const menu = document.getElementById('mobile-menu');
  const openIcon = document.getElementById('menu-icon-open');
  const closeIcon = document.getElementById('menu-icon-close');
  if (!toggle || !menu || !openIcon || !closeIcon) {
    return;
  }

  const isOpen = (): boolean => toggle.getAttribute('aria-expanded') === 'true';
  const setOpen = (open: boolean): void => {
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    menu.classList.toggle('hidden', !open);
    openIcon.classList.toggle('hidden', open);
    closeIcon.classList.toggle('hidden', !open);
  };

  toggle.addEventListener('click', () => setOpen(!isOpen()));

  // A link inside the menu (e.g. the "#target-date" jump) closes it.
  menu.addEventListener('click', (event) => {
    if ((event.target as Element).closest('a')) {
      setOpen(false);
    }
  });

  // Escape or a click outside the header closes it.
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && isOpen()) {
      setOpen(false);
      toggle.focus();
    }
  });
  document.addEventListener('click', (event) => {
    if (isOpen() && !(event.target as Element).closest('header')) {
      setOpen(false);
    }
  });

  // Growing past the breakpoint hides the menu button, so reset the state.
  window.matchMedia('(min-width: 64rem)').addEventListener('change', (event) => {
    if (event.matches) {
      setOpen(false);
    }
  });
}

/** In-page links such as the calculator's "#target-date" put the cursor in that field, not just scroll to it. */
function focusInPageTargets(): void {
  document.addEventListener('click', (event) => {
    const link = (event.target as Element).closest<HTMLAnchorElement>('a[href^="#"]');
    const target = link ? document.getElementById(decodeURIComponent(link.hash.slice(1))) : null;
    if (target instanceof HTMLInputElement) {
      event.preventDefault();
      target.focus();
      target.scrollIntoView({ block: 'center', behavior: 'smooth' });
    }
  });
}

function init(): void {
  initMobileMenu();
  focusInPageTargets();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', init);
} else {
  init();
}
