/**
 * ============================================================
 * Pengontrol Tema Mode Gelap (Dark Mode) — SIAKAD
 * Sistem Informasi Monitoring Akademik Sekolah
 * ------------------------------------------------------------
 * Penulis : Bagus Budi Satoto (Web Developer)
 * Email   : bagusbudi1308@gmail.com
 * ============================================================
 */
(function () {
  var STORAGE_KEY = 'siakad_dark_mode';

  function isDark() {
    try {
      return localStorage.getItem(STORAGE_KEY) === '1';
    } catch (e) {
      return false;
    }
  }

  function applyTheme(dark) {
    if (dark) {
      document.documentElement.classList.add('dark-mode');
      if (document.body) document.body.classList.add('dark-mode');
    } else {
      document.documentElement.classList.remove('dark-mode');
      if (document.body) document.body.classList.remove('dark-mode');
    }

    var btn = document.getElementById('siakadThemeToggleBtn');
    if (btn) {
      btn.innerHTML = dark
        ? '<i class="fa fa-sun-o"></i> Mode Terang'
        : '<i class="fa fa-moon-o"></i> Mode Gelap';
      btn.setAttribute('title', dark ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap');
    }

    if (typeof Chart !== 'undefined' && Chart.defaults) {
      Chart.defaults.color = dark ? '#cbd5e1' : '#666';
      Chart.defaults.borderColor = dark ? 'rgba(148,163,184,0.18)' : 'rgba(0,0,0,0.1)';
    }
  }

  // Terapkan sedini mungkin untuk mengurangi kedipan layar
  if (isDark()) {
    applyTheme(true);
  }

  function injectToggleButton() {
    applyTheme(isDark());
    if (document.getElementById('siakadThemeToggleBtn')) return;

    var userNav = document.querySelector('ul.navbar-nav.user-nav');
    if (!userNav) return;

    var li = document.createElement('li');
    li.id = 'siakadThemeToggleItem';
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.id = 'siakadThemeToggleBtn';
    btn.className = 'siakad-theme-btn';
    btn.addEventListener('click', function () {
      var next = !isDark();
      try {
        localStorage.setItem(STORAGE_KEY, next ? '1' : '0');
      } catch (e) {}
      applyTheme(next);
    });

    li.appendChild(btn);
    userNav.insertBefore(li, userNav.firstChild);
    applyTheme(isDark());
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', injectToggleButton);
  } else {
    injectToggleButton();
  }
})();
