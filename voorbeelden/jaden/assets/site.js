// Casas de Jan: small enhancements. Without JavaScript every page still works.
(function () {
  // Mobile menu
  var btn = document.querySelector('.menu-btn');
  var menu = document.getElementById('mmenu');
  if (btn && menu) {
    btn.addEventListener('click', function () {
      var open = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', open ? 'false' : 'true');
      var en = document.documentElement.lang === 'en';
      btn.setAttribute('aria-label', open ? (en ? 'Open menu' : 'Menu openen') : (en ? 'Close menu' : 'Menu sluiten'));
      menu.hidden = open;
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !menu.hidden) { menu.hidden = true; btn.setAttribute('aria-expanded', 'false'); btn.focus(); }
    });
  }

  // Before/after slider
  document.querySelectorAll('[data-ba]').forEach(function (box) {
    var input = document.getElementById(box.getAttribute('data-ba'));
    if (!input) return;
    var set = function () { box.style.setProperty('--pos', input.value + '%'); };
    input.addEventListener('input', set);
    set();
    // Dragging on the photo also works
    var drag = function (e) {
      var r = box.getBoundingClientRect();
      var x = Math.max(0, Math.min(100, ((e.clientX - r.left) / r.width) * 100));
      input.value = Math.round(x); set();
    };
    box.addEventListener('pointerdown', function (e) { drag(e); box.setPointerCapture(e.pointerId); box.onpointermove = drag; });
    box.addEventListener('pointerup', function () { box.onpointermove = null; });
  });

  // Form sent back incomplete
  if (/[?&]fout=1/.test(location.search)) {
    document.querySelectorAll('.form-error').forEach(function (p) { p.hidden = false; });
  }

  // Gallery on the house page
  document.querySelectorAll('[data-gallery]').forEach(function (g) {
    var main = g.querySelector('.gallery__main img');
    var buttons = g.querySelectorAll('.gallery__thumbs button');
    buttons.forEach(function (b) {
      b.addEventListener('click', function () {
        main.src = b.getAttribute('data-src');
        main.srcset = b.getAttribute('data-srcset');
        main.alt = b.getAttribute('data-alt');
        buttons.forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
      });
    });
  });
})();
