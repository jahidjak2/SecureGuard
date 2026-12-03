<?php

use App\Http\Middleware\AccountGuard;
use App\Http\Middleware\BlockedIp;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $m) {
        $m->alias(['role' => RoleMiddleware::class]);
        $m->web(append: [BlockedIp::class, SecurityHeaders::class, AccountGuard::class]);
    })
    ->withExceptions(function (Exceptions $e) {})->create();
