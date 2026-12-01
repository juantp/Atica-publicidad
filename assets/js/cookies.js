/* ATICA — gestor de consentimiento de cookies (sin dependencias)
   Guarda la decisión en la cookie "atica_consent" durante 12 meses y solo carga
   analítica, publicidad o contenido externo si el visitante lo ha aceptado. */
(function () {
  'use strict';
  var CFG = window.ATICA_COOKIES || { v: 1, ga: '', meta: '' };
  var NAME = 'atica_consent';
  var CATS = ['analytics', 'marketing', 'external'];
  var banner = document.querySelector('[data-ck-banner]');
  var modal = document.querySelector('[data-ck-modal]');
  if (!banner || !modal) return;

  function read() {
    var m = document.cookie.match(new RegExp('(?:^|; )' + NAME + '=([^;]*)'));
    if (!m) return null;
    try { var c = JSON.parse(decodeURIComponent(m[1])); return c.v === CFG.v ? c : null; } catch (e) { return null; }
  }
  function write(choice) {
    var c = { v: CFG.v, id: (read() || {}).id || Math.random().toString(36).slice(2) + Date.now().toString(36), date: new Date().toISOString() };
    CATS.forEach(function (k) { c[k] = !!choice[k]; });
    document.cookie = NAME + '=' + encodeURIComponent(JSON.stringify(c)) + '; Max-Age=' + (365 * 24 * 3600) + '; Path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
    // Registro del consentimiento (prueba exigida por el RGPD)
    try { navigator.sendBeacon('/consent.php', new Blob([JSON.stringify(c)], { type: 'application/json' })); } catch (e) {}
    return c;
  }
  function removeCookies(prefixes) {
    document.cookie.split('; ').forEach(function (kv) {
      var k = kv.split('=')[0];
      if (prefixes.some(function (p) { return k.indexOf(p) === 0; })) {
        var host = location.hostname, parts = host.split('.');
        [host, '.' + host, '.' + parts.slice(-2).join('.')].forEach(function (d) { document.cookie = k + '=; Max-Age=0; Path=/; Domain=' + d; });
        document.cookie = k + '=; Max-Age=0; Path=/';
      }
    });
  }

  var loaded = {};
  function apply(c) {
    // Modo de consentimiento de Google
    if (window.gtag) gtag('consent', 'update', {
      analytics_storage: c.analytics ? 'granted' : 'denied',
      ad_storage: c.marketing ? 'granted' : 'denied', ad_user_data: c.marketing ? 'granted' : 'denied', ad_personalization: c.marketing ? 'granted' : 'denied'
    });
    // Google Tag Manager: solo si acepta análisis o publicidad (GA4 se configura dentro de GTM)
    if ((c.analytics || c.marketing) && CFG.gtm && !loaded.gtm) {
      loaded.gtm = true;
      window.dataLayer.push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
      var g = document.createElement('script'); g.async = true; g.src = 'https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(CFG.gtm);
      document.head.appendChild(g);
    }
    // Google Analytics 4 directo (solo si no se usa Tag Manager)
    if (c.analytics && CFG.ga && !CFG.gtm && !loaded.ga) {
      loaded.ga = true;
      var s = document.createElement('script'); s.async = true; s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(CFG.ga);
      document.head.appendChild(s); gtag('js', new Date()); gtag('config', CFG.ga, { anonymize_ip: true });
    }
    if (!c.analytics) removeCookies(['_ga', '_gid', '_gat']);
    window.dataLayer.push({ event: 'cookie_consent_update', consent_analytics: !!c.analytics, consent_marketing: !!c.marketing });
    // Píxel de Meta
    if (c.marketing && CFG.meta && !loaded.meta) {
      loaded.meta = true;
      !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
      fbq('init', CFG.meta); fbq('track', 'PageView');
    }
    if (!c.marketing) removeCookies(['_fbp', '_fbc', '_gcl']);
    // Contenido de terceros: el mapa se carga solo
    if (c.external) { var mb = document.querySelector('[data-map-load]'); if (mb) mb.click(); }
    document.documentElement.classList.toggle('ck-external', !!c.external);
  }

  function showBanner() { banner.hidden = false; requestAnimationFrame(function () { banner.classList.add('is-in'); }); document.body.classList.add('ck-open'); }
  function hideBanner() { banner.classList.remove('is-in'); document.body.classList.remove('ck-open'); setTimeout(function () { banner.hidden = true; }, 400); }
  function openModal() {
    var c = read() || {};
    CATS.forEach(function (k) { modal.querySelector('[name="' + k + '"]').checked = !!c[k]; });
    if (modal.showModal) modal.showModal(); else modal.setAttribute('open', '');
  }
  function closeModal() { if (modal.close) modal.close(); else modal.removeAttribute('open'); }
  function decide(choice) { var c = write(choice); apply(c); hideBanner(); closeModal(); }

  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-ck], [data-cookies-open]'); if (!b) return;
    if (b.hasAttribute('data-cookies-open')) { e.preventDefault(); openModal(); return; }
    var a = b.getAttribute('data-ck');
    if (a === 'accept') decide({ analytics: true, marketing: true, external: true });
    else if (a === 'reject') decide({});
    else if (a === 'config') openModal();
    else if (a === 'close') closeModal();
    else if (a === 'save') { var ch = {}; CATS.forEach(function (k) { ch[k] = modal.querySelector('[name="' + k + '"]').checked; }); decide(ch); }
  });
  modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });

  var current = read();
  if (current) apply(current); else showBanner();
  window.AticaCookies = { open: openModal, get: read };
})();
