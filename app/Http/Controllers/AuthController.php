<?php
namespace App\Http\Controllers;
use App\Models\{Alert,AuditLog,LoginAttempt,Setting,User};
use App\Services\PasswordChecker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
class AuthController extends Controller {
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }

    public function register(Request $r) {
        $d = $r->validate([
            'name' => 'required|string|max:100', 'email' => 'required|email|unique:users',
            'password' => ['required', 'confirmed', Password::min(8)->uncompromised()],
        ]);
        $chk = PasswordChecker::check($d['password']);
        if (!PasswordChecker::meets($chk['level'], Setting::get('password_policy')))
            return back()->withErrors(['password' => 'Password does not meet the policy. Add ' . implode(', ', $chk['issues']) . '.'])->withInput();
        $u = User::create($d + ['role' => 'user', 'password_changed_at' => now()]);
        Auth::login($u); $r->session()->regenerate();
        return redirect('/dashboard');
    }

    public static function success(Request $r, User $u): void {
        $ip = $r->ip();
        $hadLogin = LoginAttempt::where('user_id', $u->id)->where('success', true)->exists();
        $newIp = $hadLogin && !LoginAttempt::where('user_id', $u->id)->where('success', true)->where('ip', $ip)->exists();
        LoginAttempt::create(['email' => $u->email, 'user_id' => $u->id, 'ip' => $ip, 'success' => true, 'suspicious' => $newIp]);
        if ($newIp) Alert::raise('new_ip', "{$u->email} signed in from a new IP address ($ip)");
        AuditLog::record('login');
    }

    public function login(Request $r) {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
        $ip = $r->ip();
        $user = User::where('email', $c['email'])->first();
        if ($user && !$user->is_active)
            return back()->withErrors(['email' => 'This account has been disabled. Contact an administrator.']);
        if ($user?->locked_until?->isFuture())
            return back()->withErrors(['email' => 'This account is locked for a short time. Try again later.']);

        if (Auth::attempt($c)) {
            $u = Auth::user();
            if ($u->two_factor_enabled) {
                Auth::logout(); $r->session()->regenerate();
                $r->session()->put(['2fa_user' => $u->id, '2fa_exp' => now()->addMinutes(5)->timestamp]);
                return redirect('/two-factor');
            }
            $r->session()->regenerate(); self::success($r, $u);
            return redirect('/dashboard');
        }
        LoginAttempt::create(['email' => $c['email'], 'user_id' => $user?->id, 'ip' => $ip, 'success' => false]);
        $win = now()->subMinutes((int) Setting::get('failed_window_minutes')); $max = (int) Setting::get('max_failed_logins');
        $byEmail = LoginAttempt::where('email', $c['email'])->where('success', false)->where('created_at', '>=', $win);
        if ($byEmail->count() >= $max) {
            $byEmail->update(['suspicious' => true]);
            $user?->update(['locked_until' => now()->addMinutes((int) Setting::get('lock_minutes'))]);
            Alert::raise('brute_force', "Repeated failed logins for {$c['email']}." . ($user ? ' Account locked.' : ''), 'danger');
        }
        $byIp = LoginAttempt::where('ip', $ip)->where('success', false)->where('created_at', '>=', $win);
        if ($byIp->count() >= $max) {
            $byIp->update(['suspicious' => true]);
            Alert::raise('suspicious_ip', "IP $ip has repeated failed logins.", 'warning');
        }
        return back()->withErrors(['email' => 'Email or password is incorrect.'])->onlyInput('email');
    }

    public function logout(Request $r) {
        AuditLog::record('logout');
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect('/login');
    }
}
