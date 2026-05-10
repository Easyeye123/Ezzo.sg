/* ============================================================
   EZZO.SG — Main JS
   ============================================================ */

document.documentElement.classList.add('js');
const SITE_ROOT_URL = new URL('../', document.currentScript?.src || window.location.href);
function siteAsset(path) {
  const value = String(path || '');
  if (/^https?:\/\//i.test(value) || value.startsWith('data:')) return value;
  return new URL(value.replace(/^\/+/, ''), SITE_ROOT_URL).pathname;
}

// ── Theme Toggle ────────────────────────────────────────────
(function () {
  const root = document.documentElement;
  let theme = matchMedia('(prefers-color-scheme:dark)').matches ? 'dark' : 'light';
  root.setAttribute('data-theme', theme);

  function updateToggle(btn, t) {
    if (!btn) return;
    btn.setAttribute('aria-label', 'Switch to ' + (t === 'dark' ? 'light' : 'dark') + ' mode');
    btn.innerHTML = t === 'dark'
      ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>'
      : '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';
  }

  document.querySelectorAll('[data-theme-toggle]').forEach(btn => {
    updateToggle(btn, theme);
    btn.addEventListener('click', () => {
      theme = theme === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', theme);
      document.querySelectorAll('[data-theme-toggle]').forEach(b => updateToggle(b, theme));
    });
  });
})();

// ── Sticky header with scroll hide ─────────────────────────
(function () {
  const header = document.querySelector('.site-header');
  if (!header) return;
  let lastY = 0;
  const THRESHOLD = 80;
  window.addEventListener('scroll', () => {
    const y = window.scrollY;
    if (y > 40) header.classList.add('site-header--scrolled');
    else header.classList.remove('site-header--scrolled');
    // Hide on scroll down, show on scroll up
    if (y > lastY && y > THRESHOLD) header.classList.add('site-header--hidden');
    else header.classList.remove('site-header--hidden');
    lastY = y;
  }, { passive: true });
})();

// ── Mobile hamburger ─────────────────────────────────────────
(function () {
  const btn = document.querySelector('.nav__hamburger');
  const links = document.querySelector('.nav__links');
  if (!btn || !links) return;
  btn.addEventListener('click', () => {
    const open = links.classList.toggle('nav__links--open');
    btn.setAttribute('aria-expanded', open);
  });
  // Close on outside click
  document.addEventListener('click', e => {
    if (!e.target.closest('.nav') && links.classList.contains('nav__links--open')) {
      links.classList.remove('nav__links--open');
    }
  });
  // Mobile dropdown toggle
  document.querySelectorAll('.nav__dropdown > a').forEach(a => {
    a.addEventListener('click', e => {
      if (window.innerWidth <= 900) {
        e.preventDefault();
        a.closest('.nav__dropdown').classList.toggle('open');
      }
    });
  });
})();

// ── Scroll reveal ─────────────────────────────────────────────
(function () {
  const els = document.querySelectorAll('.reveal');
  if (!els.length) return;
  const obs = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('reveal--visible');
        obs.unobserve(e.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
  els.forEach(el => obs.observe(el));
})();

// ── Contact form handler ──────────────────────────────────────
(function () {
  const form = document.getElementById('contact-form');
  if (!form) return;
  form.addEventListener('submit', e => {
    e.preventDefault();
    const btn = form.querySelector('[type="submit"]');
    btn.textContent = 'Message Sent!';
    btn.disabled = true;
    btn.style.background = 'var(--color-success)';
    setTimeout(() => {
      btn.textContent = 'Send Message';
      btn.disabled = false;
      btn.style.background = '';
      form.reset();
    }, 3500);
  });
})();

// ── Active nav link ────────────────────────────────────────────
(function () {
  const path = window.location.pathname.split('/').pop() || 'index.html';
  document.querySelectorAll('.nav__links a').forEach(a => {
    const href = a.getAttribute('href')?.split('/').pop() || 'index.html';
    if (href === path) a.setAttribute('aria-current', 'page');
  });
})();

// ── Projects: hydrate dynamic cards from /data/projects.json ─
// Optional. Renders an additional cards grid inside #projects-grid-dynamic
// if present. Public projects/index.html always works without JS.
(function () {
  const dyn = document.getElementById('projects-grid-dynamic');
  if (!dyn) return;
  fetch(siteAsset('data/projects.json'), { cache: 'no-store' })
    .then(r => r.ok ? r.json() : { projects: [] })
    .then(data => {
      const list = (data && Array.isArray(data.projects)) ? data.projects : [];
      // Skip the first hard-coded sample (bukit-timah) if it's already on the page statically.
      const seen = new Set([...document.querySelectorAll('[data-project-id]')].map(n => n.getAttribute('data-project-id')));
      list.forEach(p => {
        if (!p || !p.id || seen.has(p.id)) return;
        const a = document.createElement('a');
        a.className = 'project-card reveal';
        a.href = '#';
        a.setAttribute('data-project-id', p.id);
        a.setAttribute('data-tags', (p.category || '').toLowerCase());
        const img = document.createElement('img');
        img.className = 'project-card__image';
        img.loading = 'lazy';
        img.alt = (p.alt || p.title || '');
        img.src = (p.images && p.images[0] && p.images[0].url) ? siteAsset(p.images[0].url) : siteAsset('images/products/project-gallery-overview.jpg');
        a.appendChild(img);
        const body = document.createElement('div');
        body.className = 'project-card__body';
        body.innerHTML = `
          <div class="project-card__meta">
            ${p.category ? `<span class="tag">${escapeHTML(p.category)}</span>` : ''}
            ${p.location ? `<span class="project-card__location">${escapeHTML(p.location)}</span>` : ''}
          </div>
          <h2 class="project-card__title">${escapeHTML(p.title || '')}</h2>
          ${p.description ? `<p class="project-card__desc">${escapeHTML(p.description)}</p>` : ''}
        `;
        a.appendChild(body);
        dyn.appendChild(a);
      });
    })
    .catch(() => { /* graceful: leave static content */ });
})();

function escapeHTML(s){
  return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}
