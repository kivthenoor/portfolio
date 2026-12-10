<?php
declare(strict_types=1);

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
