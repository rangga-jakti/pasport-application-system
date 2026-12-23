<?php
declare(strict_types=1);

/**
 * Small security helpers shared by the auth pages and document uploads.
 * Keep this file free of page output so it can be unit tested directly.
 */

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $https,
        'path' => '/',
    ]);
    session_start();
}

function csrf_token(): string
{
    start_secure_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="'
        . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function csrf_is_valid(?string $token): bool
{
    start_secure_session();
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Validate an uploaded document by error state, size, and real MIME type.
 * The client supplied file name and type are never trusted.
 *
 * @param array $file One entry from $_FILES.
 * @return string|null Error message, or null when the upload is acceptable.
 */
function validate_document_upload(array $file, int $maxBytes = 5242880): ?string
{
    if (!isset($file['error']) || is_array($file['error'])) {
        return 'Invalid upload.';
    }
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return 'No document was uploaded.';
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return 'The upload failed. Please try again.';
    }
    if (!isset($file['size']) || $file['size'] <= 0 || $file['size'] > $maxBytes) {
        return 'The document exceeds the maximum allowed size.';
    }
    $tmp = $file['tmp_name'] ?? '';
    if (!is_string($tmp) || $tmp === '' || !is_file($tmp)) {
        return 'Invalid upload.';
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $allowed = ['application/pdf', 'image/jpeg', 'image/png'];
    if (!in_array($mime, $allowed, true)) {
        return 'Only PDF, JPG, or PNG documents are allowed.';
    }
    return null;
}

/** Random stored name for an accepted upload, keeping a safe extension. */
function random_document_name(string $mime): string
{
    $extensions = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];
    $ext = $extensions[$mime] ?? 'bin';
    return bin2hex(random_bytes(16)) . '.' . $ext;
}
