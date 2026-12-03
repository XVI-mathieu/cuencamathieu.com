<section class="hero" id="accueil">
  <div class="hero-left">
    <div class="hero-eyebrow"><?= htmlspecialchars($infos['titre']) ?></div>
    <h1 class="hero-name">
      <?= htmlspecialchars($infos['prenom']) ?><br/>
      <strong><?= htmlspecialchars($infos['nom']) ?></strong>
    </h1>
    <div class="hero-role" aria-label="Développeur C#, PHP et JavaScript"><span id="heroRole">Développeur C#</span><span class="caret" aria-hidden="true"></span></div>
    <p class="hero-tagline">
      Étudiant en <strong><?= htmlspecialchars($infos['formation']) ?></strong> option SLAM,
      passionné par le développement d'applications web et desktop.<br/>
      Basé à <strong><?= htmlspecialchars($infos['ville']) ?></strong> —
      disponible pour un <strong>stage ou une alternance</strong>.
    </p>
    <div class="hero-actions">
      <a href="#contact" class="btn btn-gold">Me contacter</a>
      <a href="public/files/CV_Mathieu_Cuenca.docx" download class="btn btn-cv">
        <svg viewBox="0 0 24 24"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
        Télécharger mon CV
      </a>
    </div>
    <div class="hero-chips">
      <span class="chip">C#</span>
      <span class="chip">HTML / CSS</span>
      <span class="chip">JavaScript</span>
      <span class="chip">PHP / MVC</span>
      <span class="chip">SQL</span>
      <span class="chip">Python</span>
      <span class="chip">BTS SIO SLAM</span>
    </div>
  </div>

  <div class="hero-right">
    <div class="hero-photo-wrap">
      <div class="hero-photo-frame">
        <img src="<?= htmlspecialchars($infos['photo']) ?>" alt="Photo de <?= htmlspecialchars($infos['prenom'].' '.$infos['nom']) ?>" class="hero-photo"/>
        <div class="photo-corner tl"></div>
        <div class="photo-corner tr"></div>
        <div class="photo-corner bl"></div>
        <div class="photo-corner br"></div>
      </div>
      <div class="hero-photo-badge">
        <div class="badge-dot"></div>
        <?= htmlspecialchars($infos['recherche']) ?>
      </div>
    </div>

    <div class="hero-stats-row">
      <div class="hero-stat">
        <div class="stat-big" data-count="<?= count($projets) ?>"><?= count($projets) ?></div>
        <div class="stat-lbl">Projets</div>
      </div>
      <div class="hero-stat-divider"></div>
      <div class="hero-stat">
        <div class="stat-big" data-count="<?= count($certifications) ?>"><?= count($certifications) ?></div>
        <div class="stat-lbl">Certifs</div>
      </div>
      <div class="hero-stat-divider"></div>
      <div class="hero-stat">
        <div class="stat-big" data-count="<?= count($experiences) ?>"><?= count($experiences) ?></div>
        <div class="stat-lbl">Expér.</div>
      </div>
    </div>

    <div class="hero-info-list">
      <div class="hero-info-row">
        <span class="info-k">Formation</span>
        <span class="info-v"><em><?= htmlspecialchars($infos['formation']) ?></em></span>
      </div>
      <div class="hero-info-row">
        <span class="info-k">Option</span>
        <span class="info-v"><?= htmlspecialchars($infos['option']) ?></span>
      </div>
      <div class="hero-info-row">
        <span class="info-k">Localisation</span>
        <span class="info-v"><?= htmlspecialchars($infos['ville']) ?></span>
      </div>
      <div class="hero-info-row">
        <span class="info-k">Disponibilité</span>
        <span class="info-v"><em><?= htmlspecialchars($infos['recherche']) ?></em></span>
      </div>
    </div>
  </div>
</section>
