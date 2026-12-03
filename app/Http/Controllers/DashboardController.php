<?php
namespace App\Http\Controllers;
use App\Models\{Alert,AuditLog,LoginAttempt,User};
use App\Services\{DataIntegrity,DataValidation};
use Illuminate\Support\Facades\Cache;
class DashboardController extends Controller {
    public function __invoke() {
        $u = auth()->user();
        if (!in_array($u->role, ['admin', 'moderator'])) {   // normal users never see system-wide numbers
            return view('dashboard', ['staff' => false,
                'mine' => LoginAttempt::where('user_id', $u->id)->latest()->take(8)->get(),
                'pwAge' => ($u->password_changed_at ?? $u->created_at)->diffForHumans()]);
        }
        $days = collect(range(6, 0))->map(fn ($i) => ['day' => now()->subDays($i)->format('D'),
            'failed' => LoginAttempt::where('success', false)->whereDate('created_at', now()->subDays($i))->count()]);
        $checks = Cache::remember('sg_dash_checks', 60, function () {
            $c = collect(DataIntegrity::run())->map(fn ($s) => ['label' => $s[0], 'n' => count($s[2]), 'sev' => $s[1]])->all();
            $c[] = ['label' => 'Field validation errors', 'n' => count(DataValidation::scan()), 'sev' => 'danger'];
            return $c;
        });
        return view('dashboard', [
            'staff' => true, 'users' => User::count(), 'events' => Alert::where('created_at', '>=', now()->subDays(7))->count(),
            'failed24' => LoginAttempt::where('success', false)->where('created_at', '>=', now()->subDay())->count(),
            'alerts' => Alert::where('is_read', false)->count(), 'checks' => $checks, 'dataErrors' => collect($checks)->sum('n'),
            'days' => $days, 'max' => max(1, $days->max('failed')),
            'recentAlerts' => Alert::where('is_read', false)->latest()->take(5)->get(), 'recentActivity' => AuditLog::with('user')->latest()->take(6)->get(),
        ]);
    }
}
