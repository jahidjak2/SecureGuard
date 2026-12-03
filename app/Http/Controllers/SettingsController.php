<?php
namespace App\Http\Controllers;
use App\Models\{AuditLog,Setting};
use Illuminate\Http\Request;
class SettingsController extends Controller {
    private array $keys = ['max_failed_logins', 'failed_window_minutes', 'lock_minutes', 'requests_per_minute', 'password_policy', 'password_max_age_days', 'alert_email', 'email_all'];
    public function index() { $v = []; foreach ($this->keys as $k) $v[$k] = Setting::get($k); return view('settings', ['v' => $v]); }
    public function update(Request $r) {
        $d = $r->validate([
            'max_failed_logins' => 'required|integer|min:1|max:100', 'failed_window_minutes' => 'required|integer|min:1|max:1440',
            'lock_minutes' => 'required|integer|min:1|max:10080', 'requests_per_minute' => 'required|integer|min:10|max:100000',
            'password_policy' => 'required|in:medium,strong', 'password_max_age_days' => 'required|integer|min:0|max:3650', 'alert_email' => 'nullable|email',
        ]);
        $d['email_all'] = $r->boolean('email_all') ? '1' : '0';
        $old = []; $new = [];
        foreach ($d as $k => $val) { $cur = (string) Setting::get($k); if ($cur !== (string) $val) { $old[$k] = $cur; $new[$k] = (string) $val; } Setting::put($k, $val); }
        if ($new) AuditLog::record('settings_updated', null, $old, $new);
        return back()->with('ok', 'Settings saved.');
    }
}
