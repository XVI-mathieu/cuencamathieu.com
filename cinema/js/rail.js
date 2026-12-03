/* ═══════════════════════════════════════════════════════════════════
   RAIL DE PROJETS
   Les cartes sont du HTML statique (généré depuis cinema/data/projects.json par
   tools/render_projects.py). Ce module ajoute : filtres, précédent/suivant,
   drag souris, clavier et annonce « Projet n sur N » (aria-live polie).
   Le défilement natif (scroll-snap + swipe tactile) reste la base : sans JS le
   rail défile quand même. Pas de boucle infinie : les boutons se désactivent aux extrémités.
   ═══════════════════════════════════════════════════════════════════ */
(function (w, d) {
  'use strict';
  var viewport = d.getElementById('railViewport');
  if (!viewport) return;
  var track = d.getElementById('railTrack');
  var prev = d.getElementById('railPrev'), next = d.getElementById('railNext');
  var status = d.getElementById('railStatus');
  var filterBtns = Array.prototype.slice.call(d.querySelectorAll('.filter-btn'));
  var cards = Array.prototype.slice.call(track.children);
  var announceTimer = 0, raf = 0, lastText = '';

  function visibleCards() { return cards.filter(function (c) { return !c.hidden; }); }
  function pad() { return parseFloat(w.getComputedStyle(viewport).paddingLeft) || 0; }
  function overflows() { return viewport.scrollWidth > viewport.clientWidth + 2; }
  function atEnd() { return viewport.scrollLeft + viewport.clientWidth >= viewport.scrollWidth - 2; }
  function behavior() { return w.Cinema.motion.reduced() ? 'auto' : 'smooth'; }

  /* Carte courante : la plus proche du bord gauche ; la dernière quand on est en butée. */
  function currentIndex() {
    var list = visibleCards();
    if (!list.length) return -1;
    if (overflows() && atEnd()) return list.length - 1;
    var x = viewport.scrollLeft + pad(), best = 0, bd = Infinity;
    list.forEach(function (c, i) {
      var dd = Math.abs(c.offsetLeft - x);
      if (dd < bd) { bd = dd; best = i; }
    });
    return best;
  }

  function scrollToCard(card) {
    viewport.scrollTo({ left: Math.max(0, card.offsetLeft - pad()), behavior: behavior() });
  }

  /* Pas relatif à la position réelle : près de la butée, « précédent » revient bien d'une carte. */
  function step(dir) {
    var list = visibleCards(), left = viewport.scrollLeft, tol = 4, target = null;
    if (dir > 0) {
      for (var i = 0; i < list.length; i++) if (list[i].offsetLeft - pad() > left + tol) { target = list[i]; break; }
    } else {
      for (var j = list.length - 1; j >= 0; j--) if (list[j].offsetLeft - pad() < left - tol) { target = list[j]; break; }
    }
    if (target) scrollToCard(target);
  }
  function goToEdge(last) {
    var list = visibleCards();
    if (list.length) scrollToCard(list[last ? list.length - 1 : 0]);
  }

  function say(text, immediate) {
    if (text === lastText) return;
    lastText = text;
    w.clearTimeout(announceTimer);
    if (immediate) { status.textContent = text; return; }
    announceTimer = w.setTimeout(function () { status.textContent = text; }, 220);
  }

  function update() {
    raf = 0;
    var list = visibleCards(), i = currentIndex();
    prev.disabled = !list.length || viewport.scrollLeft <= 2;
    next.disabled = !list.length || !overflows() || atEnd();
    if (i >= 0) say('Projet ' + (i + 1) + ' sur ' + list.length);
  }
  function requestUpdate() { if (!raf) raf = w.requestAnimationFrame(update); }

  /* ── Boutons, clavier ───────────────────────────────────────────── */
  prev.addEventListener('click', function () { step(-1); });
  next.addEventListener('click', function () { step(1); });
  viewport.addEventListener('scroll', requestUpdate, { passive: true });
  w.addEventListener('resize', requestUpdate, { passive: true });

  viewport.addEventListener('keydown', function (e) {
    if (e.altKey || e.ctrlKey || e.metaKey) return;
    if (e.key === 'ArrowRight') { step(1); e.preventDefault(); }
    else if (e.key === 'ArrowLeft') { step(-1); e.preventDefault(); }
    else if (e.key === 'Home' && e.target === viewport) { goToEdge(false); e.preventDefault(); }
    else if (e.key === 'End' && e.target === viewport) { goToEdge(true); e.preventDefault(); }
  });

  /* ── Drag à la souris (le swipe tactile est natif) ──────────────── */
  var drag = null, moved = false;
  viewport.addEventListener('pointerdown', function (e) {
    if (e.pointerType !== 'mouse' || e.button !== 0) return;
    drag = { x: e.clientX, left: viewport.scrollLeft, id: e.pointerId, on: false };
    moved = false;
  });
  viewport.addEventListener('pointermove', function (e) {
    if (!drag || e.pointerId !== drag.id) return;
    var dx = e.clientX - drag.x;
    if (!drag.on && Math.abs(dx) > 6) {
      drag.on = true; moved = true;
      viewport.classList.add('dragging');
      try { viewport.setPointerCapture(e.pointerId); } catch (err) {}
    }
    if (drag.on) viewport.scrollLeft = drag.left - dx;
  });
  function endDrag(e) {
    if (!drag || e.pointerId !== drag.id) return;
    var wasOn = drag.on;
    drag = null;
    viewport.classList.remove('dragging');
    if (wasOn) { var list = visibleCards(), ci = currentIndex(); if (ci >= 0) scrollToCard(list[ci]); }
  }
  viewport.addEventListener('pointerup', endDrag);
  viewport.addEventListener('pointercancel', endDrag);
  viewport.addEventListener('click', function (e) {          // un drag ne doit pas déclencher le lien survolé
    if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; }
  }, true);

  /* ── Filtres : conservent le mapping du site, ramènent à la première carte ── */
  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var f = btn.getAttribute('data-filter'), shown = 0;
      filterBtns.forEach(function (b) {
        var on = b === btn;
        b.classList.toggle('active', on);
        b.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      cards.forEach(function (c) {
        var ok = f === 'all' || c.getAttribute('data-cat') === f;
        c.hidden = !ok;
        if (ok) { shown++; c.querySelector('.card-index').textContent = ('0' + shown).slice(-2); }
      });
      viewport.scrollTo({ left: 0, behavior: 'auto' });
      lastText = '';
      say(btn.textContent.trim() + ' : ' + shown + (shown > 1 ? ' projets' : ' projet'), true);
      requestUpdate();
    });
  });

  update();
  w.addEventListener('load', requestUpdate);
})(window, document);
