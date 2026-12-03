<?php
namespace App\Services;
/** RFC 6238 TOTP (SHA-1, 6 digits, 30s) – compatible with Google Authenticator, Authy, 1Password. */
class Totp {
    private const A = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    public static function secret(int $len = 16): string {
        $s = ''; for ($i = 0; $i < $len; $i++) $s .= self::A[random_int(0, 31)]; return $s;
    }
    private static function decode(string $b32): string {
        $bits = '';
        foreach (str_split(strtoupper($b32)) as $c) { $p = strpos(self::A, $c); if ($p !== false) $bits .= str_pad(decbin($p), 5, '0', STR_PAD_LEFT); }
        $out = ''; foreach (str_split($bits, 8) as $byte) if (strlen($byte) === 8) $out .= chr(bindec($byte));
        return $out;
    }
    public static function code(string $secret, ?int $ts = null): string {
        $counter = intdiv($ts ?? time(), 30);
        $h = hash_hmac('sha1', pack('N2', 0, $counter), self::decode($secret), true);
        $o = ord($h[19]) & 15;
        $n = ((ord($h[$o]) & 0x7f) << 24) | ((ord($h[$o + 1]) & 0xff) << 16) | ((ord($h[$o + 2]) & 0xff) << 8) | (ord($h[$o + 3]) & 0xff);
        return str_pad((string) ($n % 1000000), 6, '0', STR_PAD_LEFT);
    }
    public static function verify(string $secret, string $code): bool {
        for ($i = -1; $i <= 1; $i++) if (hash_equals(self::code($secret, time() + 30 * $i), $code)) return true;
        return false;
    }
    public static function uri(string $secret, string $email): string {
        return 'otpauth://totp/SecureGuard:' . rawurlencode($email) . '?secret=' . $secret . '&issuer=SecureGuard';
    }
}
