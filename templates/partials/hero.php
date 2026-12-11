<?php
defined('PORTFOLIO') || exit;
/** @var array $site */
$p = $site['person'];
$c = $site['contact'];
$apps = $site['featured'];
$words = preg_split('/\s+/', trim($p['headline']));
$marquee = array_merge(...array_values($site['skills']));
?>
<section class="hero" id="top" aria-labelledby="hero-title">
  <div class="aurora" aria-hidden="true"><span></span><span></span><span></span></div>

  <div class="wrap hero__grid">
    <div class="hero__copy">
      <p class="eyebrow"><span class="dot" aria-hidden="true"></span><?= e($p['role']) ?> · <?= e($p['location']) ?></p>
      <h1 id="hero-title" class="hero__title">
        <span class="hero__hi">Hi, I'm <?= e($p['short']) ?>.</span>
        <span class="words"><?php foreach ($words as $i => $w): ?><span class="word" style="--i:<?= $i ?>"><?= e($w) ?></span> <?php endforeach; ?></span>
      </h1>
      <p class="hero__intro"><?= e($p['intro']) ?></p>
      <div class="hero__actions">
        <a class="btn btn--primary" href="#work" data-magnetic><span>See featured work</span></a>
        <?php if (safe_url($c['linkedin'])): ?>
          <a class="btn btn--ghost" href="<?= e(safe_url($c['linkedin'])) ?>" rel="me noopener" target="_blank" data-magnetic><span>Message me on LinkedIn</span><span class="sr-only"> (opens in a new tab)</span></a>
        <?php endif; ?>
      </div>
      <?php if (!empty($p['available'])): ?>
        <p class="hero__available"><span class="pulse" aria-hidden="true"></span><?= e($p['available']) ?></p>
      <?php endif; ?>
    </div>

    <div class="hero__device" data-device>
      <div class="holo" aria-hidden="true">
        <div class="holo__beam"></div>
        <div class="holo__base"><i></i><i></i><i></i></div>
        <span class="holo__tile t1"><svg viewBox="0 0 24 24"><path d="M12 3v3M5 12H2M22 12h-3M6 6l2 2M18 6l-2 2"/><circle cx="12" cy="13" r="4"/></svg></span>
        <span class="holo__tile t2"><svg viewBox="0 0 24 24"><path d="M2 15c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2 2-2 4-2M2 19c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2 2-2 4-2M12 3l3 5h-6z"/></svg></span>
        <span class="holo__tile t3"><svg viewBox="0 0 24 24"><path d="M4 9h13v5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5zM17 10h2a2 2 0 0 1 0 4h-2M8 3v3M12 3v3"/></svg></span>
        <span class="holo__tile t4"><svg viewBox="0 0 24 24"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/></svg></span>
        <span class="holo__tile t5"><svg viewBox="0 0 24 24"><path d="M3 6c3-1.5 6-1.5 9 0v13c-3-1.5-6-1.5-9 0zM21 6c-3-1.5-6-1.5-9 0v13c3-1.5 6-1.5 9 0z"/></svg></span>
      </div>
      <div class="phone" data-phone>
        <div class="phone__notch" aria-hidden="true"></div>
        <div class="phone__screen">
          <?php foreach ($apps as $i => $app): $m = $app['media'] ?? []; ?>
            <div class="screen screen--<?= e($app['accent']) ?><?= $i === 0 ? ' is-active' : '' ?>" data-screen="<?= e($app['id']) ?>">
              <?php if (!empty($m['phone_image'])): ?>
                <img class="screen__video" src="<?= e(asset('media/' . $m['phone_image'])) ?>" alt="" loading="lazy" decoding="async">
                <span class="screen__badge">Real screenshot</span>
              <?php elseif (!empty($m['phone_video'])): ?>
                <video class="screen__video" muted loop playsinline preload="metadata" <?= $i === 0 ? 'autoplay' : '' ?>
                       poster="<?= e(asset('media/' . $m['phone_poster'])) ?>"
                       aria-label="Screen recording of <?= e($app['name']) ?>">
                  <source src="<?= e(asset('media/' . $m['phone_video'])) ?>" type="video/mp4">
                </video>
                <span class="screen__badge">Real recording</span>
              <?php else: ?>
                <div aria-hidden="true"><?php partial('screen-' . $app['id']); ?></div>
                <span class="screen__badge screen__badge--soft">Drawing</span>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="device-tabs" role="group" aria-label="Preview a featured app">
        <span class="device-tabs__pill" aria-hidden="true"></span>
        <?php foreach ($apps as $i => $app): ?>
          <button type="button" class="device-tab" data-show="<?= e($app['id']) ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>">
            <?= e($app['name']) ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="wrap">
    <ul class="stats" aria-label="At a glance">
      <?php foreach ($site['stats'] as $s): ?>
        <li class="stat">
          <span class="stat__value"<?php if (isset($s['count'])): ?> data-count="<?= (int) $s['count'] ?>" data-suffix="<?= e($s['suffix'] ?? '') ?>"<?php endif; ?>><?= e($s['value']) ?></span>
          <span class="stat__label"><?= e($s['label']) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <a class="scroll-cue" href="#statement" aria-label="Scroll to the next section"><span>Scroll</span><i></i></a>

  <div class="marquee" aria-hidden="true">
    <div class="marquee__track">
      <?php for ($r = 0; $r < 2; $r++): foreach ($marquee as $m): ?><span><?= e($m) ?></span><?php endforeach; endfor; ?>
    </div>
  </div>
</section>
