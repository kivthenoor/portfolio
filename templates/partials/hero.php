<?php
/** @var array $site */
$p = $site['person'];
$c = $site['contact'];
$apps = $site['featured'];
?>
<section class="hero" id="top" aria-labelledby="hero-title">
  <div class="wrap hero__grid">
    <div class="hero__copy">
      <p class="eyebrow"><span class="dot" aria-hidden="true"></span><?= e($p['role']) ?> · <?= e($p['location']) ?></p>
      <h1 id="hero-title" class="hero__title">
        <span class="hero__hi">Hi, I'm <?= e($p['short']) ?>.</span>
        <?= e($p['headline']) ?>
      </h1>
      <p class="hero__intro"><?= e($p['intro']) ?></p>
      <div class="hero__actions">
        <a class="btn btn--primary" href="#work">See featured work</a>
        <?php if (safe_url($c['linkedin'])): ?>
          <a class="btn btn--ghost" href="<?= e(safe_url($c['linkedin'])) ?>" rel="me noopener" target="_blank">Message me on LinkedIn<span class="sr-only"> (opens in a new tab)</span></a>
        <?php endif; ?>
      </div>
      <?php if (!empty($p['available'])): ?>
        <p class="hero__available"><span class="pulse" aria-hidden="true"></span><?= e($p['available']) ?></p>
      <?php endif; ?>
    </div>

    <div class="hero__device" data-device>
      <div class="phone" aria-hidden="true">
        <div class="phone__notch"></div>
        <div class="phone__screen">
          <?php foreach ($apps as $i => $app): ?>
            <div class="screen screen--<?= e($app['accent']) ?><?= $i === 0 ? ' is-active' : '' ?>" data-screen="<?= e($app['id']) ?>">
              <?php partial('screen-' . $app['id']); ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="device-tabs" role="group" aria-label="Preview a featured app">
        <?php foreach ($apps as $i => $app): ?>
          <button type="button" class="device-tab" data-show="<?= e($app['id']) ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>">
            <?= e($app['name']) ?>
          </button>
        <?php endforeach; ?>
      </div>
      <p class="device-note">Simplified drawings of the apps, not screenshots.</p>
    </div>
  </div>

  <div class="wrap">
    <ul class="stats" aria-label="At a glance">
      <?php foreach ($site['stats'] as $s): ?>
        <li class="stat">
          <span class="stat__value"><?= e($s['value']) ?></span>
          <span class="stat__label"><?= e($s['label']) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
