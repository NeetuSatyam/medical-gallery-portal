/**
 * MEDICAL GALLERY PORTAL — app.js
 * --------------------------------------------------------
 * Features:
 *  • JSON data store with 18 sample records
 *  • Category filtering + real-time search
 *  • Image / PDF preview modal
 *  • Dark mode toggle (persisted in localStorage)
 *  • Animated card rendering with stagger delays
 *  • Results counter + "No files found" empty state
 * --------------------------------------------------------
 */



/* =============================================================
   1. DARK MODE TOGGLE
============================================================= */
/**
 * Apply a theme ('light' | 'dark') to the root element
 * and update the toggle icon + localStorage.
 */
function applyTheme(theme) {
  document.documentElement.setAttribute('data-theme', theme);
  localStorage.setItem('mgp-theme', theme);

  if (theme === 'dark') {
    themeIcon.className = 'bi bi-sun-fill';
    themeToggle.setAttribute('aria-label', 'Switch to light mode');
  } else {
    themeIcon.className = 'bi bi-moon-stars-fill';
    themeToggle.setAttribute('aria-label', 'Switch to dark mode');
  }
}

themeToggle.addEventListener('click', () => {
  const current = document.documentElement.getAttribute('data-theme');
  applyTheme(current === 'dark' ? 'light' : 'dark');
});

// Load persisted theme on init
const savedTheme = localStorage.getItem('mgp-theme') || 'light';
applyTheme(savedTheme);

/* =============================================================
   2. STICKY FILTER BAR SHADOW ON SCROLL
============================================================= */
window.addEventListener('scroll', () => {
  if (window.scrollY > 10) {
    filterBar.classList.add('scrolled');
  } else {
    filterBar.classList.remove('scrolled');
  }
}, { passive: true });


// Bootstrap is already loaded via CDN; run init on DOMContentLoaded
document.addEventListener('DOMContentLoaded', init);
