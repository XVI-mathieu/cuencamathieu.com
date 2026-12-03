<section id="projets">
  <div class="container">
    <div class="sec-intro reveal">
      <div>
        <div class="sec-kicker">Réalisations</div>
        <h2 class="sec-heading">Mes <em>projets</em></h2>
      </div>
      <div class="sec-count"><?= str_pad(count($projets), 2, '0', STR_PAD_LEFT) ?></div>
    </div>

    <div class="project-filters reveal" role="group" aria-label="Filtrer les projets">
      <button type="button" class="filter-btn active" data-filter="all" aria-pressed="true">Tous</button>
      <?php foreach (M_Portfolio::getCategories() as $cle => $lib): ?>
        <button type="button" class="filter-btn" data-filter="<?= htmlspecialchars($cle) ?>" aria-pressed="false"><?= htmlspecialchars($lib) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="projects-list">
      <?php foreach ($projets as $i => $projet): ?>
      <div class="project-card reveal" data-cat="<?= htmlspecialchars($projet['cat']) ?>">

        <div class="project-visual">
          <div class="project-visual-inner">
            <div class="project-icon-big"><?= $projet['icone'] ?></div>
            <div class="project-visual-label"><?= htmlspecialchars($projet['type']) ?></div>
          </div>
        </div>

        <div class="project-body">
          <div class="project-index"><?= str_pad($i+1, 2, '0', STR_PAD_LEFT) ?></div>
          <div class="project-name"><?= htmlspecialchars($projet['titre']) ?></div>
          <div class="project-type-label"><?= htmlspecialchars($projet['type']) ?></div>
          <p class="project-desc"><?= htmlspecialchars($projet['description']) ?></p>
          <div class="project-tags">
            <?php foreach ($projet['tags'] as $tag): ?>
              <span class="tag"><?= htmlspecialchars($tag) ?></span>
            <?php endforeach; ?>
          </div>
          <div class="project-actions">
            <?php if (!empty($projet['demo'])): ?>
              <a href="<?= htmlspecialchars($projet['demo']) ?>" class="btn btn-gold">
                ▶ Essayer en ligne
              </a>
            <?php endif; ?>
            <?php if ($projet['url']): ?>
              <a href="<?= htmlspecialchars($projet['url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-gold">
                Visiter ↗
              </a>
            <?php endif; ?>
            <?php if ($projet['download']): ?>
              <a href="<?= htmlspecialchars($projet['download']) ?>" download class="btn <?= empty($projet['demo']) ? 'btn-gold' : 'btn-cv' ?>">
                ⬇ <?= htmlspecialchars($projet['download_label']) ?>
              </a>
            <?php endif; ?>
          </div>
        </div>

      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
