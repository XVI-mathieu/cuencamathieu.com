<section id="certifications">
  <div class="container">

    <div class="sec-intro reveal">
      <div>
        <div class="sec-kicker">OpenClassrooms</div>
        <h2 class="sec-heading">Mes <em>certifications</em></h2>
      </div>
      <div class="sec-count"><?= str_pad(count($certifications), 2, '0', STR_PAD_LEFT) ?></div>
    </div>

    <div class="cert-grid">
      <?php foreach ($certifications as $i => $cert): ?>
      <article class="cert-card reveal">
        <div class="cert-card-top">
          <span class="cert-badge <?= htmlspecialchars($cert['domaine']) ?>">
            <?= htmlspecialchars(M_Portfolio::getLibelleDomaine($cert['domaine'])) ?>
          </span>
          <span class="cert-num"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
        </div>
        <h3 class="cert-name"><?= htmlspecialchars($cert['titre']) ?></h3>
        <div class="cert-meta">
          <span class="cert-status">Terminé</span>
          <span class="cert-source"><?= htmlspecialchars($cert['plateforme']) ?></span>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>
