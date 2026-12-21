<?php
/**
 * Runtime configuration. Set these environment variables in your hosting panel.
 * Never commit real credentials or upload this file with production secrets.
 */
declare(strict_types=1);

function env_value(string $key, string $default = ''): string
{
    $value = getenv($key);
    return ($value === false) ? $default : $value;
}

define('DATABASE_HOST', env_value('EBILLING_DB_HOST', '127.0.0.1'));
define('DATABASE_USER', env_value('EBILLING_DB_USER'));
define('DATABASE_PASS', env_value('EBILLING_DB_PASS'));
define('DATABASE_NAME', env_value('EBILLING_DB_NAME'));

if (DATABASE_USER === '' || DATABASE_NAME === '') {
    error_log('E-billing database configuration is incomplete.');
    http_response_code(500);
    exit('Application configuration error.');
}

// Existing application settings should be supplied through a private deployment
// configuration file until they are migrated to environment variables.
