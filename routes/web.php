<?php
use App\Http\Controllers\{AccountController,AuthController,CompareController,DashboardController,DataController,MonitorController,ReportController,RuleController,SecurityController,SettingsController,UserController};
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/two-factor', [AccountController::class, 'challenge']);
    Route::post('/two-factor', [AccountController::class, 'verify'])->middleware('throttle:5,1');
    Route::get('/forgot-password', [AccountController::class, 'forgot']);
    Route::post('/forgot-password', [AccountController::class, 'sendLink'])->middleware('throttle:5,1');
    Route::get('/reset-password/{token}', [AccountController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [AccountController::class, 'reset'])->middleware('throttle:5,1');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', DashboardController::class);
    Route::get('/account/security', [AccountController::class, 'security']);
    Route::post('/account/2fa/start', [AccountController::class, 'start']);
    Route::post('/account/2fa/enable', [AccountController::class, 'enable'])->middleware('throttle:10,1');
    Route::post('/account/2fa/disable', [AccountController::class, 'disable'])->middleware('throttle:5,1');
    Route::get('/account/password', [AccountController::class, 'password']);
    Route::post('/account/password', [AccountController::class, 'updatePassword'])->middleware('throttle:10,1');

    Route::middleware('role:admin,moderator')->group(function () {
        Route::get('/logins', [MonitorController::class, 'logins']);
        Route::get('/audit', [MonitorController::class, 'audit']);
        Route::get('/alerts', [MonitorController::class, 'alerts']);
        Route::post('/alerts/read', [MonitorController::class, 'readAlerts']);
        Route::get('/validation', [DataController::class, 'validation']);
        Route::get('/transactions', [DataController::class, 'transactions']);
        Route::post('/transactions', [DataController::class, 'storeTransaction']);
        Route::put('/transactions/{transaction}', [DataController::class, 'updateTransaction']);
    });
    Route::middleware('role:admin')->group(function () {
        Route::get('/ips', [MonitorController::class, 'ips']);
        Route::post('/ips', [MonitorController::class, 'storeIp']);
        Route::delete('/ips/{ipRule}', [MonitorController::class, 'destroyIp']);
        Route::get('/files', [SecurityController::class, 'files']);
        Route::post('/files', [SecurityController::class, 'addFile']);
        Route::post('/files/scan', [SecurityController::class, 'scan']);
        Route::post('/files/{monitoredFile}/baseline', [SecurityController::class, 'baseline']);
        Route::get('/config-audit', [SecurityController::class, 'configAudit']);
        Route::get('/integrity', [DataController::class, 'integrity']);
        Route::post('/integrity/run', [DataController::class, 'runChecks']);
        Route::get('/integrity/export', [DataController::class, 'export']);
        Route::get('/rules', [RuleController::class, 'index']);
        Route::post('/rules', [RuleController::class, 'store']);
        Route::post('/rules/{rule}/toggle', [RuleController::class, 'toggle']);
        Route::delete('/rules/{rule}', [RuleController::class, 'destroy']);
        Route::get('/compare', [CompareController::class, 'form']);
        Route::post('/compare', [CompareController::class, 'run']);
        Route::get('/reports', [ReportController::class, 'index']);
        Route::get('/reports/download', [ReportController::class, 'download']);
        Route::get('/reports/{report}', [ReportController::class, 'show']);
        Route::get('/settings', [SettingsController::class, 'index']);
        Route::post('/settings', [SettingsController::class, 'update']);
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users/{user}/role', [UserController::class, 'role']);
        Route::post('/users/{user}/unlock', [UserController::class, 'unlock']);
        Route::post('/users/{user}/toggle', [UserController::class, 'toggle']);
        Route::post('/users/{user}/force-password', [UserController::class, 'forcePassword']);
        Route::post('/users/{user}/reset-2fa', [UserController::class, 'reset2fa']);
    });
});
