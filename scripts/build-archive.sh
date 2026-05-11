#!/usr/bin/env bash
# EZZO.SG — build a clean source zip for review/upload.
#
# Excludes: node_modules, dist, .git, .env, credentials, dev artefacts,
# uploaded user content, and admin runtime state.
set -euo pipefail

VERSION="${VERSION:-0.1.2}"
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT_DIR="${ROOT}/dist"
OUT="${OUT_DIR}/ezzo-site-v${VERSION}-source.zip"

mkdir -p "${OUT_DIR}"
rm -f "${OUT}"

cd "${ROOT}"

zip -r "${OUT}" . \
  -x 'node_modules/*' \
  -x 'dist/*' \
  -x '.git/*' \
  -x '*.zip' \
  -x '.env*' \
  -x '*credentials*' \
  -x 'portfolio-admin/config/admin.json' \
  -x 'portfolio-admin/config/lockout.json' \
  -x 'portfolio-admin/sessions/sess_*' \
  -x 'data/contact-fallback.log' \
  -x 'data/contact-rate.json' \
  -x 'images/projects/uploads/*' \
  -x '_scripts_internal/*' \
  -x '*.DS_Store' \
  -x '*.log'

echo
echo "Wrote: ${OUT}"
ls -la "${OUT}"
