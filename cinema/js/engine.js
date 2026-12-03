/* ═══════════════════════════════════════════════════════════════════
   MOTEUR DE SCROLL
   scroll → p (0..1) → playhead lissé → variables CSS sur le stage.
   Le CSS possède les transforms finaux ; ce fichier n'écrit que des variables
   (et la chaîne de filtre du monde). Aucune lecture de layout dans la boucle :
   la géométrie est mesurée au resize et au chargement, puis mise en cache.
   Timeline réversible et déterministe : render(p) ne dépend que de p et du pointeur.
   ═══════════════════════════════════════════════════════════════════ */
(function (w, d) {
  'use strict';
  var C = w.Cinema, CFG = C.config, TL = CFG.timeline, M = C.math;
  var clamp = M.clamp, lerp = M.lerp, ease = M.ease, seg = M.segmentInOut;

  /* ── Sélecteurs ─────────────────────────────────────────────────── */
  var root = d.documentElement;
  var section = d.querySelector('[data-cinematic]');
  var stage = d.getElementById('stage');
  var frame = d.getElementById('frame');
  var world = stage.querySelector('.world');
  var beatEls = {};
  stage.querySelectorAll('[data-beat]').forEach(function (el) { beatEls[el.getAttribute('data-beat')] = el; });
  var finePointerMQ = w.matchMedia('(pointer: fine)');

  var tintEl = stage.querySelector('.tint');
  /* Les variables de caméra vivent sur .world (pas sur le stage) : ainsi un changement par frame
     n'invalide pas le style du rail, des cartes et des panneaux. */
  var WORLD_VARS = ['--zoom', '--camx', '--camy', '--open', '--curtain', '--pass', '--laptop-o', '--world-filter', '--mx', '--my'];
  var BEAT_VARS = ['--o', '--y', '--x', '--ui-o'];

  /* Appareils modestes : pas de flou plein écran (?lite=1 / ?lite=0 pour forcer). */
  var lite = (function () {
    var q = /[?&]lite=(\d)/.exec(w.location.search);
    if (q) return q[1] === '1';
    var n = w.navigator;
    return (n.deviceMemory && n.deviceMemory <= 4) || (n.hardwareConcurrency && n.hardwareConcurrency <= 4);
  })();

  /* ── État ───────────────────────────────────────────────────────── */
  var S = {
    active: false, visible: true,
    target: 0, playhead: 0,
    mx: 0, my: 0, tmx: 0, tmy: 0,
    raf: 0, last: 0,
    geo: null
  };
  var scrollAnim = null;

  /* ── Écriture de variables (avec cache : pas de réécriture inutile) ── */
  function setVar(el, name, value) {
    var c = el._cv || (el._cv = {});
    var v = typeof value === 'number' ? String(Math.round(value * 10000) / 10000) : value;
    if (c[name] === v) return;
    c[name] = v;
    el.style.setProperty(name, v);
  }
  function clearVars(el, names) {
    el._cv = {};
    names.forEach(function (n) { el.style.removeProperty(n); });
  }
  function toggle(el, cls, on) { if (el.classList.contains(cls) !== on) el.classList.toggle(cls, on); }

  /* ── Mesure : géométrie mise en cache ───────────────────────────── */
  function measure() {
    var vw = w.innerWidth;
    var vh = world.offsetHeight;                       // hauteur du stage (100svh)
    var fw = frame.offsetWidth, fh = frame.offsetHeight;
    var fl = frame.offsetLeft, ft = frame.offsetTop;   // CSS sans transform : offsets exacts
    var sc = CFG.geometry.screen, cam = CFG.camera;
    var sw = fw * sc.width, sh = fh * sc.height;                       // écran du laptop à zoom 1 (px)
    var scx = fl + fw * (sc.left + sc.width / 2);
    var scy = ft + fh * (sc.top + sc.height / 2);
    var portrait = vw / vh <= 1;                                       // même seuil que le @media du CSS
    var zFit = Math.min(vw * cam.fitWidth / sw, vh * cam.fitHeight / sh);
    var zCover = Math.max(vw / sw, vh * cam.coverHeight / sh);
    var zMax = clamp(portrait ? zCover : zFit, 1.5, cam.maxZoom);
    var rect = section.getBoundingClientRect();
    var top = rect.top + w.pageYOffset;
    S.geo = {
      vw: vw, vh: vh, zMax: zMax, z1: 1 + (zMax - 1) * cam.pushShare,
      panX: vw / 2 - scx, panY: vh / 2 - scy + cam.heroOffsetY,
      top: top, travel: Math.max(1, section.offsetHeight - stage.offsetHeight),
      stageH: stage.offsetHeight,
      docH: d.documentElement.scrollHeight,
      flow: flowTargets()
    };
    setVar(stage, '--scr-w', Math.min(sw * zMax, vw) + 'px');
    setVar(stage, '--scr-h', Math.min(sh * zMax, vh) + 'px');
  }

  function absTop(el) { return el.getBoundingClientRect().top + w.pageYOffset; }

  /* Sections suivantes (flux) et leur lien de navigation, pour le scroll-spy. */
  function flowTargets() {
    var map = [
      ['apropos-detail', 'apropos'], ['parcours-detail', 'parcours'],
      ['certifications', 'certifications'], ['competences', 'competences'], ['contact', 'contact']
    ];
    if (!S.active) map = [['apropos', 'apropos'], ['parcours', 'parcours'], ['projets', 'projets']].concat(map);
    return map.map(function (m) { return { top: absTop(d.getElementById(m[0])), nav: m[1] }; });
  }

  /* ── Rendu : p → variables CSS ──────────────────────────────────── */
  function render(p) {
    var g = S.geo, cam = CFG.camera, wd = CFG.world;
    var sPush = ease(TL.push, p), sOpen = ease(TL.open, p), sPass = ease(TL.pass, p);

    /* Caméra : push lent, portail sur l'écran, puis retour au panorama (+ dérive minime) */
    var zoom = 1 + (g.z1 - 1) * sPush + (g.zMax - g.z1) * sOpen - (g.zMax - 1) * sPass
      + cam.drift * M.rangeProgress(p, [TL.pano[0], 1]);
    var k = clamp((zoom - 1) / (g.zMax - 1));            // 0 = vue d'ensemble, 1 = écran centré
    setVar(world, '--zoom', zoom);
    setVar(world, '--camx', g.panX * k);
    setVar(world, '--camy', g.panY * k);
    setVar(world, '--open', cam.openStart + (1 - cam.openStart) * sOpen);
    setVar(world, '--curtain', ease(TL.curtain, p));
    setVar(world, '--pass', cam.passScale * sPass);
    setVar(world, '--laptop-o', 1 - ease(TL.laptopFade, p));

    /* Monde : flou accompagnant le focus, teinte et luminosité mesurées */
    var A = seg(p, TL.panelA), B = seg(p, TL.panelB), BL = seg(p, TL.blurB);
    var blur = lite ? 0 : wd.blurB * BL.o;
    var tint = Math.max((lite ? wd.liteTintB : wd.tintB) * BL.o, wd.tintRail * ease(TL.tintRail, p));
    var filter = (blur > 0.05 || BL.o > 0.01)
      ? 'blur(' + blur.toFixed(2) + 'px) brightness(' + (1 - wd.dimB * BL.o).toFixed(3) + ') saturate(' + (1 - wd.desaturateB * BL.o).toFixed(3) + ')'
      : 'none';
    setVar(tintEl, '--tint', tint);
    setVar(world, '--world-filter', filter);

    /* Parallaxe pointeur, atténuée quand le rail prend la main */
    var pr = lerp(1, CFG.parallax.restAtRail, ease(TL.rail['in'], p));
    setVar(world, '--mx', S.mx * pr);
    setVar(world, '--my', S.my * pr);

    /* Texte narratif : opacité + petite translation, indépendants des images */
    var hOut = ease(TL.hero.out, p);
    beat('hero', 1 - hOut, -hOut * 18);
    beat('a', A.o, (1 - A.enter) * 22 - A.exit * 16);
    beat('b', B.o, (1 - B.enter) * 22 - B.exit * 16);

    var rIn = ease(TL.rail['in'], p), rail = beatEls.rail;
    setVar(rail, '--o', ease(TL.rail.fade, p));
    setVar(rail, '--x', (1 - rIn) * CFG.railStartX);
    var ui = ease(TL.ui, p);
    setVar(rail, '--ui-o', ui);
    toggle(rail, 'is-live', ease(TL.rail.fade, p) > 0.02);
    toggle(rail, 'ui-live', ui > 0.3);
  }

  function beat(id, o, y) {
    var el = beatEls[id];
    setVar(el, '--o', o);
    setVar(el, '--y', y);
    toggle(el, 'is-live', o > 0.02);
  }

  /* ── Boucle rAF : s'arrête dès convergence ──────────────────────── */
  function requestFrame() { if (!S.raf) S.raf = w.requestAnimationFrame(tick); }

  function tick(now) {
    S.raf = 0;
    if (!S.active) return;
    var dt = Math.min(0.05, S.last ? (now - S.last) / 1000 : 0.016);
    S.last = now;
    var sm = CFG.smoothing, eps = sm.epsilon, reduce = C.motion.reduced();

    var busy = false;
    if (reduce || !S.visible) {
      S.playhead = S.target;
    } else {
      S.playhead += (S.target - S.playhead) * (1 - Math.exp(-sm.playhead * dt));
      if (Math.abs(S.target - S.playhead) < eps) S.playhead = S.target; else busy = true;
    }
    if (reduce) { S.mx = S.my = 0; } else {
      var kp = 1 - Math.exp(-sm.pointer * dt);
      S.mx += (S.tmx - S.mx) * kp; S.my += (S.tmy - S.my) * kp;
      if (Math.abs(S.tmx - S.mx) < 0.001 && Math.abs(S.tmy - S.my) < 0.001) { S.mx = S.tmx; S.my = S.tmy; } else busy = true;
    }
    render(S.playhead);
    if (busy) requestFrame(); else S.last = 0;
  }

  /* ── Scroll → cible ─────────────────────────────────────────────── */
  function updateTarget() {
    S.target = S.geo ? clamp((w.pageYOffset - S.geo.top) / S.geo.travel) : 0;
  }
  function onScroll() { if (S.active) { updateTarget(); requestFrame(); } }

  function onPointerMove(e) {
    if (!S.active || C.motion.reduced() || !CFG.parallax.enabled || !S.visible) return;
    if (e.pointerType === 'touch') return;
    S.tmx = clamp((e.clientX / w.innerWidth - 0.5) * 2, -1, 1);
    S.tmy = clamp((e.clientY / w.innerHeight - 0.5) * 2, -1, 1);
    requestFrame();
  }
  function onPointerLeave() { S.tmx = S.tmy = 0; requestFrame(); }

  /* ── Navigation ─────────────────────────────────────────────────── */
  function headerH() { return d.getElementById('siteHeader').offsetHeight; }

  /** Position de scroll (px) d'une ancre : beat de la timeline ou section du flux. */
  function yFor(id) {
    if (id === 'top' || id === '') return 0;
    if (S.active && CFG.beatAnchors.hasOwnProperty(id)) return Math.round(S.geo.top + CFG.beatAnchors[id] * S.geo.travel);
    var el = d.getElementById(id);
    if (!el) return null;
    return Math.max(0, Math.round(absTop(el) - headerH() + (id === 'contact' || el.classList.contains('flow') ? 1 : 0)));
  }

  function cancelScrollAnim() { if (scrollAnim) { w.cancelAnimationFrame(scrollAnim.raf); scrollAnim = null; } }
  ['wheel', 'touchstart', 'keydown', 'pointerdown'].forEach(function (ev) {
    w.addEventListener(ev, cancelScrollAnim, { passive: true });
  });

  /** Défile vers y : trajet continu (la caméra traverse le monde) ou saut immédiat. */
  function scrollToY(y, instant) {
    cancelScrollAnim();
    var y0 = w.pageYOffset, dist = y - y0;
    if (instant || C.motion.reduced() || Math.abs(dist) < 4) {
      w.scrollTo(0, y);
      if (S.active) { updateTarget(); S.playhead = S.target; render(S.playhead); }
      return;
    }
    var dur = clamp(Math.abs(dist) / 3.2, 500, 1500), t0 = performance.now();
    scrollAnim = { raf: 0 };
    (function step(now) {
      var t = clamp((now - t0) / dur);
      var e = t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
      w.scrollTo(0, y0 + dist * e);
      if (t < 1 && scrollAnim) scrollAnim.raf = w.requestAnimationFrame(step); else scrollAnim = null;
    })(t0);
  }

  function scrollToId(id, instant) {
    var y = yFor(id);
    if (y === null) return false;
    scrollToY(y, instant);
    return true;
  }

  /** Lien actif de la navigation selon la position courante. */
  function activeNav() {
    if (!S.geo) return null;
    var y = w.pageYOffset;
    if (S.active && y < S.geo.top + S.geo.travel + S.geo.stageH * 0.5) {
      var id = null, spy = CFG.navSpy;
      for (var i = 0; i < spy.length; i++) if (S.target >= spy[i][0]) id = spy[i][1];
      return id;
    }
    var line = y + headerH() + w.innerHeight * 0.35, cur = null;
    S.geo.flow.forEach(function (f) { if (f.top <= line) cur = f.nav; });
    return cur;
  }

  /* Le clavier atteint un élément d'un beat invisible : on amène la caméra à ce beat. */
  function onFocusIn(e) {
    if (!S.active) return;
    var el = e.target.closest && e.target.closest('[data-beat]');
    if (!el || el.classList.contains('is-live')) return;
    var key = el.getAttribute('data-beat');
    var id = key === 'hero' ? 'top' : el.id;
    scrollToId(id, true);
  }

  /* ── Modes : cinématique ↔ flux normal ──────────────────────────── */
  function shouldRun() {
    return !C.motion.reduced() && w.innerHeight >= CFG.minStageHeight && !!w.IntersectionObserver;
  }

  function enter() {
    S.active = true;
    root.classList.add('cinematic');
    measure();
    updateTarget();
    S.playhead = S.target;
    render(S.playhead);
  }
  function exit() {
    S.active = false;
    root.classList.remove('cinematic');
    clearVars(world, WORLD_VARS);
    clearVars(tintEl, ['--tint']);
    clearVars(stage, ['--scr-w', '--scr-h']);
    Object.keys(beatEls).forEach(function (k) {
      clearVars(beatEls[k], BEAT_VARS);
      beatEls[k].classList.remove('is-live', 'ui-live');
    });
    S.geo = null;
    S.geo = { top: 0, travel: 1, stageH: 0, flow: flowTargets() };
  }

  function evaluate() {
    var run = shouldRun();
    if (run && !S.active) enter();
    else if (run && S.active) { measure(); updateTarget(); requestFrame(); }
    else if (!run && S.active) exit();
    else if (!run) { S.geo = { top: 0, travel: 1, stageH: 0, flow: flowTargets() }; }
    root.classList.toggle('flow-mode', !S.active);
  }

  var resizeRaf = 0;
  function onResize() {
    if (resizeRaf) return;
    resizeRaf = w.requestAnimationFrame(function () { resizeRaf = 0; evaluate(); });
  }

  /* ── Chargement : barrière image.decode() avant de révéler la scène ── */
  function whenImagesReady() {
    var imgs = Array.prototype.slice.call(d.querySelectorAll('.world img, .vignette'));
    var decoded = Promise.all(imgs.map(function (img) {
      return (img.decode ? img.decode() : Promise.resolve()).catch(function () {});
    }));
    var timeout = new Promise(function (res) { w.setTimeout(res, 3500); });
    return Promise.race([decoded, timeout]);
  }

  function init() {
    if ('scrollRestoration' in w.history) w.history.scrollRestoration = 'manual';
    evaluate();
    w.addEventListener('scroll', onScroll, { passive: true });
    w.addEventListener('resize', onResize, { passive: true });
    w.addEventListener('pointermove', onPointerMove, { passive: true });
    d.documentElement.addEventListener('mouseleave', onPointerLeave);
    d.addEventListener('focusin', onFocusIn);
    C.motion.mq.addEventListener('change', evaluate);
    finePointerMQ.addEventListener && finePointerMQ.addEventListener('change', function () { if (!finePointerMQ.matches) onPointerLeave(); });

    /* Pas d'animation hors écran : la section sort du viewport → on ne rend plus que l'état final. */
    new IntersectionObserver(function (entries) {
      S.visible = entries[0].isIntersecting;
      if (S.visible) requestFrame();
    }, { rootMargin: '10% 0px' }).observe(section);

    whenImagesReady().then(function () {
      root.classList.add('is-ready');
      evaluate();                                    // géométrie finale (polices, images)
      if (w.location.hash.length > 1) scrollToId(decodeURIComponent(w.location.hash.slice(1)), true);
      else if (S.active) { updateTarget(); S.playhead = S.target; render(S.playhead); }
    });
    if (d.fonts && d.fonts.ready) d.fonts.ready.then(function () { evaluate(); });
    w.addEventListener('load', function () { evaluate(); });
    w.addEventListener('hashchange', function () {
      var id = decodeURIComponent(w.location.hash.slice(1));
      scrollToId(id, C.motion.reduced());
    });
  }

  C.engine = {
    init: init,
    isCinematic: function () { return S.active; },
    progress: function () { return S.target; },
    yFor: yFor,
    /** Position de scroll (px) de la progression p : sert à la QA et aux ancres de beats. */
    yForProgress: function (p) { return S.geo ? Math.round(S.geo.top + clamp(p) * S.geo.travel) : 0; },
    scrollToId: scrollToId,
    scrollToY: scrollToY,
    activeNav: activeNav,
    /* Pour la QA : fixe p sans passer par le scroll */
    debugSetProgress: function (p) { S.target = S.playhead = clamp(p); render(S.playhead); }
  };

  init();
})(window, document);
