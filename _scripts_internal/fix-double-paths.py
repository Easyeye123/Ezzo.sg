"""Fix double-prefixed paths and stale .html links produced by the first rewrite."""
import re
from pathlib import Path

ROOT = Path("/home/user/workspace/ezzo-site")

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

REPLACEMENTS = [
    # Wrong css references that included page parent
    (re.compile(r'href="/blog/css/'), 'href="/css/'),
    (re.compile(r'href="/projects/css/'), 'href="/css/'),
    (re.compile(r'href="/products/css/'), 'href="/css/'),
    (re.compile(r'href="/contact-us/css/'), 'href="/css/'),
    (re.compile(r'href="/about-us/css/'), 'href="/css/'),
    (re.compile(r'href="/faq/css/'), 'href="/css/'),
    (re.compile(r'href="/gallery/css/'), 'href="/css/'),
    (re.compile(r'src="/blog/js/'), 'src="/js/'),
    (re.compile(r'src="/projects/js/'), 'src="/js/'),
    (re.compile(r'src="/products/js/'), 'src="/js/'),
    (re.compile(r'src="/contact-us/js/'), 'src="/js/'),
    (re.compile(r'src="/about-us/js/'), 'src="/js/'),
    (re.compile(r'src="/faq/js/'), 'src="/js/'),
    (re.compile(r'src="/gallery/js/'), 'src="/js/'),
    # blog post links accidentally double-prefixed
    (re.compile(r'href="/blog/blog/([^"]+?)\.html"'), r'href="/blog/\1/"'),
    (re.compile(r'href="/projects/projects/([^"]+?)\.html"'), r'href="/projects/\1/"'),
    # any leftover .html on top-level pages
    (re.compile(r'href="/contact\.html"'), 'href="/contact-us/"'),
    (re.compile(r'href="/about\.html"'), 'href="/about-us/"'),
    (re.compile(r'href="/products\.html"'), 'href="/products/"'),
    (re.compile(r'href="/projects\.html"'), 'href="/projects/"'),
    (re.compile(r'href="/blog\.html"'), 'href="/blog/"'),
    # Fix old "/projects/contact.html" patterns
    (re.compile(r'href="/projects/contact\.html"'), 'href="/contact-us/"'),
    (re.compile(r'href="/blog/contact\.html"'), 'href="/contact-us/"'),
    (re.compile(r'href="/products/contact\.html"'), 'href="/contact-us/"'),
    # Home link that erroneously points to "/blog/" or "/projects/"
    # We can't blindly replace those; but if anchor text is "Home" we'd need DOM. Leave for now.
]


def process(p: Path) -> bool:
    text = p.read_text(encoding="utf-8")
    new = text
    for pattern, repl in REPLACEMENTS:
        new = pattern.sub(repl, new)
    if new != text:
        p.write_text(new, encoding="utf-8")
        return True
    return False


def main():
    n = 0
    for p in ROOT.rglob("*.html"):
        if ".git" in p.parts:
            continue
        if process(p):
            n += 1
    print(f"updated {n}")


if __name__ == "__main__":
    main()
