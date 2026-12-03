<?php
namespace App\Http\Middleware;
use App\Models\{Alert,IpRule,Setting};
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Cache,RateLimiter,Schema};
class BlockedIp {
    public function handle(Request $r, Closure $next) {
        $ip = $r->ip();
        if (Schema::hasTable('ip_rules')) {
            $rule = IpRule::where('ip', $ip)->value('type');
            abort_if($rule === 'block', 403, 'Your IP is blocked.');
            $key = 'req:' . $ip;
            RateLimiter::hit($key, 60);
            if ($rule !== 'allow' && RateLimiter::tooManyAttempts($key, \App\Models\Setting::get('requests_per_minute'))
                && Cache::add('reqalert:' . $ip, 1, 600)) {
                Alert::raise('excess_requests', "IP $ip sent excessive requests (>" . \App\Models\Setting::get('requests_per_minute') . "/min)");
            }
        }
        return $next($r);
    }
}
