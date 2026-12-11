<?php
declare(strict_types=1);
defined('PORTFOLIO') || exit;

/**
 * Security headers for the HTML page. Static files get theirs from .htaccess.
 * The Content Security Policy only allows this site's own scripts, styles, images and
 * media, plus Google Fonts. There are no inline scripts.
 */
function send_security_headers(bool $isLocal): void
{
    if (headers_sent() || PHP_SAPI === 'cli') {
        return;
    }
    header_remove('X-Powered-By');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; "
        . "style-src 'self' https://fonts.googleapis.com; style-src-attr 'unsafe-inline'; "
        . "font-src 'self' https://fonts.gstatic.com; img-src 'self' data:; media-src 'self'; "
        . "connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; "
        . "frame-ancestors 'none'" . ($isLocal ? '' : '; upgrade-insecure-requests'));
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()');
    header('Cross-Origin-Opener-Policy: same-origin');
    if (!$isLocal) {
        // This host only: no includeSubDomains or preload, because freedev.app is a shared domain.
        header('Strict-Transport-Security: max-age=31536000');
    }
}

/** Escape text for HTML. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Render a partial from templates/partials with the given variables. */
function partial(string $name, array $vars = []): void
{
    $file = __DIR__ . '/partials/' . basename($name) . '.php';
    if (!is_file($file)) {
        throw new RuntimeException("Missing partial: {$name}");
    }
    extract($vars, EXTR_SKIP);
    require $file;
}

/** "Kotlin Multiplatform" → "kotlin-multiplatform" */
function slug(string $text): string
{
    return trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($text)), '-');
}

/** Cache-busting URL for a file under assets/. */
function asset(string $path): string
{
    $file = dirname(__DIR__) . '/assets/' . ltrim($path, '/');
    $version = is_file($file) ? (string) filemtime($file) : '1';
    return 'assets/' . ltrim($path, '/') . '?v=' . $version;
}

/** Only http(s) links reach the page. */
function safe_url(?string $url): string
{
    $url = trim($url ?? '');
    return preg_match('#^https?://#i', $url) ? $url : '';
}
