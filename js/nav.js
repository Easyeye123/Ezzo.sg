/* ============================================================
   EZZO.SG — Shared Nav / Footer Injection
   Pretty-URL routing, root-relative links.
   ============================================================ */

const SITE_ROOT_PATH = new URL('../', document.currentScript?.src || window.location.href).pathname;
function sitePath(path) {
  return SITE_ROOT_PATH + String(path || '').replace(/^\/+/, '');
}

const NAV_HTML = `
<header class="site-header" role="banner">
  <div class="container">
    <nav class="nav" role="navigation" aria-label="Main navigation">
      <a href="/" class="nav__logo" aria-label="EZZO.SG Home — Aluminium Doors and Windows Singapore">
        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" aria-hidden="true" role="img">
          <title>EZZO.SG aluminium frame mark</title>
          <rect x="0.5" y="0.5" width="39" height="39" rx="3" fill="#0f1714" stroke="#c08d4a" stroke-width="1"/>
          <rect x="7" y="6" width="26" height="28" fill="none" stroke="#c08d4a" stroke-width="1.6"/>
          <line x1="20" y1="6" x2="20" y2="34" stroke="#c08d4a" stroke-width="1.2"/>
          <line x1="7" y1="20" x2="33" y2="20" stroke="#c08d4a" stroke-width="0.9" stroke-opacity="0.85"/>
          <rect x="10" y="9" width="7.5" height="22" fill="rgba(192,141,74,0.12)"/>
          <line x1="17.5" y1="9" x2="17.5" y2="31" stroke="#c08d4a" stroke-width="0.5" stroke-opacity="0.6"/>
        </svg>
        <div>
          <div class="nav__logo-text">EZZO<span style="color:var(--color-accent)">.</span>SG</div>
          <div class="nav__logo-sub">Aluminium Doors &amp; Windows</div>
        </div>
      </a>

      <ul class="nav__links" role="list">
        <li><a href="/">Home</a></li>
        <li class="nav__dropdown">
          <a href="/products/" aria-haspopup="true">Products ▾</a>
          <ul class="nav__dropdown-menu" role="list" aria-label="Products submenu">
            <li><a href="/products/">All Products</a></li>
            <li><a href="/products/doors/">System Doors</a></li>
            <li><a href="/products/windows/">System Windows</a></li>
            <li><a href="/products/skylights/">Skylights</a></li>
            <li><a href="/products/interior-doors/">Interior Doors</a></li>
            <li><a href="/products/premium-aluminium-doors/">Premium Aluminium Doors</a></li>
          </ul>
        </li>
        <li class="nav__dropdown">
          <a href="/catalogues/" aria-haspopup="true">Catalogues ▾</a>
          <ul class="nav__dropdown-menu" role="list" aria-label="Catalogues submenu">
            <li><a href="/catalogues/">All Catalogues</a></li>
            <li><a href="/catalogues/aluminium-doors-windows/">Aluminium Doors &amp; Windows</a></li>
            <li><a href="/catalogues/premium-aluminium-doors/">Premium Door</a></li>
            <li><a href="/catalogues/sunshade/">Sunshade Systems</a></li>
            <li><a href="/catalogues/gates/">Aluminium Gates</a></li>
          </ul>
        </li>
        <li><a href="/projects/">Projects</a></li>
        <li><a href="/gallery/">Gallery</a></li>
        <li><a href="/blog/">Blog</a></li>
        <li><a href="/about-us/">About</a></li>
        <li><a href="/faq/">FAQ</a></li>
        <li><a href="/contact-us/">Contact</a></li>
      </ul>

      <div class="nav__actions">
        <button class="theme-toggle" data-theme-toggle aria-label="Toggle dark mode">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
        <a href="/contact-us/" class="btn btn--accent">Get a Quote</a>
        <button class="nav__hamburger" aria-expanded="false" aria-label="Open menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </nav>
  </div>
</header>
`;

const FOOTER_HTML = `
<footer class="site-footer" role="contentinfo">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="footer-brand__logo">EZZO<span style="color:var(--color-accent)">.</span>SG</div>
        <p class="footer-brand__tagline">"Designed for Light, Built for Living"</p>
        <div class="footer-brand__contact">
          <p>Bartley Biz Centre<br>
          Blk 15 Kaki Bukit Rd 4, #01-44<br>
          Singapore 417808</p>
          <p style="margin-top:1rem">
            <strong>David</strong> · <a href="tel:+6596320750">+65 9632 0750</a> · <a href="https://wa.me/6596320750" target="_blank" rel="noopener">WhatsApp</a><br>
            <strong>Lee</strong> · <a href="tel:+6580229877">+65 8022 9877</a><br>
            <strong>Office</strong> · <a href="tel:+6569683098">+65 6968 3098</a>
          </p>
          <p style="margin-top:0.5rem">
            <a href="mailto:admin@ezzogenics.com">admin@ezzogenics.com</a><br>
            <a href="mailto:david@ezzogenics.com">david@ezzogenics.com</a>
          </p>
          <p style="margin-top:0.5rem; font-size:var(--text-xs); color:var(--color-text-faint)">
            A brand under Ezzogenics Construction Solutions
          </p>
        </div>
      </div>

      <div>
        <h3 class="footer-col__title">Products</h3>
        <ul class="footer-col__links" role="list">
          <li><a href="/products/doors/">System Doors</a></li>
          <li><a href="/products/windows/">System Windows</a></li>
          <li><a href="/products/skylights/">Skylights</a></li>
          <li><a href="/products/interior-doors/">Interior Doors</a></li>
          <li><a href="/products/premium-aluminium-doors/">Premium Aluminium Doors</a></li>
        </ul>
      </div>

      <div>
        <h3 class="footer-col__title">Company</h3>
        <ul class="footer-col__links" role="list">
          <li><a href="/about-us/">About EZZO.SG</a></li>
          <li><a href="/projects/">Projects</a></li>
          <li><a href="/gallery/">Gallery</a></li>
          <li><a href="/blog/">Blog &amp; Insights</a></li>
          <li><a href="/contact-us/">Contact Us</a></li>
        </ul>
      </div>

      <div>
        <h3 class="footer-col__title">Catalogues</h3>
        <ul class="footer-col__links" role="list">
          <li><a href="/catalogues/">All Catalogues</a></li>
          <li><a href="/catalogues/aluminium-doors-windows/">Aluminium Doors &amp; Windows</a></li>
          <li><a href="/catalogues/premium-aluminium-doors/">Premium Door</a></li>
          <li><a href="/catalogues/sunshade/">Sunshade Systems</a></li>
          <li><a href="/catalogues/gates/">Aluminium Gates</a></li>
        </ul>
      </div>

      <div>
        <h3 class="footer-col__title">Resources</h3>
        <ul class="footer-col__links" role="list">
          <li><a href="/blog/what-is-an-insulated-glass-unit/">What is an IGU</a></li>
          <li><a href="/blog/low-e-glass-vs-standard-glass-singapore/">Low-E Glass Singapore</a></li>
          <li><a href="/blog/thermal-break-aluminium-frames-singapore/">Thermal Break Frames</a></li>
          <li><a href="/faq/">Frequently Asked Questions</a></li>
          <li><a href="/sitemap.xml">Sitemap</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>© 2026 EZZO.SG — Ezzogenics Construction Solutions. All rights reserved.</p>
      <p>
        <a href="https://www.ezzo.sg" style="color:var(--color-text-faint)">ezzo.sg</a> ·
        <a href="https://www.ezzogenics.com" style="color:var(--color-text-faint)">ezzogenics.com</a>
      </p>
    </div>
  </div>
</footer>
`;

document.addEventListener('DOMContentLoaded', () => {
  const navPlaceholder = document.getElementById('nav-placeholder');
  if (navPlaceholder) navPlaceholder.innerHTML = NAV_HTML;

  const footerPlaceholder = document.getElementById('footer-placeholder');
  if (footerPlaceholder) footerPlaceholder.innerHTML = FOOTER_HTML;

  document.querySelectorAll('.site-header a[href^="/"], .site-footer a[href^="/"]').forEach((a) => {
    a.setAttribute('href', sitePath(a.getAttribute('href')));
  });

  document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const root = document.documentElement;
      const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      btn.innerHTML = next === 'dark'
        ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>'
        : '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';
    });
  });

  // Mark active nav item
  const here = location.pathname.replace(/\/+$/, '/') || '/';
  document.querySelectorAll('.nav__links a').forEach((a) => {
    const href = a.getAttribute('href');
    if (href === here || (href !== '/' && here.startsWith(href))) {
      a.setAttribute('aria-current', 'page');
    }
  });
});
