/* =====================================================================
   AppServicios — animations.js
   Vanilla JS, sin dependencias obligatorias. Se apoya en animations.css.
   ===================================================================== */
(function () {
  'use strict';

  var prefersReducedMotion = window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------------- 1. RIPPLE EN BOTONES ---------------- */
  document.addEventListener('click', function (e) {
    if (prefersReducedMotion) return;
    var btn = e.target.closest('.btn');
    if (!btn) return;

    var rect = btn.getBoundingClientRect();
    var size = Math.max(rect.width, rect.height);
    var ripple = document.createElement('span');
    ripple.className = 'ripple';
    ripple.style.width = ripple.style.height = size + 'px';
    ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
    ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';

    btn.appendChild(ripple);
    ripple.addEventListener('animationend', function () {
      ripple.remove();
    });
  });

  /* ---------------- 2. SPINNER EN BOTONES AL ENVIAR FORMULARIOS ---------------- */
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!(form instanceof HTMLFormElement)) return;
    if (typeof form.checkValidity === 'function' && !form.checkValidity()) return;

    var submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
    if (submitBtn && !submitBtn.classList.contains('is-loading')) {
      submitBtn.classList.add('is-loading');
      submitBtn.setAttribute('aria-busy', 'true');
      // Si algo interrumpe la navegación (ej. error de validación del navegador
      // en otro campo), liberamos el botón a los 8s para no dejarlo trabado.
      setTimeout(function () {
        submitBtn.classList.remove('is-loading');
      }, 8000);
    }
  });

  /* ---------------- 3. BARRA DE PROGRESO AL NAVEGAR ---------------- */
  var bar = document.createElement('div');
  bar.id = 'page-loader-bar';
  document.body.appendChild(bar);

  function startBar() {
    bar.classList.add('is-active');
    bar.style.width = '0%';
    requestAnimationFrame(function () {
      bar.style.width = '75%';
    });
  }

  document.addEventListener('click', function (e) {
    var link = e.target.closest('a[href]');
    if (!link) return;
    if (link.target === '_blank' || link.hasAttribute('download')) return;
    if (link.href.indexOf('#') !== -1 && link.href.split('#')[0] === window.location.href.split('#')[0]) return;
    if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey) return;
    startBar();
  });

  document.addEventListener('submit', function (e) {
    if (e.target instanceof HTMLFormElement) startBar();
  });

  window.addEventListener('pageshow', function () {
    bar.style.width = '100%';
    setTimeout(function () {
      bar.classList.remove('is-active');
      bar.style.width = '0%';
    }, 200);
  });

  /* ---------------- 4. ENTRADA ESCALONADA (cards / filas de tabla) ---------------- */
  var staggered = document.querySelectorAll('.card, .table tbody tr');
  staggered.forEach(function (el, i) {
    el.style.setProperty('--i', Math.min(i, 12));
  });

  /* ---------------- 5. AUTOANIMATE (opcional, progresivo) ----------------
     Se aplica sobre contenedores que puedan sumar/quitar elementos de forma
     dinámica en el futuro (grillas filtradas por JS, listas con alta/baja
     sin recargar la página). Si el contenedor no existe, no hace nada. */
  function enhanceWithAutoAnimate(selector) {
    var el = document.querySelector(selector);
    if (!el) return;
    import('https://cdn.jsdelivr.net/npm/@formkit/auto-animate@0.8.1/index.js')
      .then(function (mod) {
        mod.default(el);
      })
      .catch(function () {
        /* Si no hay conexión a la CDN, la página sigue funcionando igual */
      });
  }

  enhanceWithAutoAnimate('#catalogoGrid');
  enhanceWithAutoAnimate('#tablaPendientesDocs tbody');
  enhanceWithAutoAnimate('#tablaPerfilesPendientes tbody');
})();
