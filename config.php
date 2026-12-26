<?php
declare(strict_types=1);

const CSRF_TOKEN_TTL = 7200;

function csrf_token(): string
{
    $existingToken = isset($_COOKIE['application_csrf']) ? (string) $_COOKIE['application_csrf'] : '';
    if ($existingToken !== '' && verify_csrf_token($existingToken)) {
        return $existingToken;
    }

    $issuedAt = time();
    $nonce = bin2hex(random_bytes(24));
    $message = $issuedAt . '.' . $nonce;
    $token = $message . '.' . hash_hmac('sha256', $message, csrf_secret());

    setcookie('application_csrf', $token, [
        'expires' => $issuedAt + CSRF_TOKEN_TTL,
        'path' => '/',
        'secure' => is_https_request(),
        'httponly' => true,
        'samesite' => 'Strict',
    ]);

    return $token;
}

function verify_csrf_token(string $token): bool
{
    $cookieToken = isset($_COOKIE['application_csrf']) ? (string) $_COOKIE['application_csrf'] : '';
    if ($cookieToken === '' || !hash_equals($cookieToken, $token)) {
        return false;
    }

    if (!preg_match('/^(\d{10})\.([a-f0-9]{48})\.([a-f0-9]{64})$/', $token, $matches)) {
        return false;
    }

    $issuedAt = (int) $matches[1];
    if ($issuedAt > time() + 60 || time() - $issuedAt > CSRF_TOKEN_TTL) {
        return false;
    }

    $message = $matches[1] . '.' . $matches[2];
    $expectedSignature = hash_hmac('sha256', $message, csrf_secret());
    return hash_equals($expectedSignature, $matches[3]);
}

function csrf_secret(): string
{
    $secret = getenv('VERCEL_CSRF_SECRET');
    if (is_string($secret) && strlen($secret) >= 32) {
        return $secret;
    }

    if (getenv('APP_ENV') === 'production') {
        throw new RuntimeException('VERCEL_CSRF_SECRET must be configured with at least 32 characters.');
    }

    return 'local-development-only-csrf-secret-change-before-deploy';
}

function is_https_request(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
