<?php
/**
 * EZZO.SG — Contact form endpoint (cPanel-friendly).
 *
 * Validates input, applies a simple honeypot + rate-limit, and sends an email
 * via PHP's mail(). If mail() is not available, falls back to writing the
 * submission to /data/contact-fallback.log so it isn't lost — and shows the
 * user a graceful message asking them to email us directly.
 *
 * The form HTML lives at /contact-us/. The form action="/contact.php".
 */
declare(strict_types=1);

const TO_EMAIL    = 'david@ezzogenics.com';
const TO_EMAIL_CC = 'admin@ezzogenics.com';
const FROM_EMAIL  = 'no-reply@ezzo.sg';      // change to a real cPanel mailbox if needed
const SITE_NAME   = 'EZZO.SG';

function back_with(string $status, string $msg = ''): void {
    // Don't allow caches or upstreams to retain the redirect (esp. ?status=ok).
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    $url = '/contact-us/?status=' . rawurlencode($status);
    if ($msg !== '') $url .= '&msg=' . rawurlencode($msg);
    header('Location: ' . $url);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    back_with('error', 'Invalid request method');
}

// ---- Honeypot ------------------------------------------------------------
if (!empty($_POST['company_url'] ?? '')) {
    // Bot — pretend it worked, drop the request silently.
    back_with('ok');
}

// ---- Required fields -----------------------------------------------------
$name    = trim((string)($_POST['name'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$phone   = trim((string)($_POST['phone'] ?? ''));
$company = trim((string)($_POST['company'] ?? ''));
$type    = trim((string)($_POST['project_type'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

if ($name === '' || mb_strlen($name) > 120) back_with('error', 'Name is required.');
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) back_with('error', 'A valid email is required.');
if ($message === '' || mb_strlen($message) < 5) back_with('error', 'Please include a short message.');
if (mb_strlen($message) > 5000) back_with('error', 'Message is too long.');

// ---- Rate-limit (per IP) -------------------------------------------------
$rateFile = __DIR__ . '/data/contact-rate.json';
@mkdir(dirname($rateFile), 0755, true);
$rate = is_file($rateFile) ? (json_decode((string)file_get_contents($rateFile), true) ?: []) : [];
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$now = time();
$rec = $rate[$ip] ?? ['count' => 0, 'first' => $now];
if ($now - (int)$rec['first'] > 3600) { $rec = ['count' => 0, 'first' => $now]; }
$rec['count']++;
$rate[$ip] = $rec;
@file_put_contents($rateFile, json_encode($rate));
if ($rec['count'] > 8) {
    back_with('error', 'Too many submissions, please try again later or email us directly.');
}

// ---- Compose email -------------------------------------------------------
// Strip any CR/LF from values that go into mail headers — defends against
// header-injection attacks (Bcc smuggling, Subject splitting, etc.).
$nameHeader  = preg_replace('/[\r\n]+/', ' ', $name);
$emailHeader = preg_replace('/[\r\n]+/', '', $email);

$subject = '[' . SITE_NAME . '] Enquiry from ' . $nameHeader;
$bodyLines = [
    'New enquiry submitted from www.ezzo.sg',
    str_repeat('-', 40),
    'Name:         ' . $name,
    'Email:        ' . $email,
    'Phone:        ' . $phone,
    'Company:      ' . $company,
    'Project type: ' . $type,
    'IP:           ' . $ip,
    'Time:         ' . date('c'),
    str_repeat('-', 40),
    'Message:',
    $message,
];
$body = implode("\r\n", $bodyLines);

$headers = [];
$headers[] = 'From: ' . SITE_NAME . ' <' . FROM_EMAIL . '>';
$headers[] = 'Reply-To: ' . $nameHeader . ' <' . $emailHeader . '>';
$headers[] = 'Cc: ' . TO_EMAIL_CC;
$headers[] = 'X-Mailer: PHP/' . phpversion();
$headers[] = 'Content-Type: text/plain; charset=UTF-8';

$mailOk = false;
if (function_exists('mail')) {
    $mailOk = @mail(TO_EMAIL, $subject, $body, implode("\r\n", $headers));
}

if (!$mailOk) {
    // Fallback: persist to a local log so the submission isn't lost.
    $log = __DIR__ . '/data/contact-fallback.log';
    @file_put_contents($log, $body . "\n\n=====\n\n", FILE_APPEND | LOCK_EX);
    back_with('error', 'We could not send the email automatically. Please email david@ezzogenics.com.');
}

back_with('ok');
