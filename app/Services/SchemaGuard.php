<?php
namespace App\Services;
use Illuminate\Support\Facades\Schema;
/** Only real, non-sensitive tables/columns may be used in rules and imports (also blocks SQL injection via identifiers). */
class SchemaGuard {
    private const HIDE_TABLES = ['migrations', 'sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs', 'password_reset_tokens', 'settings', 'audit_logs'];
    private const HIDE_COLS = ['password', 'remember_token', 'two_factor_secret'];
    public static function tables(): array { return array_values(array_diff(array_column(Schema::getTables(), 'name'), self::HIDE_TABLES)); }
    public static function columns(string $t): array { return array_values(array_diff(Schema::getColumnListing($t), self::HIDE_COLS)); }
    public static function valid(?string $t, ?string $c = null): bool {
        if (!$t || !in_array($t, self::tables(), true)) return false;
        return $c === null || in_array($c, self::columns($t), true);
    }
    public static function map(): array { $m = []; foreach (self::tables() as $t) $m[$t] = self::columns($t); return $m; }
}
