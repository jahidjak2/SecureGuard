<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
class AuditLog extends Model {
    protected $guarded = [];
    protected $casts = ['old_values' => 'array', 'new_values' => 'array'];
    protected static function booted(): void {
        static::updating(fn () => false);   // append-only
        static::deleting(fn () => false);
    }
    public function user() { return $this->belongsTo(User::class); }
    public static function record(string $action, ?Model $m = null, $old = null, $new = null): void {
        static::create([
            'user_id' => Auth::id(), 'action' => $action, 'model' => $m ? class_basename($m) : null,
            'model_id' => $m?->getKey(), 'old_values' => $old, 'new_values' => $new, 'ip' => request()?->ip(),
        ]);
    }
}
