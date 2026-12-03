<section id="apropos">
  <div class="container">
    <div class="sec-intro reveal">
      <div>
        <div class="sec-kicker">Qui suis-je ?</div>
        <h2 class="sec-heading">À <em>propos</em></h2>
      </div>
    </div>

    <div class="about-grid">
      <div class="about-text reveal">
        <p class="about-lead">
          Je m'appelle <strong><?= htmlspecialchars($infos['prenom']) ?></strong>, j'ai grandi à Sérignan et je me suis lancé dans l'informatique par <em>curiosité</em> :
          à force de vouloir comprendre comment fonctionnent les jeux et les sites que j'utilisais, j'ai fini par vouloir en construire moi-même.
        </p>
        <p>
          Aujourd'hui en <strong><?= htmlspecialchars($infos['formation']) ?></strong>, je conçois des applications Windows en C#, des sites web en PHP (MVC, POO)
          et des jeux jouables en ligne. J'aime les projets concrets, que l'on peut ouvrir, tester et améliorer — comme l'application de gestion de bons plans
          réalisée en stage chez ADSL Informatique.
        </p>
        <p>
          Sportif (handball, vélo) et habitué du travail en équipe, j'apprécie autant la rigueur d'un code propre que l'énergie d'un projet mené à plusieurs.
        </p>
        <div class="about-cta">
          <a href="#projets" class="btn btn-gold">Voir mes projets</a>
          <a href="#contact" class="btn btn-ghost">Me contacter</a>
        </div>
      </div>

      <div class="about-cards">
        <?php foreach (M_Portfolio::getAtouts() as $a): ?>
        <div class="about-card reveal">
          <div class="about-card-icon"><?= $a['icone'] ?></div>
          <div>
            <div class="about-card-title"><?= htmlspecialchars($a['titre']) ?></div>
            <div class="about-card-desc"><?= htmlspecialchars($a['texte']) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
