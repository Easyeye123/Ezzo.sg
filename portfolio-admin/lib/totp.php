<?php
/**
 * Minimal TOTP (RFC 6238) implementation for Google Authenticator.
 * No external dependencies. PHP 7.4+.
 */
declare(strict_types=1);

class TOTP {
    /** Decode a base32 secret to raw binary. */
    public static function base32Decode(string $b32): string {
        $b32 = strtoupper(preg_replace('/[^A-Z2-7]/i', '', $b32));
        if ($b32 === '') return '';
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $out = '';
        $buf = 0; $bits = 0;
        for ($i = 0, $n = strlen($b32); $i < $n; $i++) {
            $v = strpos($alphabet, $b32[$i]);
            if ($v === false) continue;
            $buf = ($buf << 5) | $v;
            $bits += 5;
            if ($bits >= 8) {
                $bits -= 8;
                $out .= chr(($buf >> $bits) & 0xff);
            }
        }
        return $out;
    }

    /** Encode raw bytes as base32 (no padding). */
    public static function base32Encode(string $bin): string {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        if ($bin === '') return '';
        $out = '';
        $buf = 0; $bits = 0;
        for ($i = 0, $n = strlen($bin); $i < $n; $i++) {
            $buf = ($buf << 8) | ord($bin[$i]);
            $bits += 8;
            while ($bits >= 5) {
                $bits -= 5;
                $out .= $alphabet[($buf >> $bits) & 0x1f];
            }
        }
        if ($bits > 0) {
            $out .= $alphabet[($buf << (5 - $bits)) & 0x1f];
        }
        return $out;
    }

    /** Generate a fresh 20-byte secret encoded as base32. */
    public static function generateSecret(int $bytes = 20): string {
        return self::base32Encode(random_bytes($bytes));
    }

    /** Compute a 6-digit TOTP code for the given step. */
    public static function code(string $secretB32, ?int $time = null, int $period = 30, int $digits = 6): string {
        if ($time === null) $time = time();
        $counter = (int) floor($time / $period);
        $bin = self::base32Decode($secretB32);
        // 8-byte big-endian counter
        $msg = pack('N*', 0, $counter);
        $hash = hash_hmac('sha1', $msg, $bin, true);
        $offset = ord($hash[strlen($hash) - 1]) & 0x0f;
        $truncated = ((ord($hash[$offset]) & 0x7f) << 24)
                   | ((ord($hash[$offset + 1]) & 0xff) << 16)
                   | ((ord($hash[$offset + 2]) & 0xff) << 8)
                   | (ord($hash[$offset + 3]) & 0xff);
        $code = $truncated % (10 ** $digits);
        return str_pad((string)$code, $digits, '0', STR_PAD_LEFT);
    }

    /** Verify a user-entered code with ±1 step tolerance (~30s clock skew). */
    public static function verify(string $secretB32, string $userCode, int $window = 1, int $period = 30): bool {
        $userCode = preg_replace('/\s+/', '', $userCode);
        if (!preg_match('/^\d{6}$/', $userCode)) return false;
        $now = time();
        for ($i = -$window; $i <= $window; $i++) {
            if (hash_equals(self::code($secretB32, $now + $i * $period, $period), $userCode)) {
                return true;
            }
        }
        return false;
    }

    /** Build an otpauth:// URI for use with Google Authenticator / Authy. */
    public static function otpauthUri(string $secretB32, string $label, string $issuer): string {
        $params = http_build_query([
            'secret' => $secretB32,
            'issuer' => $issuer,
            'algorithm' => 'SHA1',
            'digits' => 6,
            'period' => 30,
        ]);
        return 'otpauth://totp/' . rawurlencode($issuer) . ':' . rawurlencode($label) . '?' . $params;
    }
}
