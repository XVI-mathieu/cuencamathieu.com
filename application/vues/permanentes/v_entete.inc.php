<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($infos['prenom'].' '.$infos['nom']) ?> — <?= htmlspecialchars($infos['titre']) ?></title>
  <meta name="description" content="Portfolio de <?= htmlspecialchars($infos['prenom'].' '.$infos['nom']) ?>, étudiant <?= htmlspecialchars($infos['formation']) ?> (<?= htmlspecialchars($infos['option']) ?>) basé à <?= htmlspecialchars($infos['ville']) ?>. Projets C#, PHP, JavaScript, SQL."/>
  <meta name="author" content="<?= htmlspecialchars($infos['prenom'].' '.$infos['nom']) ?>"/>
  <meta name="theme-color" content="#080c17"/>
  <meta property="og:type" content="website"/>
  <meta property="og:title" content="<?= htmlspecialchars($infos['prenom'].' '.$infos['nom']) ?> — <?= htmlspecialchars($infos['titre']) ?>"/>
  <meta property="og:description" content="<?= htmlspecialchars($infos['formation']) ?> <?= htmlspecialchars($infos['option']) ?> — <?= htmlspecialchars($infos['recherche']) ?>"/>
  <meta property="og:image" content="public/img/mathieu.jpg"/>
  <meta name="twitter:card" content="summary"/>
  <link rel="icon" href="public/img/logo.ico" type="image/x-icon"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="public/css/style.css?v=<?= (int) @filemtime(__DIR__ . '/../../../public/css/style.css') ?>"/>
  <script>
    /* Thème appliqué avant le rendu pour éviter le flash */
    try {
      var t = localStorage.getItem('theme');
      if (!t && window.matchMedia && matchMedia('(prefers-color-scheme: light)').matches) t = 'light';
      if (t) document.documentElement.setAttribute('data-theme', t);
    } catch (e) {}
    document.documentElement.classList.add('js');
  </script>
  <script type="application/ld+json">
  <?= json_encode([
      '@context'   => 'https://schema.org',
      '@type'      => 'Person',
      'name'       => $infos['prenom'].' '.$infos['nom'],
      'jobTitle'   => $infos['titre'],
      'email'      => $infos['email'],
      'telephone'  => $infos['tel'],
      'url'        => $infos['github'],
      'address'    => ['@type' => 'PostalAddress', 'addressLocality' => 'Sérignan', 'addressRegion' => 'Hérault', 'addressCountry' => 'FR'],
      'sameAs'     => [$infos['github']],
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>
  </script>
</head>
<body>

<a href="#apropos" class="skip-link">Aller au contenu</a>
<div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

<nav aria-label="Navigation principale">
  <a href="#top" class="nav-logo">
    <?= htmlspecialchars($infos['prenom']) ?> <em><?= htmlspecialchars($infos['nom']) ?></em>
  </a>
  <div class="nav-links" id="navLinks">
    <a href="#apropos">À propos</a>
    <a href="#projets">Projets</a>
    <a href="#parcours">Parcours</a>
    <a href="#certifications">Certifications</a>
    <a href="#competences">Compétences</a>
    <a href="#contact">Contact</a>
  </div>
  <div class="nav-right">
    <a href="public/files/CV_Mathieu_Cuenca.docx" download class="nav-cv">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
      <span>CV</span>
    </a>
    <?php if ($infos['disponible']): ?>
      <div class="nav-badge"><?= htmlspecialchars($infos['recherche']) ?></div>
    <?php endif; ?>
    <button class="theme-toggle" id="themeToggle" type="button" aria-label="Changer de thème clair/sombre" title="Thème clair / sombre">
      <svg class="ico-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
      <svg class="ico-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4.5"/><path d="M12 1.5v3M12 19.5v3M1.5 12h3M19.5 12h3M4.6 4.6l2.1 2.1M17.3 17.3l2.1 2.1M4.6 19.4l2.1-2.1M17.3 6.7l2.1-2.1" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
    </button>
    <button class="nav-burger" id="navBurger" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="navLinks">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>
<span id="top"></span>
