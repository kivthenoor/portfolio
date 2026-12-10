<?php
/** @var array $site */
$steps = [
    'problem'  => 'The problem',
    'role'     => 'My role',
    'decision' => 'A decision I made',
    'outcome'  => 'The outcome',
];
?>
<section class="section" id="work" aria-labelledby="work-title">
  <div class="wrap">
    <header class="section__head">
      <p class="kicker">01 · Featured work</p>
      <h2 id="work-title">Three apps, and how I thought about them</h2>
      <p class="section__lede">Each case study covers the problem, what I did, one technical decision and what came out of it.</p>
    </header>

    <div class="cases">
      <?php foreach ($site['featured'] as $n => $f): $id = e($f['id']); ?>
        <article class="case case--<?= e($f['accent']) ?>" id="case-<?= $id ?>" aria-labelledby="case-<?= $id ?>-title" data-reveal>
          <div class="case__side">
            <span class="case__num" aria-hidden="true"><?= sprintf('%02d', $n + 1) ?></span>
            <p class="case__kind"><?= e($f['kind']) ?></p>
            <h3 class="case__title" id="case-<?= $id ?>-title"><?= e($f['name']) ?></h3>
            <p class="case__tagline"><?= e($f['tagline']) ?></p>
            <ul class="chips" aria-label="Built with">
              <?php foreach ($f['stack'] as $t): ?><li class="chip"><?= e($t) ?></li><?php endforeach; ?>
            </ul>
            <div class="case__links">
              <?php foreach ($f['links'] as $l): if (!safe_url($l['url'])) continue; ?>
                <a class="link-arrow" href="<?= e(safe_url($l['url'])) ?>" target="_blank" rel="noopener"><?= e($l['label']) ?><span class="sr-only"> for <?= e($f['name']) ?> (opens in a new tab)</span> <span aria-hidden="true">↗</span></a>
              <?php endforeach; ?>
              <?php if (!empty($f['note'])): ?><p class="case__note"><?= e($f['note']) ?></p><?php endif; ?>
            </div>
          </div>

          <div class="case__body" data-tabs>
            <div class="tabs" role="tablist" aria-label="<?= e($f['name']) ?> case study" hidden>
              <?php $i = 0; foreach ($steps as $key => $label): ?>
                <button type="button" role="tab" class="tab" id="tab-<?= $id ?>-<?= $key ?>"
                        aria-controls="panel-<?= $id ?>-<?= $key ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                        tabindex="<?= $i === 0 ? '0' : '-1' ?>"><span class="tab__n"><?= $i + 1 ?></span><?= e($label) ?></button>
              <?php $i++; endforeach; ?>
            </div>
            <?php $i = 0; foreach ($steps as $key => $label): ?>
              <div class="panel" role="tabpanel" id="panel-<?= $id ?>-<?= $key ?>" aria-labelledby="tab-<?= $id ?>-<?= $key ?>" tabindex="0">
                <h4 class="panel__title"><?= e($label) ?></h4>
                <p><?= e($f[$key]) ?></p>
              </div>
            <?php $i++; endforeach; ?>
            <div class="case__foot" hidden>
              <div class="case__progress" aria-hidden="true"><span></span></div>
              <button type="button" class="case__next" data-next>Next: <span data-next-label>My role</span> <span aria-hidden="true">→</span></button>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
