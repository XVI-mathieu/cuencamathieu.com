<section id="competences">
  <div class="container">

    <div class="sec-intro reveal">
      <div>
        <div class="sec-kicker">Savoir-faire</div>
        <h2 class="sec-heading">Mes <em>compétences</em></h2>
      </div>
      <div class="sec-count"><?= str_pad(array_sum(array_map('count', $competences)), 2, '0', STR_PAD_LEFT) ?></div>
    </div>

    <div class="skills-grid reveal">
      <?php foreach ($competences as $categorie => $skills): ?>
      <div class="skill-block">
        <div class="skill-cat"><?= htmlspecialchars($categorie) ?></div>
        <div class="skill-list">
          <?php foreach ($skills as $skill):
            $pct = round(($skill['niveau'] / 5) * 100);
            $labels = ['','Notions','Débutant','Intermédiaire','Avancé','Expert'];
            $label  = $labels[$skill['niveau']] ?? '';
          ?>
          <div class="skill-row">
            <div class="skill-top">
              <span class="skill-name"><?= htmlspecialchars($skill['nom']) ?></span>
              <span class="skill-lvl"><?= $label ?></span>
            </div>
            <div class="skill-track">
              <div class="skill-fill <?= htmlspecialchars($skill['type']) ?>" style="width:<?= $pct ?>%"></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>
