<?php
defined('PORTFOLIO') || exit;
/** @var array $site */
$st = $site['statement'];
$r = $st['reel'];
?>
<section class="statement" id="statement" aria-label="<?= e($st['left'] . ' ' . implode(' ', $st['mid']) . ' ' . $st['right']) ?>" data-statement>
  <div class="statement__words" aria-hidden="true">
    <div class="statement__row">
      <span class="big big--left" data-slide="1"><?= e($st['left']) ?> <span class="big__arrow">↗</span></span>
      <span class="small"><?= e($st['mid'][0]) ?></span>
    </div>
    <div class="statement__row statement__row--2">
      <span class="small"><?= e($st['mid'][1]) ?></span>
      <span class="big big--right" data-slide="-1"><?= e($st['right']) ?></span>
    </div>
  </div>

  <div class="reel" data-reel>
    <figure class="reel__frame">
      <video muted loop playsinline preload="none" data-autoplay poster="<?= e(asset('media/' . $r['poster'])) ?>" aria-label="<?= e($r['alt']) ?>">
        <source src="<?= e(asset('media/' . $r['video'])) ?>" type="video/mp4">
      </video>
      <figcaption><?= e($r['caption']) ?></figcaption>
    </figure>
  </div>
</section>
