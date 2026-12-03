<?php
namespace App\Services;
class PasswordChecker {
    public static function check(string $p): array {
        $issues = [];
        if (strlen($p) < 8) $issues[] = 'at least 8 characters';
        if (!preg_match('/[A-Z]/', $p)) $issues[] = 'an uppercase letter';
        if (!preg_match('/[a-z]/', $p)) $issues[] = 'a lowercase letter';
        if (!preg_match('/\d/', $p)) $issues[] = 'a number';
        if (!preg_match('/[^A-Za-z0-9]/', $p)) $issues[] = 'a special character';
        $level = count($issues) >= 3 ? 'weak' : (count($issues) >= 1 ? 'medium' : 'strong');
        if (strlen($p) < 8) $level = 'weak';
        return compact('level', 'issues');
    }
    public static function meets(string $level, ?string $policy): bool {
        $rank = ['weak' => 0, 'medium' => 1, 'strong' => 2];
        return $rank[$level] >= $rank[$policy === 'strong' ? 'strong' : 'medium'];
    }
}
