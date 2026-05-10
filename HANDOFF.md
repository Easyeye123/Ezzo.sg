# EZZO.SG — Handoff & Claude Review

This handoff is intended for code review (Claude or human).

## Summary

EZZO.SG is the new public website for the EZZO premium aluminium doors / windows /
skylights brand under Ezzogenics. It replaces the previous static `ezzo-website`
folder with:

- modern URL paths (`/products/windows/`, `/blog/<slug>/` …),
- explicit per-page SEO (title, meta description, canonical, OG/Twitter, JSON-LD),
- a sitemap covering only the public canonical URLs,
- a non-programmer admin backend at `/portfolio-admin/` (PHP + Google
  Authenticator + atomic JSON writes),
- a cPanel-friendly contact endpoint at `/contact.php`,
- safe, non-overclaiming copy throughout.

The deploy artefact is the **project root**, served by Apache/cPanel as static
HTML/CSS/JS plus two PHP entry points (`contact.php` and `portfolio-admin/`).

## Source map

| Public URL                                             | File                                                                       |
| ------------------------------------------------------ | -------------------------------------------------------------------------- |
| `/`                                                    | `index.html`                                                               |
| `/about-us/`                                           | `about-us/index.html`                                                      |
| `/products/`                                           | `products/index.html`                                                      |
| `/products/windows/`                                   | `products/windows/index.html`                                              |
| `/products/doors/`                                     | `products/doors/index.html`                                                |
| `/products/skylights/`                                 | `products/skylights/index.html`                                            |
| `/products/interior-doors/`                            | `products/interior-doors/index.html`                                       |
| `/products/premium-aluminium-doors/`                   | `products/premium-aluminium-doors/index.html`                              |
| `/projects/`                                           | `projects/index.html` (+ static featured card; dyn cards from `data/`)     |
| `/projects/bukit-timah-bungalow-windows-doors/`        | `projects/bukit-timah-bungalow-windows-doors/index.html`                   |
| `/gallery/`                                            | `gallery/index.html`                                                       |
| `/blog/` + 7 blog posts                                | `blog/index.html` + `blog/<slug>/index.html`                               |
| `/faq/`                                                | `faq/index.html` (FAQPage JSON-LD)                                         |
| `/contact-us/`                                         | `contact-us/index.html` → POSTs to `/contact.php`                          |
| Sitemap / robots                                       | `sitemap.xml`, `robots.txt`                                                |
| Admin (NOT in sitemap)                                 | `portfolio-admin/index.php`, `setup.php`, `dashboard.php`                  |
| Admin libs                                             | `portfolio-admin/lib/util.php`, `lib/totp.php`, `views/admin.css`          |
| Project data                                           | `data/projects.json` (atomic writes)                                       |
| Image uploads                                          | `images/projects/uploads/`                                                 |

## Design decisions

- **Art direction** — premium architectural: dark navy/near-black surface
  (`#0e2340 → #0a1828`), warm gold accent (`#b08a4a`), linen/stone neutrals,
  Cormorant Garamond display + Switzer body + DM Sans support. Token files in
  `css/tokens.css` and `css/theme.css`.
- **Typography** — exactly one visible `<h1>` per page; logical H2/H3 outline.
- **Imagery** — only locally-hosted product / project images that were sourced
  from the prior Ezzogenics catalogue and the Bukit Timah project shoot. No
  remote placeholders, no `example.com`, no `readdy.ai`, no stock-photo claims.
- **Pretty URLs** — every page is a directory with an `index.html`.
- **Static + PHP** — no build step. Apache serves HTML directly; `contact.php`
  and `portfolio-admin/*.php` are the only PHP touch-points.

## Content / safety rules applied

- Singapore "aluminium" spelling sitewide; product model names left as-is.
- No "best / cheapest / certified / guaranteed compliance / lifetime warranty"
  claims. Performance described as *"designed to support …"*, *"specified to
  project requirements"*, *"subject to product selection and site conditions"*.
- The previously hard-coded "100+ projects completed" / "Sales: Lee Mangin"
  claims have been replaced — we only assert what the catalogue and the user
  confirmed.
- Primary contact: David / `david@ezzogenics.com`, WhatsApp **+65 9632 0750**.
  Bartley Biz Centre is the main address. The MacPherson / `6968 3098` number is
  shown as the workshop office number — not a separate showroom claim.

## SEO

- Each page has unique `<title>`, `<meta name="description">`, canonical to
  `https://www.ezzo.sg/...` (with trailing slash on directory URLs), OG +
  Twitter cards, and at least one JSON-LD block.
- JSON-LD types used: `HomeAndConstructionBusiness`, `LocalBusiness`,
  `WebSite`, `BreadcrumbList`, `CollectionPage`, `Product`, `BlogPosting`,
  `FAQPage`, `ContactPage`, `AboutPage`.
- `sitemap.xml` lists 21 canonical URLs. `robots.txt` disallows
  `/portfolio-admin/`, `/admin/`, `/data/`, and `/_scripts_internal/`.

## Portfolio Admin (security posture)

- Passcode (≥12 chars, hashed with `password_hash`) + TOTP (RFC 6238).
- Per-IP **lockout**: 5 failed sign-ins → 15-minute cooldown.
- CSRF token on every form.
- Sessions stored under `portfolio-admin/sessions/`, cookie `Secure` over HTTPS,
  `HttpOnly`, `SameSite=Strict`, `session.use_strict_mode=1`.
- Atomic JSON writes (temp file + `rename`) to `data/projects.json`.
- Image upload validated by `getimagesize` against allow-list
  (`image/jpeg|png|webp`), size ≤ 8 MB, slugified filename, mode 0644.
- `.htaccess` in `portfolio-admin/config/` and `portfolio-admin/sessions/`
  denies direct web access.

## QA results

```
$ npm run lint:json   # all OK
$ npm run qa          # all HTML pages: one h1, title, description, canonical
$ npm run lint:php    # syntax OK on every *.php
```

See `SEO_CHECKLIST.md` for the manual checklist that was applied per page.

## Workflow SOP applied

This site is delivered against the Ezzogenics future-website SOP at
`docs/EZZOGENICS_WEBSITE_WORKFLOW.md`. Highlights applied:

- Contractor-based-company tone — practical, technical, factual; written for
  homeowners, consultants, facility managers, architects, developers, and
  commercial clients.
- No flamboyant claims. "Performance Guarantees" → "Performance Attributes",
  "Quality Guarantee" → "Material & Build Quality", "transform" / "superior"
  / "finest" replaced with qualified wording ("designed to", "specified to
  project requirements", "subject to product selection and site conditions",
  "where required by consultant/supplier specification").
- Authoritative citation list at `docs/TECHNICAL_REFERENCES.md` covering
  BCA / SCDF / NEA / URA / JTC, SS / ISO / EN / ASTM standards, plus
  supplier datasheets for the PA66 thermal break, 6063-T5 alloy and IGU
  build-up. Inline external URLs are added only where confirmed; the rest
  remain in the technical reference notes file.
- Imagery: home category cards, home blog cards, blog hub thumbnails, and
  the previous "coming soon" project placeholders now use real photos from
  `images/products/` and `images/projects/bukit-timah/`. Technical
  cross-section diagrams (IGU, thermal-break) are kept inside long-form
  blog articles where they explain a concept.
- Project placeholders for unbuilt Orchard / Holland-Road projects have
  been removed and replaced with neutral "Reference Category" cards
  pointing to the products pages, so the site does not imply projects
  that have not been confirmed.
- Admin storage stays local in `data/projects.json` (SOP Option B) until
  a server-side Google Drive integration is configured outside the repo.
  Google OAuth tokens, service-account keys, `.env` and credentials are
  never committed.

## Caveats

- `contact.php` uses PHP `mail()`. Some cPanel hosts reject mail unless the
  `From:` matches a real mailbox. Edit `FROM_EMAIL` in `contact.php` to a real
  cPanel mailbox if the production server requires it.
- The Google Maps embed in `/contact-us/` uses an unsigned iframe URL — replace
  with a real signed Maps Embed API URL on go-live.
- The admin uses a Google Charts QR for the TOTP enrolment URL. If that
  endpoint is removed, switch to a self-hosted QR library; the secret can also
  be entered manually in any authenticator app.
- The site supports a single project case study (Bukit Timah). New cases should
  be added through the admin so they land in `data/projects.json` and appear on
  `/projects/` automatically.
