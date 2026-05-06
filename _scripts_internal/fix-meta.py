"""Update canonical/OG URLs to https://www.ezzo.sg and pretty URLs (no .html).
Also normalize relative blog.css and any leftover relative links in <head>.
"""
import re
from pathlib import Path

ROOT = Path("/home/user/workspace/ezzo-site")

CANON_RE = re.compile(r'(<link[^>]+rel="canonical"[^>]+href=")([^"]+)(")')
OG_URL_RE = re.compile(r'(<meta[^>]+property="og:url"[^>]+content=")([^"]+)(")')
OG_IMG_RE = re.compile(r'(<meta[^>]+property="og:image"[^>]+content=")([^"]+)(")')
TW_IMG_RE = re.compile(r'(<meta[^>]+name="twitter:image"[^>]+content=")([^"]+)(")')

# Map page paths (relative to ROOT) -> canonical URL on www.ezzo.sg
def canonical_for(p: Path) -> str:
    rel = p.relative_to(ROOT).as_posix()
    if rel == "index.html":
        return "https://www.ezzo.sg/"
    # folder/index.html -> /folder/
    if rel.endswith("/index.html"):
        return "https://www.ezzo.sg/" + rel[: -len("index.html")]
    return "https://www.ezzo.sg/" + rel


def fix_url(url: str) -> str:
    # ezzo.sg -> www.ezzo.sg
    url = re.sub(r'^https?://(www\.)?ezzo\.sg', 'https://www.ezzo.sg', url)
    # Strip .html
    if url.endswith(".html"):
        # but only for content pages, not for og:image
        if "/images/" not in url:
            url = url[: -len(".html")] + "/"
            url = url.replace("/index/", "/")
    return url


def process(p: Path):
    text = p.read_text(encoding="utf-8")
    canon = canonical_for(p)

    def set_canon(m):
        return f'{m.group(1)}{canon}{m.group(3)}'

    text2 = CANON_RE.sub(set_canon, text)

    def set_og(m):
        return f'{m.group(1)}{canon}{m.group(3)}'

    text2 = OG_URL_RE.sub(set_og, text2)

    # Fix og:image / twitter:image: ensure absolute https://www.ezzo.sg/...
    def fix_img(m):
        url = m.group(2)
        url = re.sub(r'^https?://(www\.)?ezzo\.sg', 'https://www.ezzo.sg', url)
        return f'{m.group(1)}{url}{m.group(3)}'
    text2 = OG_IMG_RE.sub(fix_img, text2)
    text2 = TW_IMG_RE.sub(fix_img, text2)

    # Fix any blog.css relative path that's now wrong (blog post pages now nested deeper)
    # blog post pages live at /blog/<slug>/index.html - blog.css still at /blog/blog.css
    if "/blog/" in p.as_posix() and p.name == "index.html" and p.parent.name != "blog":
        text2 = text2.replace('href="blog.css"', 'href="/blog/blog.css"')

    if text2 != text:
        p.write_text(text2, encoding="utf-8")
        return True
    return False


def main():
    n = 0
    for p in ROOT.rglob("*.html"):
        if ".git" in p.parts:
            continue
        if process(p):
            n += 1
    print(f"updated {n} files")


if __name__ == "__main__":
    main()
