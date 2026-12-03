<section id="contact">
  <div class="container">
    <div class="sec-intro reveal">
      <div>
        <div class="sec-kicker">Disponible</div>
        <h2 class="sec-heading">Travaillons <em>ensemble</em></h2>
      </div>
    </div>

    <div class="contact-wrap reveal">
      <div>
        <h3 class="contact-heading">
          Une opportunité<br/>à me proposer ?
        </h3>
        <p class="contact-sub">
          Actuellement étudiant en <strong><?= htmlspecialchars($infos['formation']) ?></strong>,
          je suis à la recherche d'un <strong>stage</strong> ou d'une <strong>alternance</strong>
          en développement web ou logiciel dans la région de l'Hérault ou en remote.<br/><br/>
          N'hésitez pas à parcourir mes projets ou mon GitHub avant de me contacter.
        </p>
        <a href="mailto:<?= htmlspecialchars($infos['email']) ?>" class="btn btn-gold">
          Envoyer un email →
        </a>

        <!-- CV Download Strip -->
        <a href="public/files/CV_Mathieu_Cuenca.docx" download class="cv-strip">
          <div class="cv-strip-left">
            <div class="cv-strip-icon">📄</div>
            <div>
              <div class="cv-strip-title">Curriculum Vitæ — <?= htmlspecialchars($infos['prenom'].' '.$infos['nom']) ?></div>
              <div class="cv-strip-sub">Télécharger au format Word (.docx)</div>
            </div>
          </div>
          <div class="cv-strip-arrow">↓</div>
        </a>
      </div>

      <div class="contact-meta">
        <div class="contact-row has-copy">
          <a href="mailto:<?= htmlspecialchars($infos['email']) ?>" class="row-link">
            <div class="contact-icon">✉</div>
            <div class="contact-row-content">
              <div class="contact-row-title"><?= htmlspecialchars($infos['email']) ?></div>
              <div class="contact-row-sub">Email professionnel</div>
            </div>
          </a>
          <button type="button" class="copy-btn" data-copy="<?= htmlspecialchars($infos['email']) ?>" aria-label="Copier l'email">Copier</button>
        </div>
        <div class="contact-row has-copy">
          <a href="tel:<?= preg_replace('/\s/','',$infos['tel']) ?>" class="row-link">
            <div class="contact-icon">📞</div>
            <div class="contact-row-content">
              <div class="contact-row-title"><?= htmlspecialchars($infos['tel']) ?></div>
              <div class="contact-row-sub">Téléphone</div>
            </div>
          </a>
          <button type="button" class="copy-btn" data-copy="<?= htmlspecialchars($infos['tel']) ?>" aria-label="Copier le numéro">Copier</button>
        </div>
        <a href="<?= htmlspecialchars($infos['github']) ?>" target="_blank" rel="noopener noreferrer" class="contact-row">
          <div class="contact-icon">
            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 0C5.37 0 0 5.37 0 12c0 5.3 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0 1 12 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222 0 1.606-.015 2.896-.015 3.286 0 .322.216.694.825.576C20.565 21.795 24 17.295 24 12c0-6.63-5.37-12-12-12z"/>
            </svg>
          </div>
          <div class="contact-row-content">
            <div class="contact-row-title"><?= htmlspecialchars($infos['github_user']) ?></div>
            <div class="contact-row-sub">GitHub — Code &amp; projets</div>
          </div>
        </a>
        <div class="contact-row no-link">
          <div class="contact-icon">📍</div>
          <div class="contact-row-content">
            <div class="contact-row-title"><?= htmlspecialchars($infos['adresse']) ?></div>
            <div class="contact-row-sub">Localisation</div>
          </div>
        </div>
        <a href="public/files/CV_Mathieu_Cuenca.docx" download class="contact-row">
          <div class="contact-icon">📄</div>
          <div class="contact-row-content">
            <div class="contact-row-title">CV_Mathieu_Cuenca.docx</div>
            <div class="contact-row-sub">Télécharger mon CV</div>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>
