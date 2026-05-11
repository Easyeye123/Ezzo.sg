# EZZO.SG — Per-Page SEO Checklist

Applied to every public HTML file. The `npm run qa` script enforces items
1–4 automatically; the rest are reviewed manually per page.

## On-page

1. **One visible `<h1>`** per page (no shadow `<h1>` in nav / footer).
2. **`<title>`** under 60 characters where possible, brand suffix `| EZZO.SG`
   or `EZZO.SG` only on home / about.
3. **`<meta name="description">`** under 160 characters, distinct per page,
   describes the page's purpose, includes a relevant keyword naturally.
4. **`<link rel="canonical">`** points to the canonical
   `https://www.ezzo.sg/<path>/` URL with trailing slash on directory pages.
5. **OG tags** — `og:title`, `og:description`, `og:type`, `og:url`,
   `og:image` (with a real image hosted on the site), `og:locale=en_SG`.
6. **Twitter Card** — `summary_large_image`, with title + description.
7. **JSON-LD** — at least one block per page. See "Schema by page type" below.
8. **Internal links** — every page links to the major hubs and a couple of
   contextual deep links (related products, related blog posts).

## Keywords (use naturally — never stuff)

- aluminium doors Singapore, aluminium windows Singapore
- system doors Singapore, system windows Singapore
- skylight Singapore, skylights Singapore
- insulated glass unit Singapore, IGU glass Singapore
- Low-E glass Singapore, thermal break aluminium frame Singapore
- premium aluminium interior doors Singapore
- sliding doors Singapore, casement windows Singapore, folding doors Singapore
- EZZO doors, Ezzogenics

## Schema by page type

| Page              | JSON-LD                                                                                |
| ----------------- | -------------------------------------------------------------------------------------- |
| Home              | `HomeAndConstructionBusiness` + `WebSite`                                              |
| About             | `AboutPage` + `LocalBusiness`                                                          |
| Products index    | `CollectionPage` + `BreadcrumbList`                                                    |
| Product detail    | `Product` (no fake price/review) + `BreadcrumbList`                                    |
| Projects index    | `CollectionPage` + `BreadcrumbList`                                                    |
| Project detail    | `CreativeWork` or `Article` + `BreadcrumbList`                                         |
| Gallery           | `CollectionPage` + `BreadcrumbList`                                                    |
| Blog index        | `Blog` + `BreadcrumbList`                                                              |
| Blog post         | `BlogPosting` + `BreadcrumbList`                                                       |
| FAQ               | `FAQPage` (mainEntity = list of Question)                                              |
| Contact           | `ContactPage` + `LocalBusiness`                                                        |

## Sitemap & robots

- `sitemap.xml` lists only the 21 canonical public URLs above.
- `robots.txt` allows `/`, disallows `/portfolio-admin/`, `/admin/`, `/data/`,
  `/_scripts_internal/`. Sitemap line points to
  `https://www.ezzo.sg/sitemap.xml`.

## Anti-spam content rules

- No "best / cheapest / lifetime / certified / guaranteed compliance" claims.
- All performance attributes use **soft phrasing**:
  *"designed to support"*, *"specified to project requirements"*,
  *"subject to product selection and site conditions"*,
  *"where required by consultant / supplier specification"*.
- Project counts and ratings only quoted when the source confirms the number.

## Contractor / supplier tone rules (v0.1.2)

EZZO.SG is the supplier brand of a construction-solutions company. Copy must
read like a technical product datasheet, not like luxury-developer marketing.
Do not use the following phrases or their near-synonyms anywhere on the site:

- **Unsupported superlatives** — *superior, world-class, best-in-class,
  unmatched, unparalleled, leading provider, no.1, number one*.
- **Luxury-developer adjectives** — *exquisite, breathtaking, stunning,
  magnificent, spectacular, luxurious, elegant, sophisticated, discerning,
  pristine, flawless, timeless, bespoke, curated, artisan, crafted to
  perfection, masterpiece, pinnacle, epitome*.
- **Marketing-action verbs without a concrete result** — *transform your home,
  redefine, reimagine, elevate your space, effortless / effortlessly* (use
  "low operating force", "cleaned from inside the building", etc., instead).
- **Hard performance claims without qualification** — never write *"best
  acoustic performance"*, *"guaranteed water-tightness"*, *"certified thermal
  break"* without qualifying with *"subject to product selection and site
  conditions"* / *"where required by consultant specification"* /
  *"per supplier datasheet"*.

Acceptable factual uses of restricted words (do **not** flag these):

- *"Best suited for"*, *"best for"*, *"best paired with"* — adjective + noun.
- *"premium"* used only as a product positioning tier (e.g. *"Premium —
  Large West-Facing"* tier label, *"premium aluminium doors"* product
  category), never as a self-praising adjective.
- *"Designed for Light, Built for Living"* — established brand tagline.
- *"craft"* in compound technical nouns (*"aircraft"*, *"craft beer"* — not
  used on this site, but the substring may appear in factual words; check
  whole-word matches before editing).

## Deliberately NOT in the site

- `example.com`, `readdy.ai`, `placehold.co` URLs.
- `.env`, credential files, vendor secrets.
- Any developer review-bundle content (it is internal QA only).
