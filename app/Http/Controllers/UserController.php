<?php
namespace App\Http\Controllers;
use App\Models\{LoginAttempt,User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class UserController extends Controller {
    public function index() {
        return view('users.index', [
            'users' => User::orderBy('id')->get(),
            'last' => LoginAttempt::where('success', true)->selectRaw('user_id, max(created_at) as last')->groupBy('user_id')->pluck('last', 'user_id'),
        ]);
    }
    private function notSelf(Request $r, User $u) { abort_if($r->user()->id === $u->id, 422, 'You cannot do this to your own account.'); }
    public function role(Request $r, User $user) {
        $this->notSelf($r, $user);
        $user->update(['role' => $r->validate(['role' => 'required|in:user,moderator,admin'])['role']]);   // old/new role goes to the audit log
        return back()->with('ok', "Role updated for {$user->name}.");
    }
    public function unlock(User $user) { $user->update(['locked_until' => null]); return back()->with('ok', "{$user->name} is unlocked."); }
    public function toggle(Request $r, User $user) {
        $this->notSelf($r, $user);
        $user->update(['is_active' => !$user->is_active]);
        if (!$user->is_active) { try { DB::table('sessions')->where('user_id', $user->id)->delete(); } catch (\Throwable $e) {} }
        return back()->with('ok', $user->is_active ? "{$user->name} is enabled." : "{$user->name} is disabled and signed out.");
    }
    public function forcePassword(User $user) { $user->update(['must_change_password' => true]); return back()->with('ok', "{$user->name} must choose a new password at next sign-in."); }
    public function reset2fa(User $user) { $user->forceFill(['two_factor_secret' => null, 'two_factor_enabled' => false])->save(); return back()->with('ok', "Two-factor reset for {$user->name}."); }
}
