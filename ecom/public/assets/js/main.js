/* assets/js/main.js */

// ── Theme (dark / light) ─────────────────────────────────────────────────────
const THEME_KEY = 'ecom-theme';

function applyTheme(theme) {
  document.documentElement.setAttribute('data-theme', theme);
  const btn = document.getElementById('themeToggle');
  if (btn) btn.textContent = theme === 'dark' ? '☀️' : '🌙';
}

function initTheme() {
  const saved = localStorage.getItem(THEME_KEY);
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  applyTheme(saved || (prefersDark ? 'dark' : 'light'));
}

function toggleTheme() {
  const current = document.documentElement.getAttribute('data-theme') || 'light';
  const next    = current === 'dark' ? 'light' : 'dark';
  localStorage.setItem(THEME_KEY, next);
  applyTheme(next);
}

// ── Flash message auto-dismiss ────────────────────────────────────────────────
function initFlash() {
  const alerts = document.querySelectorAll('.alert[data-auto-dismiss]');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity .4s ease';
      alert.style.opacity    = '0';
      setTimeout(() => alert.remove(), 400);
    }, 3500);
  });
}

// ── Quantity controls ─────────────────────────────────────────────────────────
function initQtyControls() {
  document.querySelectorAll('.qty-control').forEach(ctrl => {
    const input = ctrl.querySelector('input');
    ctrl.querySelector('.qty-minus')?.addEventListener('click', () => {
      const v = parseInt(input.value) - 1;
      if (v >= 1) input.value = v;
      input.dispatchEvent(new Event('change'));
    });
    ctrl.querySelector('.qty-plus')?.addEventListener('click', () => {
      input.value = parseInt(input.value) + 1;
      input.dispatchEvent(new Event('change'));
    });
  });
}

// ── Init ──────────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  initTheme();
  initFlash();
  initQtyControls();

  document.getElementById('themeToggle')?.addEventListener('click', toggleTheme);
});
