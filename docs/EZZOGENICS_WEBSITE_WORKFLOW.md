# Ezzogenics Future Website Workflow README

This README records the website build actions completed and the standard rules to reuse for future Ezzogenics websites. Apply this checklist to new websites before sending source code to Claude, GitHub, or live deployment.

## Completed Website Build Actions

- **React language construct**: Use React as the default website language/framework construct for future Ezzogenics websites, with clean reusable components and static deployment output where possible.
- **Website source build**: Build the website as a clean, deployment-ready source package with static public pages suitable for cPanel-style hosting.
- **SEO enhancement**: Add page-by-page SEO titles, meta descriptions, canonical URLs, Open Graph tags, Twitter Card tags, sitemap, robots file, and JSON-LD where useful.
- **H1/H2 review**: Check every public page has exactly one visible H1 and a logical H2 structure.
- **Title/meta length review**: Check all title tags and meta descriptions are within target SEO ranges before final delivery.
- **Content enrichment**: Use supplied catalogues, documents, blogs, photos, and prior website material only where relevant to the target website.
- **Safe wording**: Avoid unsupported claims such as “best”, “cheapest”, guaranteed compliance, certified engineering, lifetime warranty, exact fire rating, or exact load capacity unless source documents prove them.
- **Photo replacement**: Use actual project or product photos where available. Avoid generic graphic placeholders for deployment-ready pages.
- **Project/gallery uploader**: Include a non-programmer portfolio uploader where the website needs regular project updates.
- **Blog upload support**: Prepare blog pages or blog structure so future articles can be added consistently.
- **Contact consistency**: Keep contact details and address unchanged unless the user gives new verified details.
- **Claude review package**: Export a clean source ZIP for Claude Code review.
- **GitHub push**: Push completed source code to a private GitHub repository when requested.

## Contact and Address Rule

Use the same Ezzogenics contact details unless the user explicitly provides an updated verified contact.

- **Company**: Ezzogenics / relevant website brand
- **Primary email**: david@ezzogenics.com
- **Optional email from source catalogues**: admin@ezzogenics.com
- **WhatsApp**: +65 9632 0750
- **WhatsApp link**: https://wa.me/6596320750
- **Address**: Bartley Biz Centre, Blk 15 Kaki Bukit Rd 4, #01-44, Singapore 417808

Do not change the contact block, form recipient, WhatsApp number, or address unless instructed.

## Standard Website Pages

For each new website, prepare a clean Phase 1 sitemap based on the actual source content. Typical pages include:

- **Home**: Brand positioning, main services/products, primary CTA, trust signals.
- **About**: Company positioning and relevant experience.
- **Services or Products hub**: Overview of the main categories.
- **Service/product detail pages**: One page per high-value SEO category.
- **Projects**: Actual project references or neutral project categories where confirmation is incomplete.
- **Gallery**: Real images only where possible.
- **Blog**: Blog hub plus approved article pages.
- **FAQ**: Common buyer questions with safe wording.
- **Contact**: Same Ezzogenics contact details and address.

Avoid duplicate indexable routes such as `/about` and `/about-us`, or `/contact` and `/contact-us`. Choose one canonical URL and keep it consistent.

## Project Gallery Loader / Uploader Rule

Where regular project updates are needed, include a non-programmer upload workflow.

Minimum requirements:

- **Admin path**: Use a private admin path such as `/portfolio-admin/`.
- **Security**: Admin password login, Google Authenticator TOTP, server-side sessions, CSRF protection, lockout after repeated failures, and no public navigation link.
- **Data file**: Store project entries in a simple JSON file such as `data/projects.json`.
- **Atomic writes**: Save JSON safely using atomic write logic.
- **Image validation**: Validate file type, size, and upload path.
- **Project fields**:
  - Project title
  - Location or category
  - Short description around 50 words
  - Alt text
  - Multiple project images
  - Optional service/product tags
- **Public rendering**: Public projects/gallery pages should read from the JSON data and show fallback content gracefully.
- **Documentation**: Include an admin README explaining login, upload steps, folder permissions, and backup rules.

Do not include the admin route in public sitemap, header navigation, or footer navigation.

## cPanel Admin, Authentication and Database Rule

For future Ezzogenics websites, build the admin system with cPanel compatibility as the default.

Minimum requirements:

- **Framework**: Public website should use React as the default source framework, while admin can use PHP for cPanel compatibility.
- **Admin password**: Use an admin password login. Do not hard-code the live password in the repository.
- **Google Authenticator**: Add TOTP two-factor authentication using Google Authenticator.
- **Sessions**: Use server-side PHP sessions. Protect session folders with `.htaccess`.
- **CSRF**: Add CSRF tokens for all admin write actions.
- **Lockout**: Add lockout protection after repeated failed logins.
- **No public exposure**: Do not list admin URLs in sitemap, navigation, footer links, or public page copy.
- **Runtime files**: Exclude admin runtime files from Git and release ZIPs, including session files, lockout files, generated admin secrets, upload logs, and local database caches.
- **Database location**: Database or master content storage should be designed to sync with Google Drive under `david@ezzogenics.com`.
- **Google Drive credentials**: Do not commit Google OAuth tokens, service account keys, `.env`, or credentials files to GitHub.
- **Fallback storage**: If Google Drive live database sync is not configured yet, use a local JSON database such as `data/projects.json` and document how to sync or migrate it to Google Drive.
- **Backup rule**: Admin data should be exportable as JSON for manual upload or backup to Google Drive.

For each website, confirm the practical Google Drive method during implementation:

- **Option A**: Google Drive stores the master JSON/CSV database file and cPanel admin reads/writes through an approved integration.
- **Option B**: cPanel admin writes local JSON and provides export/import files that are manually stored in Google Drive.
- **Option C**: A server-side Google Drive API integration is configured using credentials stored outside the repo.

Use Option B as the safe default when Drive API credentials are not yet configured.

## Blog Upload and Blog Structure Rule

For future websites, blogs should be added in a consistent SEO-friendly structure.

Minimum requirements:

- **Blog hub**: `/blog/`
- **Clean slugs**: Use short keyword-rich slugs, for example `/blog/topic-keyword-singapore/`.
- **One H1**: Each blog page must have exactly one H1.
- **H2 structure**: Use H2 sections for search-friendly topic coverage.
- **Internal links**: Link from related service/product pages to the blog and from blogs back to relevant service/product pages.
- **Metadata**: Each blog must have unique title, meta description, canonical, OG/Twitter tags, and BlogPosting JSON-LD where appropriate.
- **Images**: Use actual relevant photos where available. Use diagrams only when they explain technical content clearly.
- **Safe technical wording**: For standards, ratings, compliance, engineering, loading, fire, glass or material performance, use careful wording such as “subject to supplier specification”, “selected based on project requirements”, or “where required by the relevant consultant or authority”.

Do not publish filler blogs. Only publish articles that match the website’s target domain and services.

## Content Enrichment Rule

When documents, catalogues, PDFs, spreadsheets, or Drive folders are provided:

- **Contractor-company positioning**: Write for a contractor-based company, not a lifestyle brand. The content should sound practical, technical, grounded, and useful to property owners, consultants, facility managers, architects, developers, and commercial clients.
- **Technical authority**: Prioritise strong technical content, product specifications, material considerations, installation constraints, maintenance factors, climate suitability, safety considerations, and comparison tables.
- **Authoritative citations**: Where technical, regulatory, standards, safety, performance, or material claims are made, support them with authoritative citations where available. Use supplier documents, standards bodies, government agencies, industry references, or verified source documents. Do not cite weak marketing blogs for important technical claims.
- **Facts over claims**: Use verifiable facts more than unsubstantiated statements. Explain what a product or method does, when it is suitable, what the limitations are, and what must be checked during specification.
- **No flamboyant claims**: Avoid promotional language such as “best”, “number one”, “unbeatable”, “guaranteed”, “world-class”, “premium beyond compare”, or similar exaggerated claims unless the source documents prove it.
- **Review first**: Identify what is relevant to the target website.
- **Separate domains**: Do not mix content from unrelated websites unless the user approves it.
- **Extract keywords**: Pull technical and SEO keywords from the documents.
- **Rewrite for web**: Convert catalogue or technical text into readable, conversion-focused page copy.
- **Correct obvious typos**: Fix spelling, grammar, and formatting errors from source documents.
- **Preserve facts**: Do not invent certifications, warranties, project counts, or authority approvals.
- **Use actual images**: Prefer supplied product/project images instead of decorative graphics.

If source photos are not confirmed as completed Ezzogenics projects, label them neutrally as product references, catalogue imagery, or representative visuals.

## Contractor-Based Company Writing Rule

Every future website should tell the AI agent that it is writing for a contractor-based company.

Tone and content requirements:

- **Use practical contractor language**: Clear, direct, technically competent, and service-oriented.
- **Explain specifications**: Include materials, profiles, coatings, installation methods, product limitations, maintenance needs, and selection criteria where relevant.
- **Support authority**: Use citations or clearly identified source references for technical, compliance, standards, safety, structural, fire, acoustic, thermal, waterproofing, load, or material-performance statements.
- **Avoid overpromising**: Do not imply guaranteed authority approval, guaranteed performance, guaranteed lifespan, or guaranteed compliance unless supported by formal documents.
- **Use careful qualification**: Phrases such as “subject to site conditions”, “depending on supplier specification”, “to be confirmed by the relevant consultant”, “where required by authorities”, and “based on selected product system” should be used where appropriate.
- **Make buyer decisions easier**: Include comparison tables, checklists, FAQs, and “when to choose this” guidance.
- **Respect B2B and technical buyers**: The website should be credible to contractors, consultants, facility managers, architects, and commercial procurement teams, not only homeowners.

Citation guidance:

- **Preferred sources**: Government agencies, statutory boards, standards bodies, manufacturer/supplier datasheets, product catalogues, safety codes, engineering references, and official association guidance.
- **Use citations in documents**: When preparing markdown reports, Claude review packets, PDFs, or website content plans, include actual URLs for external citations.
- **Website citation placement**: For public website pages, citations can appear as “References”, “Technical notes”, “Source notes”, or inline links where the page style allows.
- **Do not over-cite simple marketing copy**: Use citations for technical credibility, not for every general sentence.

## SEO H1/H2 and Meta Checklist

Run this before final delivery for every public page.

### H1 Rules

- Exactly one visible H1 per page.
- H1 should describe the page topic clearly.
- H1 should include the main service/product keyword naturally where possible.
- Do not use multiple hero titles marked as H1.

### H2 Rules

- Every page should have at least one H2.
- H2s should cover service/product subtopics, buyer questions, specifications, process, FAQs, or project details.
- Use H3s below H2s only where the section needs further breakdown.

### Title Tag Rules

- Keep most title tags around 30 to 65 characters.
- Include primary keyword and brand where possible.
- Avoid duplicate title tags across pages.
- Avoid overlong titles that truncate in search results.

### Meta Description Rules

- Keep descriptions around 80 to 170 characters.
- Include the primary keyword naturally.
- Summarise the page benefit and topic clearly.
- Avoid keyword stuffing.
- Avoid unsupported claims.

### Social Meta Rules

Every page should include:

- `og:title`
- `og:description`
- `og:type`
- `og:url`
- `og:site_name`
- `og:image`
- `twitter:card`
- `twitter:title`
- `twitter:description`

Use `summary_large_image` for Twitter Card unless there is a specific reason not to.

### Canonical Rules

- Use the final target domain.
- Use one canonical URL per page.
- Do not allow duplicate indexable route versions.
- Ensure sitemap URLs match canonical URLs.

## Technical QA Checklist

Before delivering source code or pushing to GitHub:

- Run the site QA script, or manually check:
  - All HTML pages have one H1.
  - All pages have title and meta description.
  - Canonicals use the correct domain.
  - Sitemap uses the correct domain.
  - No `example.com`.
  - No placeholder image domains.
  - No unapproved generated/stock image references.
- Run PHP syntax checks where PHP exists.
- Run JSON validation for data files and JSON-LD.
- Confirm no `.env`, credentials, admin secrets, session files, lockout files, or upload logs are included in the source zip.
- Confirm admin routes are not in public navigation or sitemap.
- Rebuild the clean source ZIP after the final edits.

## GitHub and Claude Review Rule

When the user asks for Claude review or GitHub push:

- Build a clean source ZIP.
- Exclude `node_modules`, `dist` build artefacts where appropriate, `.git`, `.env`, credentials, admin runtime files, sessions, lockout files, logs, and uploaded temporary files.
- Push to a private GitHub repository if requested.
- Use the GitHub account/owner `Easyeye123` by default unless the user specifies another owner.
- Commit with a clear message that describes the release or fix.
- Share the GitHub repo link and the attached ZIP.

## Future Website Standard

For every future Ezzogenics website, treat this as the default completion standard:

1. Review source documents and images.
2. Build a clean sitemap.
3. Enrich content with relevant technical and SEO keywords.
4. Use actual photos where available.
5. Build deployment-ready source code using React as the default language/framework construct.
6. Produce static/cPanel-friendly output where possible, even when React is used for development.
7. Build cPanel-compatible admin where required, with admin password and Google Authenticator.
8. Design admin/database storage to sync with Google Drive under `david@ezzogenics.com`, using local JSON export/import as the safe default if live Drive API integration is not configured.
9. Add project/gallery uploader if updates are expected.
10. Add blog structure and approved blog posts.
11. Keep contact and address unchanged.
12. Run H1/H2/title/meta/canonical/social meta checks.
13. Run technical QA.
14. Export clean source ZIP.
15. Push to a private GitHub repo under `Easyeye123` when requested.
16. Prepare for Claude Code review.
