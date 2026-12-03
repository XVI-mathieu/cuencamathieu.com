<footer>
  <div class="footer-left">
    © <?= date('Y') ?> <span><?= htmlspecialchars($infos['prenom'] . ' ' . $infos['nom']) ?></span>
    &nbsp;·&nbsp; <?= htmlspecialchars($infos['ville']) ?>
  </div>
  <?php if ($infos['disponible']): ?>
  <div class="footer-right">
    <div class="footer-dot"></div>
    Disponible — <?= htmlspecialchars($infos['recherche']) ?>
  </div>
  <?php endif; ?>
</footer>

<button class="to-top" id="toTop" type="button" aria-label="Retour en haut">↑</button>
<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script>
(function () {
  var root = document.documentElement;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ── Apparition au scroll ──────────────────────────── */
  var reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !reduce) {
    var obs = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); }
      });
    }, { threshold: 0.07 });
    reveals.forEach(function (el) { obs.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('visible'); });
  }

  /* ── Barres de compétences : animation à l'apparition ─ */
  var bars = document.querySelectorAll('.skill-fill');
  if ('IntersectionObserver' in window && !reduce) {
    var bo = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('go'); bo.unobserve(e.target); }
      });
    }, { threshold: 0.4 });
    bars.forEach(function (b) { bo.observe(b); });
  } else {
    bars.forEach(function (b) { b.classList.add('go'); });
  }

  /* ── Rôle qui s'écrit tout seul (hero) ─────────────── */
  var roleEl = document.getElementById('heroRole');
  if (roleEl && !reduce) {
    var roles = ['Développeur C#', 'Développeur Web PHP', 'Créateur de jeux web', 'Étudiant BTS SIO SLAM'], ri = 0, ci = 0, del = false;
    (function type() {
      var w = roles[ri];
      roleEl.textContent = w.slice(0, ci);
      if (!del && ci === w.length) { del = true; return setTimeout(type, 1600); }
      if (del && ci === 0) { del = false; ri = (ri + 1) % roles.length; }
      ci += del ? -1 : 1;
      setTimeout(type, del ? 35 : 70);
    })();
  }

  /* ── Compteurs animés (hero) ───────────────────────── */
  document.querySelectorAll('[data-count]').forEach(function (el) {
    var target = parseInt(el.getAttribute('data-count'), 10);
    if (reduce || !target) { el.textContent = target; return; }
    var n = 0, step = Math.max(1, Math.ceil(target / 20));
    var iv = setInterval(function () {
      n = Math.min(target, n + step); el.textContent = n;
      if (n >= target) clearInterval(iv);
    }, 60);
  });

  /* ── Barre de progression + retour en haut + nav ───── */
  var prog = document.getElementById('scrollProgress'), toTop = document.getElementById('toTop');
  var nav = document.querySelector('nav');
  function onScroll() {
    var h = document.documentElement.scrollHeight - window.innerHeight;
    prog.style.transform = 'scaleX(' + (h > 0 ? window.scrollY / h : 0) + ')';
    toTop.classList.toggle('show', window.scrollY > 700);
    nav.classList.toggle('scrolled', window.scrollY > 10);
  }
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
  toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); });

  /* ── Lien actif dans la nav (scroll-spy) ───────────── */
  var links = document.querySelectorAll('.nav-links a');
  if ('IntersectionObserver' in window) {
    var spy = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          links.forEach(function (a) { a.classList.toggle('active', a.getAttribute('href') === '#' + e.target.id); });
        }
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    document.querySelectorAll('section[id]').forEach(function (s) { spy.observe(s); });
  }

  /* ── Menu mobile ───────────────────────────────────── */
  var burger = document.getElementById('navBurger'), menu = document.getElementById('navLinks');
  function closeMenu() { nav.classList.remove('open'); burger.setAttribute('aria-expanded', 'false'); }
  burger.addEventListener('click', function () {
    var open = nav.classList.toggle('open');
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
  menu.addEventListener('click', function (e) { if (e.target.tagName === 'A') closeMenu(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeMenu(); });

  /* ── Thème clair / sombre ──────────────────────────── */
  document.getElementById('themeToggle').addEventListener('click', function () {
    var next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
    root.setAttribute('data-theme', next);
    try { localStorage.setItem('theme', next); } catch (e) {}
    document.querySelector('meta[name="theme-color"]').setAttribute('content', next === 'light' ? '#f6f3ea' : '#080c17');
  });

  /* ── Filtres de projets ────────────────────────────── */
  var filters = document.querySelectorAll('.filter-btn'), cards = document.querySelectorAll('.project-card');
  filters.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var f = btn.getAttribute('data-filter'), shown = 0;
      filters.forEach(function (b) {
        var on = b === btn; b.classList.toggle('active', on); b.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      cards.forEach(function (c) {
        var ok = f === 'all' || c.getAttribute('data-cat') === f;
        c.hidden = !ok;
        if (ok) { shown++; c.classList.add('visible'); c.querySelector('.project-index').textContent = ('0' + shown).slice(-2); }
      });
    });
  });

  /* ── Copier l'email / téléphone ────────────────────── */
  var toast = document.getElementById('toast'), tt;
  document.querySelectorAll('[data-copy]').forEach(function (b) {
    b.addEventListener('click', function (e) {
      e.preventDefault(); e.stopPropagation();
      var v = b.getAttribute('data-copy');
      var done = function () {
        toast.textContent = 'Copié : ' + v; toast.classList.add('show');
        clearTimeout(tt); tt = setTimeout(function () { toast.classList.remove('show'); }, 2000);
      };
      if (navigator.clipboard) navigator.clipboard.writeText(v).then(done, done); else done();
    });
  });
})();
</script>
</body>
</html>
