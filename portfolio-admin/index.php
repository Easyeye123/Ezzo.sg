<?php
/**
 * EZZO.SG Portfolio Admin — Login (passcode + Google Authenticator TOTP).
 *
 * First run: if config/admin.json does not exist, redirect to setup.php.
 */
declare(strict_types=1);
require_once __DIR__ . '/lib/util.php';
require_once __DIR__ . '/lib/totp.php';

pa_start_session();

if (pa_is_authed()) {
    header('Location: /portfolio-admin/dashboard.php');
    exit;
}

$cfgPath = pa_config_path();
if (!is_file($cfgPath)) {
    header('Location: /portfolio-admin/setup.php');
    exit;
}

$lock = pa_lockout_check();
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($lock['locked']) {
        $err = 'Account locked. Try again after ' . date('Y-m-d H:i:s', $lock['until']) . '.';
    } elseif (!pa_csrf_check($_POST['csrf'] ?? '')) {
        $err = 'Session expired. Reload the page.';
    } else {
        $cfg = pa_read_json($cfgPath, []);
        $user = trim((string)($_POST['user'] ?? ''));
        $passcode = (string)($_POST['passcode'] ?? '');
        $totp = (string)($_POST['totp'] ?? '');

        $ok = true;
        if ($user === '' || !isset($cfg['user']) || !hash_equals((string)$cfg['user'], $user)) $ok = false;
        if (!isset($cfg['passcode_hash']) || !password_verify($passcode, (string)$cfg['passcode_hash'])) $ok = false;
        if (!isset($cfg['totp_secret']) || !TOTP::verify((string)$cfg['totp_secret'], $totp)) $ok = false;

        if ($ok) {
            session_regenerate_id(true);
            $_SESSION['authed'] = true;
            $_SESSION['user'] = $user;
            $_SESSION['login_time'] = time();
            unset($_SESSION['csrf']);
            pa_lockout_clear();
            header('Location: /portfolio-admin/dashboard.php');
            exit;
        } else {
            pa_lockout_register_failure();
            $err = 'Invalid credentials.';
        }
    }
}

$csrf = pa_csrf_token();
?><!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow">
<title>Portfolio Admin — EZZO.SG</title>
<link rel="stylesheet" href="/portfolio-admin/views/admin.css">
</head>
<body>
<main class="auth-shell">
  <div class="auth-card">
    <h1>EZZO.SG Portfolio Admin</h1>
    <p class="auth-sub">Sign in with your passcode and Google Authenticator code.</p>
    <?php if ($lock['locked']): ?>
      <div class="alert alert--error">Locked. Try again after <?= h(date('Y-m-d H:i:s', $lock['until'])) ?>.</div>
    <?php elseif ($err): ?>
      <div class="alert alert--error"><?= h($err) ?></div>
    <?php endif; ?>
    <form method="POST" autocomplete="off" novalidate>
      <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
      <label>Username
        <input type="text" name="user" required autocomplete="username" autofocus>
      </label>
      <label>Passcode
        <input type="password" name="passcode" required autocomplete="current-password">
      </label>
      <label>Authenticator Code
        <input type="text" name="totp" required pattern="\d{6}" inputmode="numeric" autocomplete="one-time-code" placeholder="6-digit code">
      </label>
      <button type="submit">Sign in</button>
    </form>
    <p class="auth-foot">After 5 failed attempts, this IP is locked for 15 minutes.</p>
  </div>
</main>
</body>
</html>
