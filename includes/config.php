<?php
/**
 * E-billing runtime configuration.
 * Supply secrets via environment variables in the hosting control panel.
 */
declare(strict_types=1);

function eb_env(string $key, string $default = ''): string {
    $value = getenv($key);
    return $value === false ? $default : $value;
}
function eb_define(string $name, $value): void {
    if (!defined($name)) define($name, $value);
}

define('DATABASE_HOST', eb_env('EBILLING_DB_HOST', '127.0.0.1'));
define('DATABASE_USER', eb_env('EBILLING_DB_USER'));
define('DATABASE_PASS', eb_env('EBILLING_DB_PASS'));
define('DATABASE_NAME', eb_env('EBILLING_DB_NAME'));

if (DATABASE_USER === '' || DATABASE_NAME === '') {
    error_log('E-billing database configuration is incomplete.');
    http_response_code(500);
    exit('Application configuration error. Configure the database environment variables.');
}

mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = @new mysqli(DATABASE_HOST, DATABASE_USER, DATABASE_PASS, DATABASE_NAME);
if ($mysqli->connect_errno) {
    error_log('E-billing database connection failed: ' . $mysqli->connect_error);
    http_response_code(503);
    exit('Service temporarily unavailable.');
}
$mysqli->set_charset('utf8mb4');

// Safe defaults; override with EBILLING_* environment variables for your business.
eb_define('COMPANY_NAME', eb_env('EBILLING_COMPANY_NAME', 'Your Business'));
eb_define('COMPANY_LOGO', eb_env('EBILLING_COMPANY_LOGO', ''));
eb_define('COMPANY_LOGO_WIDTH', (int)eb_env('EBILLING_COMPANY_LOGO_WIDTH', '150'));
eb_define('COMPANY_LOGO_HEIGHT', (int)eb_env('EBILLING_COMPANY_LOGO_HEIGHT', '50'));
eb_define('COMPANY_ADDRESS_1', eb_env('EBILLING_COMPANY_ADDRESS_1'));
eb_define('COMPANY_ADDRESS_2', eb_env('EBILLING_COMPANY_ADDRESS_2'));
eb_define('COMPANY_COUNTY', eb_env('EBILLING_COMPANY_COUNTY'));
eb_define('COMPANY_POSTCODE', eb_env('EBILLING_COMPANY_POSTCODE'));
eb_define('COMPANY_NUMBER', eb_env('EBILLING_COMPANY_NUMBER'));
eb_define('COMPANY_VAT', eb_env('EBILLING_COMPANY_VAT'));
eb_define('CURRENCY', eb_env('EBILLING_CURRENCY', 'INR'));
eb_define('TIMEZONE', eb_env('EBILLING_TIMEZONE', 'Asia/Kolkata'));
eb_define('DATE_FORMAT', eb_env('EBILLING_DATE_FORMAT', 'DD/MM/YYYY'));
eb_define('INVOICE_INITIAL_VALUE', (int)eb_env('EBILLING_INVOICE_INITIAL_VALUE', '1'));
eb_define('INVOICE_PREFIX', eb_env('EBILLING_INVOICE_PREFIX', ''));
eb_define('INVOICE_THEME', eb_env('EBILLING_INVOICE_THEME', '#2A3F54'));
eb_define('ENABLE_VAT', filter_var(eb_env('EBILLING_ENABLE_VAT', 'false'), FILTER_VALIDATE_BOOLEAN));
eb_define('VAT_RATE', (float)eb_env('EBILLING_VAT_RATE', '0'));
eb_define('PAYMENT_DETAILS', eb_env('EBILLING_PAYMENT_DETAILS'));
eb_define('FOOTER_NOTE', eb_env('EBILLING_FOOTER_NOTE'));
eb_define('EMAIL_FROM', eb_env('EBILLING_EMAIL_FROM', ''));
eb_define('EMAIL_NAME', eb_env('EBILLING_EMAIL_NAME', COMPANY_NAME));
eb_define('EMAIL_SUBJECT', eb_env('EBILLING_EMAIL_SUBJECT', 'Your invoice'));
eb_define('EMAIL_BODY_INVOICE', eb_env('EBILLING_EMAIL_BODY_INVOICE', 'Please find your invoice attached.'));
eb_define('EMAIL_BODY_QUOTE', eb_env('EBILLING_EMAIL_BODY_QUOTE', 'Please find your quotation attached.'));
eb_define('EMAIL_BODY_RECEIPT', eb_env('EBILLING_EMAIL_BODY_RECEIPT', 'Please find your receipt attached.'));
