# EZZO.SG — Releases

## v0.1.1 — SEO polish

**Date:** May 2026
**Domain:** https://www.ezzo.sg

### What's in this release

- Tightened four page titles over 60 characters (blog index, contact-us, FAQ,
  IGU-configuration blog post) without losing primary keywords.
- Tightened three meta descriptions over 160 characters (contact-us,
  thermal-break blog post, premium aluminium doors).
- Added missing `og:image` and `og:locale` tags (and matching Twitter Card
  metadata) on `/projects/`, `/projects/bukit-timah-bungalow-windows-doors/`,
  `/contact-us/`, `/blog/`, and
  `/blog/sound-insulation-insulated-glass-units-singapore/`.
- Aligned `/products/skylights/` `og:title` with its `<title>`.
- Assigned product-specific Open Graph images to product pages
  (`/products/`, `/products/windows/`, `/products/skylights/`,
  `/products/interior-doors/`, `/products/premium-aluminium-doors/`),
  using existing imagery only.
- Bumped source archive references from `v0.1.0` to `v0.1.1`.

### Source archive

`dist/ezzo-site-v0.1.1-source.zip` — clean source for review.

## v0.1.0 — initial production candidate

**Date:** May 2025
**Domain:** https://www.ezzo.sg

### What's in this release

- 21 public pages: home, about, products (windows, doors, skylights, interior
  doors, premium aluminium doors), products index, projects index + 1 case
  study, gallery, blog index + 7 articles, FAQ, contact-us.
- Per-page SEO: unique title / meta description / canonical / OG / Twitter,
  JSON-LD (Organization, LocalBusiness, WebSite, BreadcrumbList, CollectionPage,
  Product, BlogPosting, FAQPage, ContactPage).
- `sitemap.xml` and `robots.txt` for `https://www.ezzo.sg`.
- PHP `contact.php` endpoint with honeypot, validation and rate-limit.
- `/portfolio-admin/` — passcode + Google Authenticator (TOTP), CSRF, lockout,
  atomic JSON writes, image upload validation.
- `data/projects.json` with one verified Bukit Timah case study.
- Local dev preview via Vite (no build step required for production).
- QA scripts: `lint:json`, `qa`, `lint:php`.

### Known follow-ups

- Replace the unsigned Google Maps iframe URL on `/contact-us/` with a signed
  Maps Embed API URL.
- Configure cPanel mailbox / SPF / DKIM so `contact.php` can deliver.
- Add additional verified project case studies via `/portfolio-admin/`.
- (Optional) Replace Google Charts QR endpoint in `setup.php` with a
  self-hosted QR library.

### Source archive

`dist/ezzo-site-v0.1.0-source.zip` — clean source for review.
