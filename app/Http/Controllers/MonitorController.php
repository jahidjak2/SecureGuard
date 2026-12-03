<?php
namespace App\Http\Controllers;
use App\Models\{Alert,AuditLog,IpRule,LoginAttempt,User};
use Illuminate\Http\Request;
class MonitorController extends Controller {
    public function logins(Request $r) {
        $q = LoginAttempt::with('user')->latest();
        if ($r->boolean('suspicious')) $q->where('suspicious', true);
        return view('logins', ['rows' => $q->paginate(25)->withQueryString()]);
    }
    public function audit(Request $r) {
        $q = AuditLog::with('user')->latest();
        if ($r->filled('user_id')) $q->where('user_id', $r->user_id);
        if ($r->filled('date')) $q->whereDate('created_at', $r->date);
        if ($r->filled('action')) $q->where('action', 'like', '%' . str_replace(['%', '_'], ['\%', '\_'], $r->action) . '%');
        return view('audit', ['rows' => $q->paginate(25)->withQueryString(), 'users' => User::orderBy('name')->get(['id', 'name'])]);
    }
    public function alerts() { return view('alerts', ['rows' => Alert::latest()->paginate(25)]); }
    public function readAlerts() { Alert::where('is_read', false)->update(['is_read' => true]); return back(); }
    public function ips() {
        return view('ips', [
            'rules' => IpRule::latest()->get(),
            'top' => LoginAttempt::selectRaw('ip, count(*) as total, sum(case when success = 0 then 1 else 0 end) as failed')->groupBy('ip')->orderByDesc('failed')->take(10)->get(),
            'activity' => AuditLog::selectRaw('ip, count(*) as actions, max(created_at) as last_seen')->whereNotNull('ip')->groupBy('ip')->orderByDesc('actions')->take(10)->get(),
            'recent' => AuditLog::with('user')->whereNotNull('ip')->latest()->take(10)->get(),
        ]);
    }
    public function storeIp(Request $r) {
        $d = $r->validate(['ip' => 'required|ip', 'type' => 'required|in:block,allow']);
        if ($d['type'] === 'block' && $d['ip'] === $r->ip()) return back()->withErrors(['ip' => 'That is your own IP address. Blocking it would lock you out.']);
        IpRule::updateOrCreate(['ip' => $d['ip']], ['type' => $d['type']]);   // audited automatically
        return back()->with('ok', 'IP rule saved.');
    }
    public function destroyIp(IpRule $ipRule) { $ipRule->delete(); return back()->with('ok', 'Rule removed.'); }
}
