/* ═══════════════════════════════════════════════════════════════════
   INTERFACE : en-tête, ancres, copier, retour en haut, apparitions.
   ═══════════════════════════════════════════════════════════════════ */
(function (w, d) {
  'use strict';
  var C = w.Cinema, E = C.engine;
  var header = d.getElementById('siteHeader');
  var burger = d.getElementById('navBurger');
  var navLinks = Array.prototype.slice.call(d.querySelectorAll('.nav-links a'));
  var toTop = d.getElementById('toTop');
  var progress = d.getElementById('scrollProgress');
  var toast = d.getElementById('toast');

  /* ── Menu mobile ────────────────────────────────────────────────── */
  function closeMenu() {
    header.classList.remove('open');
    burger.setAttribute('aria-expanded', 'false');
    burger.setAttribute('aria-label', 'Ouvrir le menu');
  }
  burger.addEventListener('click', function () {
    var open = header.classList.toggle('open');
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    burger.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
  });
  d.addEventListener('keydown', function (e) { if (e.key === 'Escape' && header.classList.contains('open')) { closeMenu(); burger.focus(); } });
  d.addEventListener('click', function (e) {
    if (header.classList.contains('open') && !e.target.closest('.site-header')) closeMenu();
  });

  /* ── Ancres : chaque lien mène à un beat exact ou à une section du flux ── */
  d.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey) return;
    var a = e.target.closest('a[href^="#"]');
    if (!a || a.getAttribute('href') === '#') return;
    var id = decodeURIComponent(a.hash.slice(1));
    if (id !== 'top' && !d.getElementById(id)) return;
    e.preventDefault();
    var skip = a.classList.contains('skip-link');
    if (E.scrollToId(id, skip)) {
      try { w.history.pushState(null, '', '#' + id); } catch (err) {}
      if (skip) {                                         // le skip link déplace aussi le focus
        var t = d.getElementById(id);
        if (t) { if (!t.hasAttribute('tabindex')) t.setAttribute('tabindex', '-1'); t.focus({ preventScroll: true }); }
      }
    }
    closeMenu();
  });
  toTop.addEventListener('click', function () { E.scrollToY(0); });

  /* ── Barre de progression, retour en haut, lien actif (une frame, lectures groupées) ── */
  var maxScroll = 1, ticking = false;
  function measureDoc() { maxScroll = Math.max(1, d.documentElement.scrollHeight - w.innerHeight); }
  function frame() {
    ticking = false;
    var y = w.pageYOffset;
    progress.style.setProperty('--prog', (Math.min(1, y / maxScroll)).toFixed(4));
    toTop.classList.toggle('show', y > 700);
    var cur = E.activeNav();
    navLinks.forEach(function (a) {
      var on = a.getAttribute('href') === '#' + cur;
      if (on) { if (a.getAttribute('aria-current') !== 'true') a.setAttribute('aria-current', 'true'); }
      else if (a.hasAttribute('aria-current')) a.removeAttribute('aria-current');
    });
  }
  function onScroll() { if (!ticking) { ticking = true; w.requestAnimationFrame(frame); } }
  w.addEventListener('scroll', onScroll, { passive: true });
  w.addEventListener('resize', function () { measureDoc(); onScroll(); }, { passive: true });
  w.addEventListener('load', function () { measureDoc(); onScroll(); });
  measureDoc(); onScroll();

  /* ── Copier : copie réellement, confirme visuellement et par annonce ── */
  var toastTimer = 0;
  function showToast(msg) {
    toast.textContent = msg;
    toast.classList.add('show');
    w.clearTimeout(toastTimer);
    toastTimer = w.setTimeout(function () { toast.classList.remove('show'); }, 2200);
  }
  function legacyCopy(text) {
    var ta = d.createElement('textarea');
    ta.value = text; ta.setAttribute('readonly', ''); ta.style.cssText = 'position:fixed;top:0;left:0;opacity:0';
    d.body.appendChild(ta); ta.select();
    var ok = false;
    try { ok = d.execCommand('copy'); } catch (err) {}
    d.body.removeChild(ta);
    return ok ? Promise.resolve() : Promise.reject(new Error('copy'));
  }
  function copyText(text) {
    if (w.navigator.clipboard && w.isSecureContext) return w.navigator.clipboard.writeText(text).catch(function () { return legacyCopy(text); });
    return legacyCopy(text);
  }
  d.querySelectorAll('[data-copy]').forEach(function (btn) {
    var label = btn.textContent, t = 0;
    btn.addEventListener('click', function (e) {
      e.preventDefault(); e.stopPropagation();
      var v = btn.getAttribute('data-copy');
      copyText(v).then(function () {
        showToast('Copié : ' + v);
        btn.textContent = 'Copié ✓';
        btn.classList.add('is-done');
        w.clearTimeout(t);
        t = w.setTimeout(function () { btn.textContent = label; btn.classList.remove('is-done'); }, 1800);
      }, function () { showToast('Copie impossible : sélectionnez le texte à la main'); });
    });
  });

  /* ── Apparitions et barres de compétences (jamais en reduced motion) ── */
  function setupReveals() {
    var reveals = d.querySelectorAll('.reveal'), bars = d.querySelectorAll('.skill-fill');
    if (C.motion.reduced() || !('IntersectionObserver' in w)) return;
    d.documentElement.classList.add('reveals-ready');
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('visible'); io.unobserve(en.target); }
      });
    }, { threshold: 0.07 });
    reveals.forEach(function (el) { io.observe(el); });
    var bo = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('go'); bo.unobserve(en.target); }
      });
    }, { threshold: 0.4 });
    bars.forEach(function (b) { bo.observe(b); });
  }
  setupReveals();
})(window, document);
