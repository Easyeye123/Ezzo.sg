import { defineConfig } from 'vite';
import path from 'node:path';
import fs from 'node:fs';

/**
 * EZZO.SG — minimal Vite configuration for **local development preview**.
 *
 * The deploy target is the project root, served as static HTML/CSS/JS by
 * Apache/cPanel. Vite is used here ONLY for local preview with a fallback
 * router that resolves pretty URLs (e.g. /products/) to their index.html.
 *
 * This config does NOT compile the public site — there is no React app to
 * bundle. `npm run build` is a no-op.
 */
function prettyUrlFallback() {
  return {
    name: 'ezzo-pretty-url-fallback',
    configureServer(server) {
      server.middlewares.use((req, res, next) => {
        if (!req.url || req.method !== 'GET') return next();
        // strip query
        const [pathname] = req.url.split('?');
        // already a file with extension? let it through
        if (/\.[a-zA-Z0-9]{1,5}$/.test(pathname)) return next();
        // root request
        if (pathname === '/') {
          req.url = '/index.html' + (req.url.includes('?') ? '?' + req.url.split('?')[1] : '');
          return next();
        }
        const trimmed = pathname.endsWith('/') ? pathname : pathname + '/';
        const candidate = path.join(process.cwd(), trimmed, 'index.html');
        if (fs.existsSync(candidate)) {
          req.url = trimmed + 'index.html';
        }
        next();
      });
    },
  };
}

export default defineConfig({
  root: '.',
  publicDir: false,
  server: {
    port: 5173,
    host: true,
    fs: { strict: false },
  },
  preview: {
    port: 5173,
  },
  plugins: [prettyUrlFallback()],
});
