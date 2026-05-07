// EZZO.SG — basic site QA.
// Walks every public *.html, ensures: <title>, meta description, canonical,
// exactly one <h1>, no example.com / readdy.ai / .env leaks, and every URL in
// sitemap.xml resolves to a file.
import fs from 'node:fs';
import path from 'node:path';

const ROOT = path.resolve(process.cwd());
const SKIP = new Set(['node_modules', 'dist', '.git', 'portfolio-admin', '_scripts_internal']);

const PAGES = [];
function walk(dir) {
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    if (SKIP.has(entry.name)) continue;
    const full = path.join(dir, entry.name);
    if (entry.isDirectory()) walk(full);
    else if (entry.isFile() && entry.name.endsWith('.html')) PAGES.push(full);
  }
}
walk(ROOT);

let warnings = 0;
let errors = 0;
const warn = (msg) => { warnings++; console.warn('⚠  ' + msg); };
const err  = (msg) => { errors++;   console.error('✗  ' + msg); };
const ok   = (msg) => { console.log('✓  ' + msg); };

for (const f of PAGES.sort()) {
  const rel = path.relative(ROOT, f);
  const html = fs.readFileSync(f, 'utf8');

  // exactly one <h1>
  const h1Count = (html.match(/<h1[\s>]/gi) || []).length;
  if (h1Count !== 1) err(`${rel}: ${h1Count} <h1> tags (expected 1)`);

  // <title>
  if (!/<title>[^<]+<\/title>/i.test(html)) err(`${rel}: missing or empty <title>`);
  // description meta
  if (!/<meta\s+name=["']description["']\s+content=["'][^"']+["']/i.test(html))
    err(`${rel}: missing meta description`);
  // canonical
  if (!/<link\s+rel=["']canonical["']\s+href=["']https:\/\/www\.ezzo\.sg\/[^"']*["']/i.test(html))
    err(`${rel}: canonical missing or wrong domain`);

  // forbidden tokens
  const forbidden = ['example.com', 'readdy.ai', 'localhost:3000', 'TODO:', 'FIXME:'];
  for (const t of forbidden) {
    if (html.includes(t)) err(`${rel}: contains forbidden token "${t}"`);
  }
}

// sitemap.xml URLs
const smPath = path.join(ROOT, 'sitemap.xml');
if (fs.existsSync(smPath)) {
  const sm = fs.readFileSync(smPath, 'utf8');
  const urls = [...sm.matchAll(/<loc>https:\/\/www\.ezzo\.sg(\/[^<]*)<\/loc>/g)].map(m => m[1]);
  for (const u of urls) {
    const candidate = u.endsWith('/') ? path.join(ROOT, u, 'index.html') : path.join(ROOT, u);
    if (!fs.existsSync(candidate)) err(`sitemap URL ${u} → not found at ${path.relative(ROOT, candidate)}`);
  }
  ok(`sitemap.xml — ${urls.length} URLs checked`);
} else {
  err('sitemap.xml not found');
}

// robots.txt
const rt = path.join(ROOT, 'robots.txt');
if (fs.existsSync(rt)) {
  const txt = fs.readFileSync(rt, 'utf8');
  if (!/Disallow:\s*\/portfolio-admin\//.test(txt)) warn('robots.txt does not Disallow /portfolio-admin/');
  if (!/Sitemap:\s*https:\/\/www\.ezzo\.sg\/sitemap\.xml/.test(txt)) warn('robots.txt missing Sitemap line');
  ok('robots.txt — ok');
} else {
  err('robots.txt not found');
}

// secret leaks
const SCAN = ['.env', '.env.local', '.env.production', 'credentials.json'];
for (const s of SCAN) {
  if (fs.existsSync(path.join(ROOT, s))) err(`${s} should not be present in the source`);
}

console.log('\n' + (errors ? '✗ ' + errors + ' error(s)' : '✓ no errors')
  + (warnings ? `, ${warnings} warning(s)` : '')
  + ` — ${PAGES.length} HTML pages.`);
process.exit(errors === 0 ? 0 : 1);
