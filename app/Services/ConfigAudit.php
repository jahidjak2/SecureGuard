<?php
namespace App\Services;
use Illuminate\Http\{Request,Response};
class ConfigAudit {
    public static function run(): array {
        $groups = app('router')->getMiddlewareGroups()['web'] ?? [];
        $csrf = (bool) array_intersect($groups, ['Illuminate\Foundation\Http\Middleware\ValidateCsrfToken', 'Illuminate\Foundation\Http\Middleware\VerifyCsrfToken']);
        $r = [];
        $r[] = ['APP_DEBUG disabled', config('app.debug') ? 'Failed' : 'Pass', 'Debug mode leaks stack traces and secrets'];
        $r[] = ['APP_ENV is production', app()->isProduction() ? 'Pass' : 'Warning', 'Current: ' . config('app.env')];
        $r[] = ['APP_KEY set', config('app.key') ? 'Pass' : 'Failed', 'Needed for encryption and sessions'];
        $r[] = ['CSRF protection active', $csrf ? 'Pass' : 'Failed', 'web middleware group'];
        $r[] = ['HTTPS in use', (request()->isSecure() || str_starts_with((string) config('app.url'), 'https')) ? 'Pass' : 'Warning', 'APP_URL / current request'];
        // run the real middleware against a dummy HTTPS request and inspect what it actually sets
        $res = (new \App\Http\Middleware\SecurityHeaders)->handle(Request::create('/', 'GET', [], [], [], ['HTTPS' => 'on']), fn () => new Response('x'));
        foreach ([['X-Frame-Options', 'Blocks clickjacking'], ['X-Content-Type-Options', 'Blocks MIME sniffing'], ['Referrer-Policy', 'Limits referrer leakage'],
                  ['Content-Security-Policy', 'Restricts where scripts and styles load from'], ['Strict-Transport-Security', 'Forces HTTPS (sent on secure requests)']] as [$h, $why])
            $r[] = ["Header: $h", $res->headers->has($h) ? 'Pass' : 'Warning', $why];
        $r[] = ['Session cookie HTTP-only', config('session.http_only') ? 'Pass' : 'Failed', 'JavaScript cannot read the session cookie'];
        $r[] = ['Session cookie secure flag', config('session.secure') ? 'Pass' : 'Warning', 'Set SESSION_SECURE_COOKIE=true on HTTPS'];
        $r[] = ['SameSite cookie policy', in_array(config('session.same_site'), ['lax', 'strict']) ? 'Pass' : 'Warning', (string) config('session.same_site')];
        return $r;
    }
}
