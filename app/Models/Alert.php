<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
class Alert extends Model {
    protected $guarded = [];
    /** Same type+message while still unread = one alert whose counter goes up (no spam). */
    public static function raise(string $type, string $message, string $severity = 'warning'): self {
        $dup = static::where('type', $type)->where('message', $message)->where('is_read', false)->first();
        if ($dup) { $dup->increment('occurrences'); return $dup; }
        $a = static::create(compact('type', 'message', 'severity'));
        try {
            $to = Setting::get('alert_email');
            if ($to && ($severity === 'danger' || Setting::get('email_all')))
                Mail::raw("SecureGuard alert ($severity)\n\n$message\n\nTime: " . now(), fn ($m) => $m->to($to)->subject("SecureGuard alert: $type"));
        } catch (\Throwable $e) { report($e); }
        return $a;
    }
}
