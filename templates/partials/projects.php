<?php
/** @var array $site */
$tags = [];
foreach ($site['projects'] as $pr) {
    foreach ($pr['tags'] as $t) { $tags[$t] = ($tags[$t] ?? 0) + 1; }
}
arsort($tags);
?>
<section class="section section--tint" id="projects" aria-labelledby="projects-title">
  <div class="wrap">
    <header class="section__head">
      <p class="kicker">02 · More projects</p>
      <h2 id="projects-title">Personal apps across five stacks</h2>
      <p class="section__lede"><?= e($site['projects_note']) ?></p>
    </header>

    <div class="filters" role="group" aria-label="Filter projects by stack" data-filters hidden>
      <button type="button" class="filter" data-filter="all" aria-pressed="true">All <span><?= count($site['projects']) ?></span></button>
      <?php foreach ($tags as $t => $count): ?>
        <button type="button" class="filter" data-filter="<?= e(slug($t)) ?>" aria-pressed="false"><?= e($t) ?> <span><?= $count ?></span></button>
      <?php endforeach; ?>
    </div>
    <p class="sr-only" aria-live="polite" data-filter-status></p>

    <ul class="grid" data-grid>
      <?php foreach ($site['projects'] as $pr): ?>
        <li class="tile" data-tags="<?= e(implode(' ', array_map('slug', $pr['tags']))) ?>" data-tilt>
          <p class="tile__tags"><?= e(implode(' · ', $pr['tags'])) ?></p>
          <h3 class="tile__name"><?= e($pr['name']) ?></h3>
          <p class="tile__desc"><?= e($pr['desc']) ?></p>
          <p class="tile__stack"><?= e($pr['stack']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
