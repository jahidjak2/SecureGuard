<?php
return [
    'max_failed_logins' => 5, 'failed_window_minutes' => 10, 'lock_minutes' => 15, 'requests_per_minute' => 120,
    'password_policy' => 'medium',     // minimum accepted level: medium | strong
    'password_max_age_days' => 0,      // 0 = never expire
    'default_files' => ['composer.json', 'routes/web.php', 'bootstrap/app.php', 'public/index.php'],
];
