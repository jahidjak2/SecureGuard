<?php
namespace App\Http\Controllers;
use App\Models\{AuditLog,LoginAttempt,Setting,User};
use App\Services\{PasswordChecker,Totp};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB,Hash};
use Illuminate\Support\Facades\Password as Broker;
use Illuminate\Validation\Rules\Password;
class AccountController extends Controller {
    // ----- 2FA login challenge (guest) -----
    public function challenge(Request $r) { abort_unless($r->session()->has('2fa_user'), 403); return view('auth.two-factor'); }
    public function verify(Request $r) {
        $id = $r->session()->get('2fa_user');
        abort_unless($id && $r->session()->get('2fa_exp', 0) > time(), 403, 'Session expired. Sign in again.');
        $r->validate(['code' => 'required|digits:6']);
        $u = User::findOrFail($id);
        if (!Totp::verify($u->two_factor_secret, $r->code)) {
            LoginAttempt::create(['email' => $u->email, 'user_id' => $u->id, 'ip' => $r->ip(), 'success' => false]);
            return back()->withErrors(['code' => 'That code is not valid. Check your authenticator app and try again.']);
        }
        $r->session()->forget(['2fa_user', '2fa_exp']);
        Auth::login($u); $r->session()->regenerate();
        AuthController::success($r, $u);
        return redirect('/dashboard');
    }
    // ----- manage 2FA -----
    public function security(Request $r) {
        $pending = $r->session()->get('pending_2fa');
        return view('account.security', ['pending' => $pending, 'uri' => $pending ? Totp::uri($pending, $r->user()->email) : null]);
    }
    public function start(Request $r) { $r->session()->put('pending_2fa', Totp::secret()); return back(); }
    public function enable(Request $r) {
        $r->validate(['code' => 'required|digits:6']);
        $secret = $r->session()->get('pending_2fa');
        if (!$secret || !Totp::verify($secret, $r->code)) return back()->withErrors(['code' => 'That code did not match. Try the current one.']);
        $r->user()->forceFill(['two_factor_secret' => $secret, 'two_factor_enabled' => true])->save();
        $r->session()->forget('pending_2fa'); AuditLog::record('2fa_enabled');
        return back()->with('ok', 'Two-factor authentication is on.');
    }
    public function disable(Request $r) {
        $r->validate(['password' => 'required']);
        if (!Hash::check($r->password, $r->user()->password)) return back()->withErrors(['password' => 'Password is incorrect.']);
        $r->user()->forceFill(['two_factor_secret' => null, 'two_factor_enabled' => false])->save();
        AuditLog::record('2fa_disabled');
        return back()->with('ok', 'Two-factor authentication is off.');
    }
    // ----- change password (also the forced-update screen) -----
    public function password(Request $r) {
        $u = $r->user(); $age = (int) Setting::get('password_max_age_days');
        $expired = $age > 0 && ($u->password_changed_at ?? $u->created_at)->lt(now()->subDays($age));
        return view('account.password', ['forced' => $u->must_change_password || $expired, 'expired' => $expired]);
    }
    public function updatePassword(Request $r) {
        $r->validate(['current_password' => 'required|current_password', 'password' => ['required', 'confirmed', Password::min(8)->uncompromised()]]);
        $chk = PasswordChecker::check($r->password);
        if (!PasswordChecker::meets($chk['level'], Setting::get('password_policy')))
            return back()->withErrors(['password' => 'Password does not meet the policy. Add ' . implode(', ', $chk['issues']) . '.']);
        if (Hash::check($r->password, $r->user()->password)) return back()->withErrors(['password' => 'Choose a password different from your current one.']);
        $r->user()->forceFill(['password' => $r->password, 'must_change_password' => false, 'password_changed_at' => now()])->save();
        AuditLog::record('password_changed');
        try { DB::table('sessions')->where('user_id', $r->user()->id)->where('id', '!=', $r->session()->getId())->delete(); } catch (\Throwable $e) {}
        return redirect('/dashboard')->with('ok', 'Password updated. Other devices were signed out.');
    }
    // ----- forgot / reset password (guest) -----
    public function forgot() { return view('auth.forgot'); }
    public function sendLink(Request $r) {
        $r->validate(['email' => 'required|email']);
        Broker::sendResetLink($r->only('email'));
        return back()->with('ok', 'If that email is registered, a reset link is on its way.');
    }
    public function resetForm(Request $r, string $token) { return view('auth.reset', ['token' => $token, 'email' => $r->query('email')]); }
    public function reset(Request $r) {
        $r->validate(['token' => 'required', 'email' => 'required|email', 'password' => ['required', 'confirmed', Password::min(8)->uncompromised()]]);
        $chk = PasswordChecker::check($r->password);
        if (!PasswordChecker::meets($chk['level'], Setting::get('password_policy')))
            return back()->withErrors(['password' => 'Password does not meet the policy. Add ' . implode(', ', $chk['issues']) . '.']);
        $status = Broker::reset($r->only('email', 'password', 'password_confirmation', 'token'), function ($user, $pw) {
            $user->forceFill(['password' => $pw, 'must_change_password' => false, 'password_changed_at' => now(), 'locked_until' => null])->save();
            AuditLog::record('password_reset', $user);
        });
        return $status === Broker::PASSWORD_RESET ? redirect('/login')->with('ok', 'Password updated. Sign in with the new one.') : back()->withErrors(['email' => __($status)]);
    }
}
