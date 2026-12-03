<?php
namespace App\Models\Concerns;
use App\Models\AuditLog;
trait Auditable {
    private static function auditClean(?array $a): ?array {
        return $a === null ? null : array_diff_key($a, array_flip(['password', 'remember_token', 'two_factor_secret', 'created_at', 'updated_at']));
    }
    public static function bootAuditable(): void {
        static::created(fn ($m) => AuditLog::record('created', $m, null, self::auditClean($m->getAttributes())));
        static::updated(function ($m) {
            $new = self::auditClean($m->getChanges());
            if (!$new) return;  // e.g. only a password rehash or timestamp changed
            AuditLog::record('updated', $m, self::auditClean(array_intersect_key($m->getOriginal(), $m->getChanges())), $new);
        });
        static::deleted(fn ($m) => AuditLog::record('deleted', $m, self::auditClean($m->getAttributes()), null));
    }
}
