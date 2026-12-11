<?php defined('PORTFOLIO') || exit; /** @var array $site */ $p = $site['person']; ?>
<section class="section" id="about" aria-labelledby="about-title">
  <div class="wrap about">
    <header class="section__head">
      <p class="kicker">05 · About</p>
      <h2 id="about-title">A bit more about me</h2>
    </header>
    <div class="about__text">
      <?php foreach ($site['about'] as $para): ?><p><?= e($para) ?></p><?php endforeach; ?>
    </div>
  </div>
</section>
