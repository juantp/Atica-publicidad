/* ATICA — animaciones e interacción */
(function () {
  'use strict';
  const doc = document.documentElement;
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  /* ---------- Menú móvil ---------- */
  const burger = document.querySelector('[data-burger]');
  if (burger) {
    burger.addEventListener('click', () => {
      const open = document.body.classList.toggle('nav-open');
      burger.setAttribute('aria-expanded', open);
      burger.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
    });
    document.querySelectorAll('[data-nav] a').forEach(a => a.addEventListener('click', () => {
      document.body.classList.remove('nav-open');
      burger.setAttribute('aria-expanded', 'false');
    }));
  }

  /* ---------- Formulario ---------- */
  const form = document.querySelector('[data-form]');
  if (form) {
    // Antispam: solo una persona que interactúa con el formulario rellena este campo
    const jsCheck = form.querySelector('[data-js-check]');
    const mark = () => { if (jsCheck && !jsCheck.value) jsCheck.value = 'h' + Date.now(); };
    ['keydown', 'pointerdown', 'focusin', 'touchstart'].forEach(ev => form.addEventListener(ev, mark, { once: true, passive: true }));
    const msg = form.querySelector('[data-form-msg]');
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = form.querySelector('button[type=submit]');
      btn.disabled = true; msg.className = 'form-msg'; msg.textContent = 'Enviando…';
      try {
        const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'Accept': 'application/json' } });
        const data = await res.json();
        msg.textContent = data.message;
        msg.classList.add(data.ok ? 'ok' : 'err');
        if (data.ok) {
          // Conversión: formulario enviado (en Tag Manager, activador de evento personalizado "generate_lead")
          const fd = new FormData(form);
          (window.atTrack || (() => {}))('generate_lead', { form_name: form.classList.contains('kit-form') ? 'kit_digital_lista_espera' : 'contacto', servicio: fd.get('servicio') || '' });
          form.reset();
        }
      } catch (err) {
        msg.textContent = 'No se ha podido enviar. Llámanos o escríbenos por WhatsApp.';
        msg.classList.add('err');
      }
      btn.disabled = false;
    });
  }

  /* ---------- Medición (Google Analytics 4 directo o Tag Manager) ---------- */
  // Si el visitante no ha aceptado las cookies de análisis, Analytics no está cargado y no se envía nada.
  const track = (name, params) => {
    (window.dataLayer = window.dataLayer || []).push(Object.assign({ event: name }, params));
    const cfg = window.ATICA_COOKIES || {};
    if (cfg.ga && !cfg.gtm && typeof window.gtag === 'function') window.gtag('event', name, params);
  };
  window.atTrack = track;

  /* ---------- Medición de clics de contacto (WhatsApp, teléfono, email) ---------- */
  document.addEventListener('click', e => {
    const a = e.target.closest('a[href]'); if (!a) return;
    const h = a.getAttribute('href');
    const ev = h.includes('wa.me/') ? 'whatsapp_click' : h.startsWith('tel:') ? 'phone_click' : h.startsWith('mailto:') ? 'email_click' : '';
    if (ev) track(ev, { link_url: h, page_path: location.pathname });
  });

  /* ---------- Mapa: se carga solo al pulsar (evita cookies de Google) ---------- */
  const mapBox = document.querySelector('[data-map]');
  if (mapBox) {
    const loadMap = () => { mapBox.innerHTML = '<iframe src="' + mapBox.dataset.map + '" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Mapa de Atica Publicidad" allowfullscreen></iframe>'; };
    mapBox.querySelector('[data-map-load]').addEventListener('click', loadMap);
    // Si ya aceptó el contenido de terceros, el mapa se carga directamente
    const ck = window.AticaCookies && window.AticaCookies.get();
    if (ck && ck.external) loadMap();
  }

  /* ---------- Blog: cargar más ---------- */
  const moreBtn = document.querySelector('[data-more]');
  if (moreBtn) moreBtn.addEventListener('click', () => {
    const hidden = [...document.querySelectorAll('.news-card.is-more')];
    hidden.slice(0, 12).forEach(c => { c.classList.remove('is-more'); c.style.opacity = 1; c.style.transform = 'none'; });
    if (hidden.length <= 12) moreBtn.parentNode.remove();
    if (window.ScrollTrigger) window.ScrollTrigger.refresh();
  });

  /* ---------- Filtro de proyectos por categoría ---------- */
  const filterBar = document.querySelector('[data-filter-bar]');
  if (filterBar) {
    const cards = document.querySelectorAll('[data-cats]');
    const apply = (slug) => {
      filterBar.querySelectorAll('button').forEach(b => b.classList.toggle('on', b.dataset.filter === slug));
      cards.forEach(c => {
        const show = slug === '*' || c.dataset.cats.split(' ').includes(slug);
        c.classList.toggle('is-hidden', !show);
        if (show) { c.style.opacity = 1; c.style.transform = 'none'; }
      });
      if (window.ScrollTrigger) window.ScrollTrigger.refresh();
    };
    filterBar.addEventListener('click', e => {
      const b = e.target.closest('button'); if (!b) return;
      apply(b.dataset.filter);
      history.replaceState(null, '', b.dataset.filter === '*' ? location.pathname : '#' + b.dataset.filter);
    });
    const initial = location.hash.slice(1);
    if (initial && filterBar.querySelector(`[data-filter="${CSS.escape(initial)}"]`)) apply(initial);
  }

  /* ---------- Cabecera: fondo al bajar, se oculta al hacer scroll hacia abajo ---------- */
  const header = document.querySelector('[data-header]');
  let lastY = 0;
  function onScroll(y) {
    if (!header) return;
    header.classList.toggle('is-scrolled', y > 40);
    header.classList.toggle('is-hidden', y > 300 && y > lastY && !document.body.classList.contains('nav-open'));
    lastY = y;
  }

  const curtain = document.querySelector('[data-curtain]');
  if (reduce || !window.gsap) {
    if (curtain) curtain.classList.remove('is-loading');
    doc.classList.remove('js');
    window.addEventListener('scroll', () => onScroll(window.scrollY), { passive: true });
    return;
  }

  /* A partir de aquí, animaciones con GSAP */
  const gsap = window.gsap;
  gsap.registerPlugin(window.ScrollTrigger);
  if (window.SplitText) gsap.registerPlugin(window.SplitText);
  const ST = window.ScrollTrigger;

  /* Scroll suave */
  let lenis = null;
  if (window.Lenis) {
    lenis = new window.Lenis({ lerp: 0.1, anchors: { offset: -80 } });
    lenis.on('scroll', ST.update);
    gsap.ticker.add(t => lenis.raf(t * 1000));
    gsap.ticker.lagSmoothing(0);
    lenis.on('scroll', ({ scroll }) => onScroll(scroll));
  } else {
    window.addEventListener('scroll', () => onScroll(window.scrollY), { passive: true });
  }

  /* ---------- Cortina de entrada / salida entre páginas ---------- */
  let introDelay = 0;
  if (curtain) {
    gsap.set(curtain, { scaleY: 1, transformOrigin: 'top' });
    curtain.classList.remove('is-loading');
    gsap.to(curtain.querySelector('img'), { opacity: 0, duration: 0.3, delay: 0.15 });
    gsap.to(curtain, { scaleY: 0, duration: 0.9, ease: 'expo.inOut', delay: 0.2 });
    introDelay = 0.55;
    document.addEventListener('click', e => {
      const a = e.target.closest('a');
      if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      const href = a.getAttribute('href') || '';
      if (a.target === '_blank' || a.hasAttribute('download') || !href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) return;
      const url = new URL(a.href, location.href);
      if (url.origin !== location.origin || url.pathname.startsWith('/admin') || (url.pathname === location.pathname && url.hash)) return;
      e.preventDefault();
      gsap.set(curtain, { transformOrigin: 'bottom' });
      gsap.to(curtain, { scaleY: 1, duration: 0.55, ease: 'expo.inOut', onComplete: () => { location.href = url.href; } });
    });
    // Al volver con el botón "atrás", quitar la cortina
    window.addEventListener('pageshow', ev => { if (ev.persisted) gsap.set(curtain, { scaleY: 0 }); });
  }

  /* ---------- Entrada del hero ---------- */
  if (document.querySelector('.hero')) {
    gsap.timeline({ defaults: { ease: 'expo.out' }, delay: introDelay })
      .to('.hero-title [data-line]', { y: 0, duration: 1.4, stagger: 0.12 }, 0.15)
      .to('.hero [data-fade]', { opacity: 1, y: 0, duration: 1.2, stagger: 0.1 }, 0.5)
      .from('.hero-circle', { scale: 0.6, opacity: 0, duration: 2 }, 0.3);
    /* Vídeo: zoom suave al hacer scroll + el texto sube */
    gsap.to('.hero-video', { scale: 1, yPercent: 12, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
    gsap.to('.hero-content', { yPercent: -25, opacity: 0.2, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
  }
  /* Cabecera de páginas interiores */
  gsap.to('.page-hero [data-fade]', { opacity: 1, y: 0, duration: 1.2, stagger: 0.1, ease: 'expo.out', delay: introDelay + 0.1 });

  /* ---------- Círculo giratorio: gira siempre y acelera con el scroll ---------- */
  const ring = document.querySelector('.ring-outer');
  const inner = document.querySelector('.ring-inner');
  /* Velocidad compartida: 1 en reposo, sube con la velocidad del scroll y vuelve suave */
  let dir = 1, target = 1, speed = 1;
  ST.create({
    onUpdate(self) {
      dir = self.direction;
      target = dir * (1 + Math.min(Math.abs(self.getVelocity()) / 250, 8));
    }
  });
  const loops = [];
  if (ring) {
    loops.push(gsap.to(ring, { rotation: 360, duration: 15, repeat: -1, ease: 'none', transformOrigin: '50% 50%' }));
    loops.push(gsap.to(inner, { rotation: -360, duration: 20, repeat: -1, ease: 'none', transformOrigin: '50% 50%' }));
  }

  /* ---------- Marquee que se mueve según el scroll ---------- */
  const marquee = document.querySelector('[data-marquee]');
  if (marquee) loops.push(gsap.to(marquee, { xPercent: -50, duration: 30, ease: 'none', repeat: -1 }));
  /* Filas de etiquetas (software a medida) en sentidos opuestos */
  document.querySelectorAll('[data-tag-row]').forEach((row, i) => {
    const d = +row.dataset.tagRow;
    loops.push(gsap.fromTo(row, { xPercent: d < 0 ? 0 : -50 }, { xPercent: d < 0 ? -50 : 0, duration: 38 + i * 6, ease: 'none', repeat: -1 }));
  });

  gsap.ticker.add(() => {
    target += (dir - target) * 0.04;
    speed += (target - speed) * 0.12;
    loops.forEach(l => l.timeScale(speed));
  });

  /* ---------- Títulos grandes: líneas que suben ---------- */
  document.querySelectorAll('[data-reveal]').forEach(el => {
    if (window.SplitText) {
      const split = new window.SplitText(el, { type: 'lines,words', mask: 'lines', linesClass: 'split-line' });
      gsap.from(split.words, { yPercent: 115, rotate: 4, transformOrigin: '0% 100%', duration: 1.1, stagger: 0.045, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 86%' } });
    } else {
      gsap.from(el, { y: 60, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 85%' } });
    }
  });

  /* ---------- Manifiesto: palabras que se iluminan al hacer scroll ---------- */
  const manifest = document.querySelector('[data-split]');
  if (manifest && window.SplitText) {
    const split = new window.SplitText(manifest, { type: 'words', aria: 'none' });
    gsap.fromTo(split.words, { opacity: 0.3 }, { opacity: 1, stagger: 0.05, ease: 'none', scrollTrigger: { trigger: manifest, start: 'top 80%', end: 'bottom 45%', scrub: true } });
  }

  /* ---------- Aparición de bloques ---------- */
  ST.batch('[data-fade]:not(.hero [data-fade]):not(.page-hero [data-fade]), [data-card]', {
    start: 'top 88%',
    onEnter: els => gsap.to(els, { opacity: 1, y: 0, duration: 1.1, stagger: 0.1, ease: 'expo.out' }),
  });

  /* Filas de servicio que entran desde la izquierda */
  gsap.utils.toArray('.service-row').forEach(row => {
    gsap.from(row, { x: -60, opacity: 0, duration: 1, ease: 'expo.out', scrollTrigger: { trigger: row, start: 'top 92%' } });
  });

  /* ---------- Trabajos: la letra grande sube un poco al hacer scroll ---------- */
  gsap.utils.toArray('.work-letter').forEach(l => {
    gsap.fromTo(l, { yPercent: 12 }, { yPercent: -12, ease: 'none', scrollTrigger: { trigger: l.closest('.work-card'), start: 'top bottom', end: 'bottom top', scrub: true } });
  });

  /* ---------- Imágenes que se descubren al entrar en pantalla ---------- */
  gsap.utils.toArray('.work-img, .post-img, .project-cover, .project-gallery figure, .article-cover img').forEach(el => {
    gsap.fromTo(el, { clipPath: 'inset(18% 8% 18% 8% round 22px)' }, { clipPath: 'inset(0% 0% 0% 0% round 22px)', duration: 1.4, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 90%' } });
    const img = el.tagName === 'IMG' ? null : el.querySelector('img');
    if (img) gsap.fromTo(img, { scale: 1.25 }, { scale: 1.02, duration: 1.6, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 90%' } });
  });

  /* ---------- Frases grandes: la línea se dibuja y el texto sube ---------- */
  gsap.utils.toArray('.statement').forEach(el => {
    const tl = gsap.timeline({ scrollTrigger: { trigger: el, start: 'top 88%' } });
    tl.fromTo(el, { '--line': 0 }, { '--line': 1, duration: 1.2, ease: 'expo.inOut' })
      .from(el.querySelector('.st-title'), { yPercent: 60, opacity: 0, duration: 1, ease: 'expo.out' }, 0.25)
      .from([el.querySelector('.st-n'), el.querySelector('p')], { y: 20, opacity: 0, duration: 0.8, ease: 'expo.out', stagger: 0.08 }, 0.45);
  });
  gsap.utils.toArray('.soft-points li, .ai-list li, .pillars article, .ai-cols > *, .benefits article').forEach((el, i) => {
    gsap.from(el, { x: 40, opacity: 0, duration: 1, ease: 'expo.out', delay: (i % 4) * 0.08, scrollTrigger: { trigger: el, start: 'top 92%' } });
  });

  /* ---------- Maqueta de la aplicación ---------- */
  const mock = document.querySelector('[data-mock]');
  if (mock) {
    const tl = gsap.timeline({ scrollTrigger: { trigger: mock, start: 'top 80%' } });
    tl.from(mock.querySelector('.mock-win'), { y: 80, opacity: 0, rotateX: 12, transformPerspective: 1200, duration: 1.3, ease: 'expo.out' })
      .from(mock.querySelectorAll('.mock-kpis div'), { y: 20, opacity: 0, stagger: 0.08, duration: 0.7, ease: 'expo.out' }, 0.4)
      .from(mock.querySelectorAll('.mock-chart span'), { scaleY: 0, stagger: 0.05, duration: 0.9, ease: 'expo.out' }, 0.5)
      .from(mock.querySelectorAll('.mock-list li'), { x: -30, opacity: 0, stagger: 0.1, duration: 0.8, ease: 'expo.out' }, 0.8)
      .from(mock.querySelectorAll('.mock-float'), { scale: 0.6, opacity: 0, stagger: 0.25, duration: 0.9, ease: 'back.out(1.8)' }, 1.1);
    gsap.to(mock.querySelector('.f1'), { y: -40, ease: 'none', scrollTrigger: { trigger: mock, start: 'top bottom', end: 'bottom top', scrub: true } });
    gsap.to(mock.querySelector('.f2'), { y: 30, ease: 'none', scrollTrigger: { trigger: mock, start: 'top bottom', end: 'bottom top', scrub: true } });
  }

  /* ---------- Chat: la conversación se escribe sola ---------- */
  const chat = document.querySelector('[data-chat]');
  if (chat) {
    const msgs = chat.querySelectorAll('.msg');
    const typing = chat.querySelector('.typing');
    gsap.set(msgs, { display: 'none' });
    const tl = gsap.timeline({ paused: true, repeat: -1, repeatDelay: 4 });
    msgs.forEach((m, i) => {
      const bot = m.classList.contains('bot');
      if (bot) tl.set(typing, { display: 'flex' }).to(typing, { opacity: 1, duration: 0.2 }).to({}, { duration: 1.1 }).set(typing, { display: 'none', opacity: 0 });
      tl.set(m, { display: 'block' }).from(m, { y: 16, opacity: 0, scale: 0.92, transformOrigin: bot ? '0% 100%' : '100% 100%', duration: 0.5, ease: 'back.out(1.6)' })
        .to({}, { duration: bot ? 1.2 : 0.7 });
    });
    tl.to(msgs, { opacity: 0, duration: 0.4, delay: 2 }).set(msgs, { display: 'none', opacity: 1 });
    ST.create({ trigger: chat, start: 'top 75%', once: true, onEnter: () => tl.play() });
    gsap.from(chat, { y: 60, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: chat, start: 'top 85%' } });
  }

  /* ---------- Logos: aparecen en cascada ---------- */
  const logos = gsap.utils.toArray('.logo-grid li');
  if (logos.length) gsap.from(logos, { opacity: 0, scale: 0.85, duration: 0.8, ease: 'back.out(1.6)', stagger: { each: 0.04, from: 'random' }, scrollTrigger: { trigger: '.logo-grid', start: 'top 85%' } });

  /* ---------- Tarjetas con inclinación 3D al pasar el ratón ---------- */
  if (finePointer) {
    document.querySelectorAll('.mock-win, .chat, .kit-card, .ai-card, .benefits article').forEach(card => {
      card.style.transformStyle = 'preserve-3d';
      card.addEventListener('mousemove', e => {
        const r = card.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
        gsap.to(card, { rotateY: x * 8, rotateX: -y * 8, transformPerspective: 900, duration: 0.5, ease: 'power3' });
      });
      card.addEventListener('mouseleave', () => gsap.to(card, { rotateY: 0, rotateX: 0, duration: 0.8, ease: 'elastic.out(1, 0.5)' }));
    });
  }

  /* ---------- Cursor personalizado ---------- */
  if (finePointer) {
    const cur = document.createElement('div');
    cur.className = 'cursor'; cur.innerHTML = '<span>Ver</span>';
    document.body.appendChild(cur);
    const cx = gsap.quickTo(cur, 'x', { duration: 0.35, ease: 'power3' });
    const cy = gsap.quickTo(cur, 'y', { duration: 0.35, ease: 'power3' });
    window.addEventListener('mousemove', e => { cx(e.clientX); cy(e.clientY); cur.classList.add('is-on'); });
    document.addEventListener('mouseleave', () => cur.classList.remove('is-on'));
    document.addEventListener('mouseover', e => {
      const view = e.target.closest('.work-card, .post-card');
      const link = e.target.closest('a, button, summary, label, select');
      cur.classList.toggle('is-view', !!view);
      cur.classList.toggle('is-link', !view && !!link);
    });
  }

  /* ---------- Palabras gigantes (servicios, agencia, blog) ---------- */
  document.querySelectorAll('[data-giant]').forEach(el => {
    gsap.from(el.children, { yPercent: 70, opacity: 0, rotate: 3, transformOrigin: '0% 100%', duration: 1.3, stagger: 0.12, ease: 'expo.out', delay: introDelay + 0.1 });
  });

  /* ---------- Imágenes con parallax ---------- */
  gsap.utils.toArray('[data-parallax]').forEach(el => {
    const amt = parseFloat(el.dataset.parallax) || 10;
    const target = el.querySelector('img') || el;
    if (el.classList.contains('svc-band-img')) {
      gsap.fromTo(target, { yPercent: -12 }, { yPercent: 0, ease: 'none', scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: true } });
      gsap.from(el, { clipPath: 'inset(12% 6% 12% 6% round 22px)', duration: 1.4, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 85%' } });
    } else {
      gsap.fromTo(el, { yPercent: amt }, { yPercent: -amt, ease: 'none', scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: true } });
    }
  });

  /* ---------- Número gigante del servicio ---------- */
  const svcNum = document.querySelector('[data-svc-num]');
  if (svcNum) {
    gsap.from(svcNum, { xPercent: 30, opacity: 0, duration: 1.6, ease: 'expo.out', delay: introDelay + 0.2 });
    gsap.to(svcNum, { yPercent: 40, ease: 'none', scrollTrigger: { trigger: '.svc-hero', start: 'top top', end: 'bottom top', scrub: true } });
  }

  /* ---------- Línea de pasos que se rellena ---------- */
  gsap.utils.toArray('[data-steps]').forEach(el => {
    gsap.fromTo(el, { '--prog': 0 }, { '--prog': 1, ease: 'none', scrollTrigger: { trigger: el, start: 'top 80%', end: 'bottom 55%', scrub: true } });
    gsap.from(el.children, { y: 40, opacity: 0, stagger: 0.12, duration: 1, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 85%' } });
  });

  /* ---------- Bloques en cascada ---------- */
  [['.cf-chips label', 0.03], ['.sol-grid li', 0.05], ['.checklist li', 0.07], ['.after-steps li', 0.1], ['.values li', 0.1], ['.svc-big li', 0.05], ['.others-list li', 0.03], ['.rel-services li', 0.06]].forEach(([sel, st]) => {
    const els = gsap.utils.toArray(sel); if (!els.length) return;
    ST.batch(els, { start: 'top 90%', onEnter: b => gsap.from(b, { y: 40, opacity: 0, stagger: st, duration: 0.9, ease: 'expo.out', overwrite: true }) });
  });

  /* ---------- Proceso en círculo: los pasos se iluminan por turnos ---------- */
  const orbit = document.querySelector('[data-orbit]');
  if (orbit) {
    const items = orbit.querySelectorAll('.orbit-steps li'); let k = 0;
    gsap.from(items, { scale: 0, opacity: 0, stagger: 0.1, duration: 0.8, ease: 'back.out(1.8)', scrollTrigger: { trigger: orbit, start: 'top 80%' } });
    setInterval(() => { items.forEach(i => i.classList.remove('on')); items[k % items.length].classList.add('on'); k++; }, 1300);
  }

  /* ---------- Año "Desde 2002" que cuenta ---------- */
  const year = document.querySelector('[data-year]');
  if (year) {
    const o = { y: 1982 };
    gsap.to(o, { y: 2002, duration: 2, ease: 'power3.out', scrollTrigger: { trigger: year, start: 'top 85%' }, onUpdate: () => { year.textContent = Math.round(o.y); } });
  }

  /* ---------- Barra de lectura del artículo ---------- */
  const prog = document.querySelector('[data-progress]');
  if (prog) gsap.to(prog, { scaleX: 1, ease: 'none', scrollTrigger: { trigger: '#main', start: 'top top', end: 'bottom bottom', scrub: 0.3 } });

  /* ---------- Hablemos: el contorno se rellena una vez al aparecer y se vacía ---------- */
  const ctaSpans = gsap.utils.toArray('.cta-track span');
  if (ctaSpans.length) {
    gsap.timeline({ scrollTrigger: { trigger: '.cta-band', start: 'top 70%' } })
      .to(ctaSpans, { backgroundSize: '100% 100%', duration: 1.1, ease: 'expo.inOut', stagger: 0.05 })
      .to(ctaSpans, { backgroundSize: '0% 100%', duration: 1.1, ease: 'expo.inOut', stagger: 0.05, clearProps: 'backgroundSize' }, '+=0.6');
    gsap.from('.cta-orb', { scale: 0.4, rotate: -120, opacity: 0, duration: 1.4, ease: 'expo.out', scrollTrigger: { trigger: '.cta-body', start: 'top 85%' } });
  }

  /* ---------- Bento: luz que sigue al ratón ---------- */
  document.querySelectorAll('.bento-item').forEach(el => el.addEventListener('pointermove', e => {
    const r = el.getBoundingClientRect();
    el.style.setProperty('--x', (e.clientX - r.left) + 'px'); el.style.setProperty('--y', (e.clientY - r.top) + 'px');
  }));
  const bento = document.querySelector('[data-bento]');
  if (bento) gsap.from(bento.children, { y: 60, opacity: 0, scale: 0.96, duration: 1.1, ease: 'expo.out', stagger: { each: 0.08, from: 'start' }, scrollTrigger: { trigger: bento, start: 'top 82%' } });

  /* ---------- Preguntas frecuentes: apertura suave, una abierta cada vez ---------- */
  const faq = document.querySelector('[data-faq]');
  if (faq) {
    const cards = [...faq.querySelectorAll('details')];
    const close = d => { const a = d.querySelector('.fq-a'); gsap.to(a, { height: 0, duration: 0.5, ease: 'expo.inOut', onComplete: () => { d.open = false; a.style.height = ''; } }); };
    cards.forEach(d => d.querySelector('summary').addEventListener('click', e => {
      e.preventDefault();
      const a = d.querySelector('.fq-a');
      if (d.open) { close(d); return; }
      cards.filter(x => x !== d && x.open).forEach(close);
      d.open = true;
      gsap.fromTo(a, { height: 0 }, { height: 'auto', duration: 0.6, ease: 'expo.out' });
      gsap.from(a.querySelector('p'), { y: 14, opacity: 0, duration: 0.6, ease: 'expo.out', delay: 0.1 });
    }));
    gsap.from(cards, { x: 60, opacity: 0, stagger: 0.1, duration: 1, ease: 'expo.out', scrollTrigger: { trigger: faq, start: 'top 85%' } });
  }

  /* ---------- Botones magnéticos ---------- */
  if (finePointer) {
    document.querySelectorAll('[data-magnetic]').forEach(btn => {
      const xTo = gsap.quickTo(btn, 'x', { duration: 0.5, ease: 'power3' });
      const yTo = gsap.quickTo(btn, 'y', { duration: 0.5, ease: 'power3' });
      btn.addEventListener('mousemove', e => {
        const r = btn.getBoundingClientRect();
        xTo((e.clientX - r.left - r.width / 2) * 0.3);
        yTo((e.clientY - r.top - r.height / 2) * 0.4);
      });
      btn.addEventListener('mouseleave', () => { xTo(0); yTo(0); });
    });
  }

  /* Recalcular cuando cargan las fuentes e imágenes */
  if (document.fonts) document.fonts.ready.then(() => ST.refresh());
  window.addEventListener('load', () => ST.refresh());
})();
