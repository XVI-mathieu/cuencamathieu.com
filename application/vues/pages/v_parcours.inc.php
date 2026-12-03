<section id="parcours">
  <div class="container">
    <div class="sec-intro reveal">
      <div>
        <div class="sec-kicker">Mon histoire</div>
        <h2 class="sec-heading">Parcours & <em>expériences</em></h2>
      </div>
    </div>

    <div class="parcours-grid">

      <!-- FORMATIONS -->
      <div class="parcours-col reveal">
        <div class="parcours-col-title">
          <span class="parcours-icon">🎓</span> Formations
        </div>
        <div class="timeline">
          <?php foreach ($formations as $f): ?>
          <div class="timeline-item <?= $f['actuel'] ? 'actuel' : '' ?>">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
              <div class="timeline-title"><?= htmlspecialchars($f['diplome']) ?></div>
              <div class="timeline-meta">
                <?= htmlspecialchars($f['lieu']) ?> · <?= htmlspecialchars($f['annee']) ?>
              </div>
              <?php if ($f['actuel']): ?>
                <span class="timeline-badge">En cours</span>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- EXPÉRIENCES -->
      <div class="parcours-col reveal">
        <div class="parcours-col-title">
          <span class="parcours-icon">💼</span> Expériences
        </div>
        <div class="timeline">
          <?php foreach ($experiences as $exp): ?>
          <div class="timeline-item">
            <div class="timeline-dot <?= $exp['type'] === 'emploi' ? 'gold' : '' ?>"></div>
            <div class="timeline-content">
              <div class="timeline-title"><?= htmlspecialchars($exp['poste']) ?></div>
              <div class="timeline-meta">
                <?= htmlspecialchars($exp['lieu']) ?> · <?= htmlspecialchars($exp['periode']) ?>
              </div>
              <?php if (!empty($exp['detail'])): ?>
                <div class="timeline-detail"><?= htmlspecialchars($exp['detail']) ?></div>
              <?php endif; ?>
              <span class="timeline-type <?= $exp['type'] ?>"><?= $exp['type'] === 'emploi' ? 'Emploi' : 'Stage' ?></span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>

    <!-- CENTRES D'INTÉRÊT -->
    <div class="interets reveal">
      <div class="interets-title">Centres d'intérêt</div>
      <div class="interets-list">
        <?php foreach ($interets as $interet): ?>
          <div class="interet-chip">
            <span><?= $interet['icone'] ?></span>
            <?= htmlspecialchars($interet['label']) ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>
