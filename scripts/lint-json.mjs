// EZZO.SG — JSON file syntax check.
// Validates every *.json under the project root (excluding node_modules).
import fs from 'node:fs';
import path from 'node:path';

const ROOT = path.resolve(process.cwd());
const SKIP = new Set(['node_modules', 'dist', '.git']);

let errors = 0;
let checked = 0;

function walk(dir) {
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    if (SKIP.has(entry.name)) continue;
    const full = path.join(dir, entry.name);
    if (entry.isDirectory()) walk(full);
    else if (entry.isFile() && entry.name.endsWith('.json')) {
      checked++;
      try {
        JSON.parse(fs.readFileSync(full, 'utf8'));
      } catch (e) {
        errors++;
        console.error(`✗ ${path.relative(ROOT, full)} — ${e.message}`);
      }
    }
  }
}

walk(ROOT);
console.log(`Checked ${checked} JSON files. ${errors} error${errors === 1 ? '' : 's'}.`);
process.exit(errors === 0 ? 0 : 1);
