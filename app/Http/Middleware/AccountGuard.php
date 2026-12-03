<?php
namespace App\Http\Middleware;
use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AccountGuard {
    public function handle(Request $r, Closure $next) {
        $u = $r->user();
        if ($u) {
            if (!$u->is_active) {   // disabled by an admin: end the session immediately
                Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
                return redirect('/login')->withErrors(['email' => 'This account has been disabled. Contact an administrator.']);
            }
            $age = (int) Setting::get('password_max_age_days');
            $expired = $age > 0 && ($u->password_changed_at ?? $u->created_at)->lt(now()->subDays($age));
            if (($u->must_change_password || $expired) && !$r->is('account/password', 'logout'))
                return redirect('/account/password');
        }
        return $next($r);
    }
}
