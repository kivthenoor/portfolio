<?php
declare(strict_types=1);

require __DIR__ . '/templates/helpers.php';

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
