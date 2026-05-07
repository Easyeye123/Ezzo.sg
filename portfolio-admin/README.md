# EZZO.SG Portfolio Admin

Self-contained PHP backend for managing the public **Projects** portfolio without
touching code. Lives under `/portfolio-admin/`. Public site reads from
`/data/projects.json`.

## What it does

- Single-user authentication: **passcode** + **Google Authenticator (TOTP)**.
- Per-IP **lockout** after 5 failed sign-ins (15-minute cooldown).
- Server-side **sessions** (stored under `/portfolio-admin/sessions/`).
- **CSRF tokens** on every form.
- **Atomic JSON writes** (temp file + rename) to `/data/projects.json`.
- Image upload validation: real-image check, **JPG / PNG / WEBP**, max 8 MB.
- CRUD UI for portfolio cards: title, location, category, ~50-word description,
  default alt text, multiple images.
- Hidden from the public: `robots.txt` disallows `/portfolio-admin/`, the admin
  is **not** listed in the public sitemap or navigation.

## Files

```
portfolio-admin/
  index.php          ← Sign-in screen
  setup.php          ← First-run setup (passcode + TOTP pairing)
  dashboard.php      ← Project list / create / edit / delete
  lib/
    util.php         ← Sessions, CSRF, atomic JSON, image validation, lockout
    totp.php         ← RFC 6238 TOTP, no external dependencies
  views/
    admin.css        ← Admin styles
  config/            ← admin.json (created at first run, mode 0600)
  sessions/          ← PHP session files (deny via web)
  uploads/           ← Reserved (live uploads land in /images/projects/uploads/)
```

## First-run setup

1. Upload the `ezzo-site/` folder to your cPanel `public_html/`.
2. Make sure these directories exist and are writable by PHP:
   - `portfolio-admin/config/` (mode **0750** is fine)
   - `portfolio-admin/sessions/` (mode **0750**)
   - `data/` (mode **0755**)
   - `images/projects/uploads/` (mode **0755**)
3. Visit `https://www.ezzo.sg/portfolio-admin/`.
   You will be redirected to `setup.php`.
4. Choose a username (3–32 chars) and a passcode (≥ 12 chars).
5. Pair Google Authenticator (or Authy / 1Password) by scanning the QR code.
6. Enter the 6-digit code to confirm. `config/admin.json` is created with mode
   `0600`. Setup will refuse to run again until you delete that file via SSH /
   cPanel File Manager.

## Day-to-day

1. `https://www.ezzo.sg/portfolio-admin/`
2. Sign in with **username + passcode + 6-digit TOTP**.
3. Add or edit projects on the dashboard.
4. Save → `/data/projects.json` is rewritten atomically.
5. Public `/projects/` page reads from `/data/projects.json` on next load.

## Hardening recommendations

- Place an `.htaccess` (Apache/cPanel) in:
  - `portfolio-admin/sessions/` → `Require all denied`
  - `portfolio-admin/config/`   → `Require all denied`
- Enforce HTTPS on the whole domain (cPanel SSL → Force HTTPS).
- Restrict the admin path to your office IP if cPanel allows it.

## Recovery

Lost TOTP device? SSH or use cPanel File Manager and **delete**
`portfolio-admin/config/admin.json`. Visit `/portfolio-admin/setup.php` to
re-run setup.
