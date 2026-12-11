<?php defined('PORTFOLIO') || exit; /** @var array $site */ ?>
<section class="section section--tint" id="experience" aria-labelledby="experience-title">
  <div class="wrap">
    <header class="section__head">
      <p class="kicker">04 · Experience</p>
      <h2 id="experience-title">Eight years of shipping mobile apps</h2>
      <p class="section__lede">Open a role to see what I did there.</p>
    </header>
    <ol class="timeline">
      <?php foreach ($site['experience'] as $i => $job): ?>
        <li class="job" data-reveal>
          <details<?= $i === 0 ? ' open' : '' ?>>
            <summary>
              <span class="job__when"><?= e($job['when']) ?></span>
              <span class="job__main">
                <span class="job__company"><?= e($job['company']) ?></span>
                <span class="job__title"><?= e($job['title']) ?></span>
              </span>
              <span class="job__toggle" aria-hidden="true"></span>
            </summary>
            <div class="job__body">
              <p class="job__apps"><b>Apps:</b> <?= e($job['apps']) ?></p>
              <ul>
                <?php foreach ($job['points'] as $pt): ?><li><?= e($pt) ?></li><?php endforeach; ?>
              </ul>
            </div>
          </details>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
