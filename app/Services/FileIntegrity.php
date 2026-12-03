<?php
namespace App\Services;
use App\Models\{Alert,MonitoredFile};
class FileIntegrity {
    public static function full(string $path): ?string {
        $f = realpath(base_path($path));
        return ($f && str_starts_with($f, realpath(base_path())) && is_file($f)) ? $f : null;
    }
    public static function scan(): int {
        $bad = 0;
        foreach (MonitoredFile::all() as $m) {
            $f = self::full($m->path);
            if (!$f) { $status = 'missing'; }
            else {
                $hash = hash_file('sha256', $f);
                if (!$m->hash) { $m->hash = $hash; $status = 'ok'; }
                else $status = hash_equals($m->hash, $hash) ? 'ok' : 'modified';
            }
            if ($status !== 'ok' && $m->status !== $status) Alert::raise('file_integrity', "File {$m->path} is $status", 'danger');
            if ($status !== 'ok') $bad++;
            $m->status = $status; $m->last_checked_at = now(); $m->save();
        }
        return $bad;
    }
}
