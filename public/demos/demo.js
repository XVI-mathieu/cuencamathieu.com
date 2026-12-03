/* Thème clair / sombre des démos — partage le choix du portfolio (clé « theme ») */
(function () {
  var root = document.documentElement;
  var t = null;
  try { t = localStorage.getItem('theme'); } catch (e) {}
  if (!t) t = (window.matchMedia && matchMedia('(prefers-color-scheme: light)').matches) ? 'light' : 'dark';
  root.setAttribute('data-theme', t);

  document.addEventListener('DOMContentLoaded', function () {
    var b = document.getElementById('themeToggle');
    if (!b) return;
    function label() {
      var light = root.getAttribute('data-theme') === 'light';
      b.textContent = light ? '☀' : '☾';
      b.setAttribute('aria-label', light ? 'Passer en mode sombre' : 'Passer en mode clair');
      b.title = b.getAttribute('aria-label');
    }
    label();
    b.addEventListener('click', function () {
      var next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
      root.setAttribute('data-theme', next);
      try { localStorage.setItem('theme', next); } catch (e) {}
      label();
    });
  });
})();
