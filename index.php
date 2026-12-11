<?php
declare(strict_types=1);

// Templates and content refuse to run unless loaded from here.
const PORTFOLIO = true;

$isLocal = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1', '::1'], true)
    || PHP_SAPI === 'cli' || PHP_SAPI === 'cli-server';

// Never show PHP errors (and file paths) to visitors; log them instead.
ini_set('display_errors', $isLocal ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/templates/helpers.php';
send_security_headers($isLocal);

/** @var array $site */
$site = require __DIR__ . '/content/site.php';

$sections = [
    'hero',
    'statement',
    'work',
    'projects',
    'approach',
    'experience',
    'about',
    'contact',
];

require __DIR__ . '/templates/layout.php';
