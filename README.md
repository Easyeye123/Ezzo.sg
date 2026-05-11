# EZZO.SG — Source

**Brand:** EZZO.SG / EZZODOORS — premium aluminium doors, windows and skylights for
Singapore. A brand under Ezzogenics Construction Solutions.
**Tagline:** *Designed for Light, Built for Living.*
**Production domain:** `https://www.ezzo.sg`

This repository ships a **production-ready static site** that deploys directly to
cPanel `public_html/`. There is no Node build step for the public site. PHP powers
the optional contact endpoint and the portfolio admin only.

---

## What's inside

```
ezzo-site/
├─ index.html, sitemap.xml, robots.txt, contact.php
├─ css/         tokens, base, components, theme
├─ js/          shared nav/footer + main behaviour
├─ images/      products/, projects/  (incl. /projects/uploads/ for admin output)
├─ data/        projects.json (single source of truth for portfolio cards)
├─ about-us/, products/, projects/, gallery/, blog/, faq/, contact-us/
│              + every leaf page is a folder with index.html (pretty URLs)
├─ portfolio-admin/   PHP backend with passcode + Google Authenticator (TOTP)
├─ scripts/    build-archive.sh, qa.mjs, lint-json.mjs
├─ package.json, vite.config.mjs   (local dev preview only)
├─ HANDOFF.md, RELEASE.md, SEO_CHECKLIST.md
```

## Local development

The public site is plain HTML and works without any tooling. For convenience:

```bash
npm install         # installs vite as the only dev dependency
npm run dev         # http://localhost:5173 — pretty-URL fallback included
```

Vite is **only** used as a static dev server. There is no compile/build step
for the public site; `npm run build` is a deliberate no-op.

## Deploy to cPanel

1. Build the source zip:
   ```bash
   bash scripts/build-archive.sh
   # → dist/ezzo-site-v0.1.1-source.zip
   ```
2. Upload the zip via cPanel File Manager into `public_html/`, **Extract**.
3. Make sure these directories are writable by the PHP process:
   - `data/`                              (mode 0755)
   - `images/projects/uploads/`           (mode 0755)
   - `portfolio-admin/config/`            (mode 0750)
   - `portfolio-admin/sessions/`          (mode 0750)
4. Visit `https://www.ezzo.sg/portfolio-admin/` to run **first-run setup**
   (passcode + Google Authenticator). See `portfolio-admin/README.md`.
5. Test the contact form. If your cPanel mailer doesn't accept the default
   `From:` of `no-reply@ezzo.sg`, edit `contact.php` to use a real cPanel
   mailbox.

## QA

```bash
npm run lint:json   # validate every *.json
npm run qa          # one <h1>, title, meta description, canonical, sitemap, no example.com
npm run lint:php    # php -l on every *.php
```

## Content rules in this site

- "aluminium" Singapore spelling everywhere except product model names that the
  catalogue spells with US "aluminum".
- No unsupported "best/cheapest/guaranteed/certified/lifetime" claims.
- Performance attributes are framed as *"designed to support"*, *"selected based
  on project requirements"*, *"subject to product selection and site conditions"*,
  *"where required by consultant/supplier specification"*.
- Singapore primary address: **Bartley Biz Centre, Blk 15 Kaki Bukit Rd 4, #01-44,
  Singapore 417808**. Showroom phone (`6968 3098`) labelled as Office.
- Primary contact: `david@ezzogenics.com`, WhatsApp **+65 9632 0750**
  (`https://wa.me/6596320750`).
- Admin is **never** in the public sitemap or main nav.

## Workflow SOP & technical references

- `docs/EZZOGENICS_WEBSITE_WORKFLOW.md` — Ezzogenics future-website workflow
  README (the SOP this site is built against). Use this for every new
  Ezzogenics website: React default, contractor-company tone, cPanel admin
  with TOTP, photo-first imagery, careful technical wording, SEO H1/H2 +
  meta + canonical + social meta checklist, source-zip rules, GitHub push
  rules.
- `docs/TECHNICAL_REFERENCES.md` — Source list for technical, regulatory,
  standards, safety, and material claims used on the public site. Includes
  BCA, SCDF, NEA, URA, JTC, SS / ISO / EN / ASTM, plus supplier datasheets
  (PA66 thermal break, 6063-T5 alloy, IGU build-up). URLs marked `TODO`
  must be confirmed before they are added inline.

## Admin database / Google Drive note

Per the Ezzogenics future-website SOP, admin/master content storage should
sync with Google Drive under `david@ezzogenics.com`. EZZO.SG ships in
**Option B** mode — local JSON storage at `data/projects.json` with
admin-side export/import — because the live Drive API integration is not
configured in this repository. Do **not** commit Google OAuth tokens,
service-account keys, `.env`, or credentials files to GitHub. Backups of
`data/projects.json` and `images/projects/uploads/` should be uploaded
manually to the Drive `david@ezzogenics.com` account until a server-side
Drive API integration (Option C) is provisioned outside the repo.

## Versions

See `RELEASE.md` for a changelog.
