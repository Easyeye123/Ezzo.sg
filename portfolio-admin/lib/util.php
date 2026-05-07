<?php
declare(strict_types=1);

/**
 * Common helpers: paths, atomic JSON, CSRF, lockout, image validation.
 */

// Resolve paths relative to portfolio-admin/
function pa_root(): string { return realpath(__DIR__ . '/..') ?: (__DIR__ . '/..'); }
function pa_site_root(): string { return realpath(__DIR__ . '/../..') ?: (__DIR__ . '/../..'); }
function pa_config_path(): string { return pa_root() . '/config/admin.json'; }
function pa_projects_path(): string { return pa_site_root() . '/data/projects.json'; }
function pa_uploads_dir(): string { return pa_site_root() . '/images/projects/uploads'; }
function pa_uploads_url_prefix(): string { return '/images/projects/uploads/'; }
function pa_lockout_path(): string { return pa_root() . '/config/lockout.json'; }

function pa_ensure_dir(string $dir): void {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

/** Read JSON file or return $default. */
function pa_read_json(string $path, $default = []) {
    if (!is_file($path)) return $default;
    $raw = @file_get_contents($path);
    if ($raw === false || $raw === '') return $default;
    $j = json_decode($raw, true);
    return $j === null ? $default : $j;
}

/** Atomic JSON write — temp file + rename. */
function pa_write_json(string $path, $data): bool {
    pa_ensure_dir(dirname($path));
    $tmp = $path . '.tmp.' . bin2hex(random_bytes(4));
    $payload = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($payload === false) return false;
    if (file_put_contents($tmp, $payload, LOCK_EX) === false) return false;
    @chmod($tmp, 0644);
    return @rename($tmp, $path);
}

/** Start a hardened session under portfolio-admin/sessions. */
function pa_start_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $sessDir = pa_root() . '/sessions';
    pa_ensure_dir($sessDir);
    session_save_path($sessDir);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Strict');
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        ini_set('session.cookie_secure', '1');
    }
    session_name('PA_SID');
    session_start();
}

/** CSRF helpers. */
function pa_csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function pa_csrf_check(?string $token): bool {
    return isset($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

/** Auth check. */
function pa_is_authed(): bool {
    return !empty($_SESSION['authed']) && !empty($_SESSION['user']);
}
function pa_require_auth(): void {
    pa_start_session();
    if (!pa_is_authed()) {
        header('Location: /portfolio-admin/index.php');
        exit;
    }
}

/** Lockout (per-IP). */
function pa_lockout_check(): array {
    $data = pa_read_json(pa_lockout_path(), []);
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $rec = $data[$ip] ?? ['attempts' => 0, 'until' => 0];
    if (!empty($rec['until']) && $rec['until'] > time()) {
        return ['locked' => true, 'until' => (int)$rec['until']];
    }
    return ['locked' => false, 'attempts' => (int)($rec['attempts'] ?? 0)];
}
function pa_lockout_register_failure(): void {
    $data = pa_read_json(pa_lockout_path(), []);
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $rec = $data[$ip] ?? ['attempts' => 0, 'until' => 0];
    $rec['attempts'] = (int)($rec['attempts'] ?? 0) + 1;
    if ($rec['attempts'] >= 5) {
        $rec['until'] = time() + 900; // 15 min
        $rec['attempts'] = 0;
    }
    $data[$ip] = $rec;
    pa_write_json(pa_lockout_path(), $data);
}
function pa_lockout_clear(): void {
    $data = pa_read_json(pa_lockout_path(), []);
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    unset($data[$ip]);
    pa_write_json(pa_lockout_path(), $data);
}

/** Image validation: jpg/png/webp, max 8 MB, real image content. */
function pa_validate_image(array $file): array {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return [false, 'Upload error code ' . ($file['error'] ?? 'n/a')];
    }
    $size = (int)($file['size'] ?? 0);
    if ($size <= 0 || $size > 8 * 1024 * 1024) return [false, 'File size invalid (max 8 MB)'];
    $tmp = $file['tmp_name'] ?? '';
    if (!is_uploaded_file($tmp)) return [false, 'Not an uploaded file'];
    $info = @getimagesize($tmp);
    if (!$info) return [false, 'Not a valid image'];
    $mime = $info['mime'];
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) return [false, 'Only JPG/PNG/WEBP allowed'];
    return [true, $allowed[$mime]];
}

/** Save an uploaded image to /images/projects/uploads, returns public URL. */
function pa_save_uploaded_image(array $file, string $slug): array {
    [$ok, $extOrErr] = pa_validate_image($file);
    if (!$ok) return [false, $extOrErr, ''];
    pa_ensure_dir(pa_uploads_dir());
    $name = $slug . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.' . $extOrErr;
    $dest = pa_uploads_dir() . '/' . $name;
    if (!@move_uploaded_file($file['tmp_name'], $dest)) {
        return [false, 'Failed to move uploaded file', ''];
    }
    @chmod($dest, 0644);
    return [true, '', pa_uploads_url_prefix() . $name];
}

/** Slugify a title. */
function pa_slugify(string $s): string {
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9]+/i', '-', $s);
    $s = preg_replace('/^-+|-+$/', '', $s);
    if ($s === '') $s = 'project-' . substr(bin2hex(random_bytes(2)), 0, 4);
    return $s;
}

/** Word count helper. */
function pa_words(string $s): int {
    return str_word_count(trim(strip_tags($s)));
}

/** Escape for HTML. */
function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
