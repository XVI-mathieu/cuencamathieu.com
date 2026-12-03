/* Petites fonctions mathématiques de la timeline (pures, sans DOM). */
(function (w) {
  'use strict';
  var C = (w.Cinema = w.Cinema || {});

  function clamp(v, a, b) {
    a = a === undefined ? 0 : a; b = b === undefined ? 1 : b;
    return v < a ? a : v > b ? b : v;
  }
  function lerp(a, b, t) { return a + (b - a) * t; }
  function smoothstep(a, b, v) { var t = clamp((v - a) / (b - a)); return t * t * (3 - 2 * t); }
  /** Progression linéaire 0→1 de p dans [a, b]. */
  function rangeProgress(p, r) { return clamp((p - r[0]) / (r[1] - r[0])); }
  /** Progression adoucie 0→1 de p dans [a, b]. */
  function ease(r, p) { return smoothstep(r[0], r[1], p); }
  /** Segment avec entrée et sortie : o = opacité (0→1→0), enter/exit = progressions adoucies. */
  function segmentInOut(p, seg) {
    var enter = ease(seg['in'], p), exit = ease(seg.out, p);
    return { enter: enter, exit: exit, o: enter * (1 - exit) };
  }

  /* prefers-reduced-motion, lu à un seul endroit. `?motion=force` (QA uniquement, jamais lié depuis la page)
     permet de tester la scène sur une machine dont l'OS réclame la réduction des animations. */
  var rmq = w.matchMedia('(prefers-reduced-motion: reduce)');
  var forced = /[?&]motion=force\b/.test(w.location.search);
  C.motion = { mq: rmq, reduced: function () { return rmq.matches && !forced; } };

  C.math = { clamp: clamp, lerp: lerp, smoothstep: smoothstep, rangeProgress: rangeProgress, ease: ease, segmentInOut: segmentInOut };
})(window);
