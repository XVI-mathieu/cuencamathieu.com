/* ═══════════════════════════════════════════════════════════════════
   CONFIGURATION DE LA SCÈNE — tout ce qu'il faut pour retimer l'expérience.
   p = progression normalisée du scroll dans la section cinématique (0 → 1).
   Les distances de scroll (3 600–5 000 px desktop, 2 800–3 200 px mobile)
   vivent dans le CSS (--travel dans cinema.css) ; le moteur les relit.
   ═══════════════════════════════════════════════════════════════════ */
(function (w) {
  'use strict';
  var C = (w.Cinema = w.Cinema || {});

  C.config = {
    /* En dessous de cette hauteur de viewport (ex. zoom navigateur 200 %), on bascule en flux normal. */
    minStageHeight: 520,

    /* Lissage exponentiel (1/s). Ignoré avec prefers-reduced-motion. epsilon = seuil de convergence. */
    smoothing: { playhead: 7, pointer: 5, epsilon: 0.00008 },

    /* Parallaxe pointeur : décalage max en px = valeur --par de chaque calque (cinema.css, 4 à 20 px). */
    parallax: { enabled: true, restAtRail: 0.35 },

    /* ── Timeline : chaque entrée est un intervalle [début, fin] de p ───────────── */
    timeline: {
      hero:       { out: [0.03, 0.10] },          // titre + intro sortent
      push:       [0.03, 0.18],                   // lent push-in vers le laptop
      open:       [0.15, 0.25],                   // le laptop s'ouvre, zoom → écran en portail
      curtain:    [0.16, 0.25],                   // les occluders s'écartent
      panelA:     { in: [0.25, 0.30], out: [0.35, 0.40] },   // « À propos » (tient 0,30–0,35)
      pass:       [0.35, 0.44],                   // le laptop passe devant la caméra…
      laptopFade: [0.38, 0.44],                   // …et s'efface
      pano:       [0.44, 0.48],                   // panorama propre, sans panneau
      panelB:     { in: [0.48, 0.58], out: [0.69, 0.74] },   // « Parcours & compétences » (tient 0,58–0,69)
      blurB:      { in: [0.48, 0.56], out: [0.69, 0.74] },   // flou + teinte + luminosité sous B
      tintRail:   [0.72, 0.90],                   // teinte de lecture sous le rail
      rail:       { fade: [0.75, 0.82], in: [0.75, 0.96] },  // le rail entre horizontalement
      ui:         [0.91, 1.00]                    // filtres, contrôles, bloc contact
    },

    /* ── Caméra ─────────────────────────────────────────────────────────────────── */
    camera: {
      pushShare: 0.24,       // part du zoom total atteinte à la fin du push-in lent
      fitWidth: 0.84,        // paysage : l'écran occupe au plus 84 % de la largeur…
      fitHeight: 0.80,       // …et 80 % de la hauteur
      coverHeight: 0.98,     // portrait : l'écran remplit la hauteur (portail plein cadre)
      maxZoom: 7,
      passScale: 1.2,        // gonflement supplémentaire du laptop quand il passe devant la caméra
      drift: 0.05,           // dérive de zoom très lente dans le panorama (0 = aucune)
      openStart: 0.4,        // le laptop est déjà entrouvert (lueur chaude visible) au premier écran
      heroOffsetY: 0
    },

    /* ── Monde : flou, luminosité, teinte ───────────────────────────────────────── */
    world: {
      blurB: 4,              // px max sous le panneau B
      dimB: 0.22,            // baisse de luminosité sous B
      desaturateB: 0.14,
      tintB: 0.30,
      tintRail: 0.22,
      /* Appareils modestes : pas de flou (fallback teinte/opacité plus forte) */
      liteTintB: 0.62
    },

    /* Position du rail avant son entrée (en % de sa largeur). */
    railStartX: 70,

    /* Géométrie de l'écran du laptop dans le cadre maître (public/img/cinema/manifest.json). */
    geometry: {
      screen: { left: 0.4646, top: 0.4483, width: 0.3729, height: 0.3533 }
    },

    /* Cibles de navigation : p exact du beat (ou 0 pour le haut). Les autres ids = sections du flux. */
    beatAnchors: {
      top: 0,
      accueil: 0,
      apropos: 0.325,      // milieu du maintien de A
      parcours: 0.635,     // milieu du maintien de B
      projets: 1,          // rail + contrôles + contact en place
      'contact-cta': 1
    },

    /* Lien actif de la navigation (scroll-spy) en mode cinématique : [p min, id nav]. */
    navSpy: [[0.20, 'apropos'], [0.465, 'parcours'], [0.745, 'projets']]
  };
})(window);
