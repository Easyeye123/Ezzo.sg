<?php
/**
 * One-time setup: choose username + passcode, generate TOTP secret, scan QR with
 * Google Authenticator, confirm a code, save config/admin.json.
 *
 * After config/admin.json exists, this page returns a 404-ish message and stops.
 */
declare(strict_types=1);
require_once __DIR__ . '/lib/util.php';
require_once __DIR__ . '/lib/totp.php';

pa_start_session();

$cfgPath = pa_config_path();
if (is_file($cfgPath)) {
    http_response_code(403);
    echo 'Setup already completed. Edit config/admin.json or remove it via SSH/cPanel to re-run.';
    exit;
}

pa_ensure_dir(dirname($cfgPath));

$step = (int)($_POST['step'] ?? $_GET['step'] ?? 1);
$err = '';

if ($step === 2 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!pa_csrf_check($_POST['csrf'] ?? '')) {
        $err = 'Session expired. Reload.';
        $step = 1;
    } else {
        $user = trim((string)($_POST['user'] ?? ''));
        $passcode = (string)($_POST['passcode'] ?? '');
        $passcode2 = (string)($_POST['passcode2'] ?? '');
        if (!preg_match('/^[a-zA-Z0-9_.-]{3,32}$/', $user)) $err = 'Username must be 3-32 chars: letters, digits, _ . -';
        elseif (strlen($passcode) < 12) $err = 'Passcode must be at least 12 characters.';
        elseif ($passcode !== $passcode2) $err = 'Passcodes do not match.';
        if (!$err) {
            $secret = TOTP::generateSecret(20);
            $_SESSION['setup_user'] = $user;
            $_SESSION['setup_passhash'] = password_hash($passcode, PASSWORD_DEFAULT);
            $_SESSION['setup_secret'] = $secret;
        } else {
            $step = 1;
        }
    }
}

if ($step === 3 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!pa_csrf_check($_POST['csrf'] ?? '')) {
        $err = 'Session expired. Reload.';
        $step = 2;
    } else {
        $totp = (string)($_POST['totp'] ?? '');
        if (empty($_SESSION['setup_secret']) || !TOTP::verify($_SESSION['setup_secret'], $totp)) {
            $err = 'Code did not verify. Make sure your phone time is correct and try again.';
            $step = 2;
        } else {
            $cfg = [
                'user' => $_SESSION['setup_user'],
                'passcode_hash' => $_SESSION['setup_passhash'],
                'totp_secret' => $_SESSION['setup_secret'],
                'created' => date('c'),
            ];
            if (!pa_write_json($cfgPath, $cfg)) {
                $err = 'Failed to write config. Check directory permissions on portfolio-admin/config.';
                $step = 2;
            } else {
                @chmod($cfgPath, 0600);
                unset($_SESSION['setup_user'], $_SESSION['setup_passhash'], $_SESSION['setup_secret']);
                header('Location: /portfolio-admin/index.php');
                exit;
            }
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
<title>Set up Portfolio Admin — EZZO.SG</title>
<link rel="stylesheet" href="/portfolio-admin/views/admin.css">
</head>
<body>
<main class="auth-shell">
  <div class="auth-card">
    <h1>First-run setup</h1>
    <p class="auth-sub">Create your admin credentials and pair Google Authenticator.</p>
    <?php if ($err): ?><div class="alert alert--error"><?= h($err) ?></div><?php endif; ?>

    <?php if ($step === 1): ?>
      <form method="POST" autocomplete="off" novalidate>
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <input type="hidden" name="step" value="2">
        <label>Username
          <input type="text" name="user" required pattern="[a-zA-Z0-9_.\-]{3,32}">
        </label>
        <label>Passcode (min 12 chars)
          <input type="password" name="passcode" required minlength="12">
        </label>
        <label>Confirm passcode
          <input type="password" name="passcode2" required minlength="12">
        </label>
        <button type="submit">Continue</button>
      </form>
    <?php elseif ($step === 2 && !empty($_SESSION['setup_secret'])):
        $secret = $_SESSION['setup_secret'];
        $uri = TOTP::otpauthUri($secret, $_SESSION['setup_user'], 'EZZO.SG Portfolio Admin');
        $qrUrl = 'https://chart.googleapis.com/chart?cht=qr&chs=220x220&chl=' . rawurlencode($uri); ?>
      <h2>Pair Google Authenticator</h2>
      <p>Scan this QR with Google Authenticator (or Authy / 1Password / Microsoft Authenticator).</p>
      <p>If the QR fails to load (offline), enter the secret manually.</p>
      <p><img src="<?= h($qrUrl) ?>" alt="TOTP QR" width="220" height="220"></p>
      <p><strong>Secret:</strong> <code><?= h($secret) ?></code></p>
      <form method="POST" autocomplete="off" novalidate>
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <input type="hidden" name="step" value="3">
        <label>Verify with the 6-digit code from your authenticator
          <input type="text" name="totp" required pattern="\d{6}" inputmode="numeric" autocomplete="one-time-code">
        </label>
        <button type="submit">Verify &amp; finish setup</button>
      </form>
    <?php else: ?>
      <p><a href="/portfolio-admin/setup.php">Restart setup</a></p>
    <?php endif; ?>
  </div>
</main>
</body>
</html>
