<?php
/**
 * One-time CLI-only administrator bootstrap.
 * Run: php scripts/bootstrap-admin.php
 * Delete/disable this script after the first administrator is created.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../includes/config.php';

function prompt_value(string $label): string {
    fwrite(STDOUT, $label);
    return trim((string)fgets(STDIN));
}
$name = prompt_value('Administrator name: ');
$username = prompt_value('Username: ');
$email = prompt_value('Email: ');
fwrite(STDOUT, 'Password (minimum 16 characters): ');
$password = trim((string)fgets(STDIN));
if ($name === '' || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 16) {
    fwrite(STDERR, "Invalid details or password too short. No account created.\n");
    exit(1);
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $mysqli->prepare("INSERT INTO users (name, username, email, phone, password, role) VALUES (?, ?, ?, '', ?, 'admin')");
if (!$stmt) {
    fwrite(STDERR, "Could not prepare account creation.\n");
    exit(1);
}
$stmt->bind_param('ssss', $name, $username, $email, $hash);
if (!$stmt->execute()) {
    fwrite(STDERR, "Could not create administrator. Check duplicate username/email.\n");
    exit(1);
}
$stmt->close();
fwrite(STDOUT, "Administrator created. Remove this script after setup.\n");
