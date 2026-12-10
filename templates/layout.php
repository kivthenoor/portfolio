<?php
declare(strict_types=1);
/** @var array $site @var string[] $sections */
$p = $site['person'];
$title = $p['name'] . ' · ' . $p['role'];
$description = $p['headline'] . ' ' . $p['role'] . ' based in ' . $p['location'] . '.';
$nav = [
    'work'       => 'Work',
    'projects'   => 'Projects',
    'experience' => 'Experience',
    'about'      => 'About',
    'contact'    => 'Contact',
];
?><!doctype html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<meta name="color-scheme" content="light dark">
<meta name="theme-color" content="#F6F3EC" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#121316" media="(prefers-color-scheme: dark)">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<script>
  // Set the theme before paint so the page never flashes the wrong colours.
  (function () {
    try {
      var saved = localStorage.getItem('theme');
      var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
      document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
    } catch (e) {}
    document.documentElement.classList.add('js');
    try {
      var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (!calm && !sessionStorage.getItem('intro')) document.documentElement.classList.add('intro');
    } catch (e) {}
  })();
</script>
</head>
<body>
<div class="curtain" aria-hidden="true"><span class="curtain__name"><?= e($p['name']) ?></span><span class="curtain__role"><?= e($p['role']) ?></span></div>
<a class="skip" href="#main">Skip to content</a>
<div class="progress" aria-hidden="true"><span data-progress></span></div>

<header class="topbar" data-topbar>
  <div class="topbar__inner">
    <a class="brand" href="#top" aria-label="<?= e($p['name']) ?>, back to top">
      <span class="brand__mark" aria-hidden="true"><?= e(mb_substr($p['short'], 0, 1)) ?></span>
      <span class="brand__name"><?= e($p['name']) ?></span>
    </a>
    <nav class="nav" aria-label="Sections">
      <ul>
        <?php foreach ($nav as $id => $label): ?>
          <li><a href="#<?= e($id) ?>" data-nav="<?= e($id) ?>"><?= e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to dark theme">
      <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 2.5v2M12 19.5v2M4.6 4.6l1.4 1.4M18 18l1.4 1.4M2.5 12h2M19.5 12h2M4.6 19.4L6 18M18 6l1.4-1.4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
    </button>
  </div>
</header>

<main id="main">
<?php foreach ($sections as $section) { partial($section, ['site' => $site]); } ?>
</main>

<dialog class="lightbox" data-lightbox-dialog aria-label="Enlarged screen">
  <form method="dialog"><button class="lightbox__close" aria-label="Close">×</button></form>
  <img alt="" data-lightbox-img>
  <p class="lightbox__caption" data-lightbox-caption></p>
</dialog>

<footer class="footer">
  <div class="wrap footer__inner">
    <p>© <?= date('Y') ?> <?= e($p['name']) ?>. Built with PHP, HTML and CSS, no framework.</p>
    <p class="footer__links"><?php if (!empty($site['contact']['coffee'])): ?><a href="<?= e(safe_url($site['contact']['coffee'])) ?>" target="_blank" rel="noopener">☕ Buy me a coffee<span class="sr-only"> (opens in a new tab)</span></a><?php endif; ?> <a href="#top">Back to top ↑</a></p>
  </div>
</footer>

<script src="<?= e(asset('js/site.js')) ?>" defer></script>
</body>
</html>
