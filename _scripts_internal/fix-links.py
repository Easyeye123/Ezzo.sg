"""Rewrite internal links across all HTML files for the new folder-based pretty-URL structure.

Changes:
  - /index.html (root) keeps absolute root-style links (href="/..." preferred)
  - All pages move from <slug>.html to <slug>/index.html
  - Asset includes (css/, js/) become root-relative "/css/..." style
  - Cross-page links become root-relative "/about-us/", "/products/windows/" etc.
  - Drop .html from links, point at canonical pretty URLs.
"""
import os
import re
from pathlib import Path

ROOT = Path("/home/user/workspace/ezzo-site")

# Map old href values -> new pretty URL
URL_MAP = {
    "index.html": "/",
    "products.html": "/products/",
    "doors.html": "/products/doors/",
    "windows.html": "/products/windows/",
    "skylights.html": "/products/skylights/",
    "interior-doors.html": "/products/interior-doors/",
    "projects.html": "/projects/",
    "blog.html": "/blog/",
    "contact.html": "/contact-us/",
    "about.html": "/about-us/",
}

# Blog post slug -> pretty URL
BLOG_SLUGS = [
    "what-is-an-insulated-glass-unit",
    "low-e-glass-vs-standard-glass-singapore",
    "thermal-break-aluminium-frames-singapore",
    "sound-insulation-insulated-glass-units-singapore",
    "importance-of-insulated-glass-units-singapore-homes",
    "glass-types-aluminium-sliding-doors-windows-singapore",
    "choosing-igu-configuration-sliding-doors-windows",
]

PROJECT_SLUGS = ["bukit-timah-bungalow-windows-doors"]

ATTR_RE = re.compile(r'(href|src)="([^"#?]+)([#?][^"]*)?"')


def rewrite_url(url: str, page_dir: Path) -> str:
    """Rewrite a single URL to the canonical pretty version."""
    if not url or url.startswith(("http://", "https://", "//", "mailto:", "tel:", "javascript:", "data:", "/")):
        return url

    # Strip leading ./ and ../ chains and re-resolve relative to project root
    # Resolve target path relative to page_dir
    try:
        target = (page_dir / url).resolve()
    except Exception:
        return url

    try:
        rel = target.relative_to(ROOT)
    except ValueError:
        return url
    rel_posix = rel.as_posix()

    # Asset paths: keep root-relative
    if rel_posix.startswith(("css/", "js/", "images/", "data/", "admin/")):
        return "/" + rel_posix

    # Map old top-level page filenames to pretty paths
    base = rel_posix
    if base in URL_MAP:
        return URL_MAP[base]

    # Blog post: blog/<slug>.html or blog/<slug>/index.html or just <slug>.html within /blog
    m = re.match(r"^blog/([^/]+?)(?:\.html|/index\.html|/)?$", base)
    if m:
        slug = m.group(1)
        if slug in BLOG_SLUGS:
            return f"/blog/{slug}/"
        if slug == "index" or slug == "" or slug == "blog":
            return "/blog/"
    if base == "blog/index.html":
        return "/blog/"

    # Project
    m = re.match(r"^projects/([^/]+?)(?:\.html|/index\.html|/)?$", base)
    if m and m.group(1) in PROJECT_SLUGS:
        return f"/projects/{m.group(1)}/"
    if base == "projects/index.html":
        return "/projects/"

    # Generic <folder>/index.html -> /<folder>/
    if rel_posix.endswith("/index.html"):
        return "/" + rel_posix[: -len("index.html")]

    # Fallback
    return "/" + rel_posix


def process_file(p: Path):
    text = p.read_text(encoding="utf-8")
    page_dir = p.parent

    def repl(m):
        attr, url, frag = m.group(1), m.group(2), m.group(3) or ""
        new = rewrite_url(url, page_dir)
        return f'{attr}="{new}{frag}"'

    new_text = ATTR_RE.sub(repl, text)
    if new_text != text:
        p.write_text(new_text, encoding="utf-8")
        return True
    return False


def main():
    changed = 0
    for p in ROOT.rglob("*.html"):
        if ".git" in p.parts:
            continue
        if process_file(p):
            changed += 1
            print("updated", p.relative_to(ROOT))
    print(f"\nDone. {changed} files updated.")


if __name__ == "__main__":
    main()
