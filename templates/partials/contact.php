<?php
defined('PORTFOLIO') || exit;
/** @var array $site */
$c = $site['contact'];
$links = array_filter([
    ['label' => 'LinkedIn', 'hint' => 'The fastest way to reach me', 'url' => safe_url($c['linkedin'])],
    ['label' => 'GitHub', 'hint' => 'Current work · @' . basename((string) $c['github']), 'url' => safe_url($c['github'])],
    ['label' => 'Buy me a coffee', 'hint' => 'If my apps or code helped you · kiv_fauzi', 'url' => safe_url($c['coffee'] ?? '')],
    ['label' => 'Earlier GitHub', 'hint' => 'TheNoor history 2022–2025 · @' . basename((string) $c['github_old']), 'url' => safe_url($c['github_old'])],
], fn ($l) => $l['url'] !== '');
$email = trim((string) ($c['email'] ?? ''));
?>
<section class="section contact" id="contact" aria-labelledby="contact-title">
  <div class="wrap contact__inner" data-reveal>
    <p class="kicker">06 · Contact</p>
    <h2 id="contact-title" class="contact__title">Building a mobile app, or hiring for one?</h2>
    <p class="contact__lede">Tell me what you are working on and where I could help. LinkedIn is the quickest way to reach me.</p>
    <ul class="contact__links">
      <?php if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)): ?>
        <li><a class="contact__link" href="mailto:<?= e($email) ?>"><span class="contact__label">Email</span><span class="contact__hint"><?= e($email) ?></span><span class="contact__arrow" aria-hidden="true">→</span></a></li>
      <?php endif; ?>
      <?php foreach ($links as $l): ?>
        <li><a class="contact__link" href="<?= e($l['url']) ?>" target="_blank" rel="me noopener"><span class="contact__label"><?= e($l['label']) ?><span class="sr-only"> (opens in a new tab)</span></span><span class="contact__hint"><?= e($l['hint']) ?></span><span class="contact__arrow" aria-hidden="true">↗</span></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
