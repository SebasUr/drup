<?php

$host = getenv('EXTERNAL_DB_HOST') ?: "db";
$port = intval(getenv('EXTERNAL_DB_PORT') ?: 3306);
$driver = "mysql";

$databases['default']['default'] = [
  'database' => getenv('EXTERNAL_DB_NAME') ?: "db",
  'username' => getenv('EXTERNAL_DB_USER') ?: "db",
  'password' => getenv('EXTERNAL_DB_PASS') ?: "db",
  'host' => $host,
  'port' => $port,
  'driver' => $driver,
  'prefix' => '',
  'collation' => 'utf8mb4_general_ci',
];

// A secure random salt for hashes.
// Replace this with your own long random string if desired.
$settings['hash_salt'] = 'cbffb05d7dddeb2eafbf27cfc8cefb119f15f24df7c8c6922e8b7e16a5751d79';

// Prevent Drupal from trying to change filesystem permissions on sites/default.
$settings['skip_permissions_hardening'] = TRUE;

// Trusted host patterns — relax for dev, tighten for production.
$settings['trusted_host_patterns'] = ['.*'];

// Set config sync directory if not set in settings.php.
if (empty($settings['config_sync_directory'])) {
  $settings['config_sync_directory'] = 'sites/default/files/sync';
}

// Mailpit (local dev) override.
$config['symfony_mailer.settings']['default_transport'] = 'sendmail';
$config['symfony_mailer.mailer_transport.sendmail']['plugin'] = 'smtp';
$config['symfony_mailer.mailer_transport.sendmail']['configuration']['user'] = '';
$config['symfony_mailer.mailer_transport.sendmail']['configuration']['pass'] = '';
$config['symfony_mailer.mailer_transport.sendmail']['configuration']['host'] = 'localhost';
$config['symfony_mailer.mailer_transport.sendmail']['configuration']['port'] = '1025';

// Enable verbose logging for development.
$config['system.logging']['error_level'] = 'verbose';
