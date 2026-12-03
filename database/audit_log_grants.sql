-- Make audit_logs tamper-resistant at the database level.
-- Run as a MySQL admin. Use a SEPARATE admin/migration user for `php artisan migrate`.
-- Do NOT grant the app user privileges on the whole schema (db-level grants cannot be narrowed per table).
CREATE USER IF NOT EXISTS 'secureguard_app'@'localhost' IDENTIFIED BY 'change-this-password';
GRANT SELECT, INSERT, UPDATE, DELETE ON secureguard.users TO 'secureguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON secureguard.login_attempts TO 'secureguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON secureguard.ip_rules TO 'secureguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON secureguard.monitored_files TO 'secureguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON secureguard.alerts TO 'secureguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON secureguard.transactions TO 'secureguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON secureguard.payments TO 'secureguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON secureguard.settings TO 'secureguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON secureguard.sessions TO 'secureguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON secureguard.cache TO 'secureguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON secureguard.cache_locks TO 'secureguard_app'@'localhost';
GRANT SELECT, INSERT ON secureguard.audit_logs TO 'secureguard_app'@'localhost';   -- append-only
FLUSH PRIVILEGES;
