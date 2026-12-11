<?php defined('PORTFOLIO') || exit; /** @var array $site */ ?>
<section class="section" id="approach" aria-labelledby="approach-title">
  <div class="wrap">
    <header class="section__head">
      <p class="kicker">03 · How I work</p>
      <h2 id="approach-title">What I care about when I build</h2>
    </header>
    <ol class="principles">
      <?php foreach ($site['principles'] as $i => $pr): ?>
        <li class="principle" data-reveal>
          <span class="principle__n" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
          <h3><?= e($pr['title']) ?></h3>
          <p><?= e($pr['text']) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>

    <div class="skills" aria-labelledby="skills-title">
      <h3 id="skills-title" class="skills__title">Tools I use</h3>
      <dl class="skills__list">
        <?php foreach ($site['skills'] as $group => $items): ?>
          <div class="skills__row">
            <dt><?= e($group) ?></dt>
            <dd><ul class="chips"><?php foreach ($items as $s): ?><li class="chip chip--soft"><?= e($s) ?></li><?php endforeach; ?></ul></dd>
          </div>
        <?php endforeach; ?>
      </dl>
    </div>
  </div>
</section>
