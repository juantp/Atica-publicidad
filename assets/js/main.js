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
        if (data.ok) form.reset();
      } catch (err) {
        msg.textContent = 'No se ha podido enviar. Llámanos o escríbenos por WhatsApp.';
        msg.classList.add('err');
      }
      btn.disabled = false;
    });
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

  if (reduce || !window.gsap) {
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

  /* ---------- Entrada del hero ---------- */
  const heroTl = gsap.timeline({ defaults: { ease: 'expo.out' } });
  heroTl
    .to('.hero-title [data-line]', { y: 0, duration: 1.4, stagger: 0.12 }, 0.15)
    .to('.hero [data-fade]', { opacity: 1, y: 0, duration: 1.2, stagger: 0.1 }, 0.5)
    .from('.hero-circle', { scale: 0.6, opacity: 0, duration: 2 }, 0.3);

  /* Vídeo: zoom suave al hacer scroll + el texto sube */
  gsap.to('.hero-video', { scale: 1, yPercent: 12, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
  gsap.to('.hero-content', { yPercent: -25, opacity: 0.2, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });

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
    loops.push(gsap.to(inner, { rotation: -360, duration: 26, repeat: -1, ease: 'none', transformOrigin: '50% 50%' }));
  }

  /* ---------- Marquee que se mueve según el scroll ---------- */
  const marquee = document.querySelector('[data-marquee]');
  if (marquee) loops.push(gsap.to(marquee, { xPercent: -50, duration: 30, ease: 'none', repeat: -1 }));

  gsap.ticker.add(() => {
    target += (dir - target) * 0.04;
    speed += (target - speed) * 0.12;
    loops.forEach(l => l.timeScale(speed));
  });

  /* ---------- Títulos grandes: líneas que suben ---------- */
  document.querySelectorAll('[data-reveal]').forEach(el => {
    if (window.SplitText) {
      const split = new window.SplitText(el, { type: 'lines', mask: 'lines', linesClass: 'split-line' });
      gsap.from(split.lines, { yPercent: 110, duration: 1.2, stagger: 0.1, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 85%' } });
    } else {
      gsap.from(el, { y: 60, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 85%' } });
    }
  });

  /* ---------- Manifiesto: palabras que se iluminan al hacer scroll ---------- */
  const manifest = document.querySelector('[data-split]');
  if (manifest && window.SplitText) {
    const split = new window.SplitText(manifest, { type: 'words' });
    gsap.fromTo(split.words, { opacity: 0.15 }, { opacity: 1, stagger: 0.05, ease: 'none', scrollTrigger: { trigger: manifest, start: 'top 80%', end: 'bottom 45%', scrub: true } });
  }

  /* ---------- Contadores ---------- */
  document.querySelectorAll('[data-count]').forEach(el => {
    const obj = { n: 0 };
    gsap.to(obj, { n: +el.dataset.count, duration: 2, ease: 'power2.out', scrollTrigger: { trigger: el, start: 'top 90%' }, onUpdate() { el.textContent = Math.round(obj.n); } });
  });

  /* ---------- Aparición de bloques ---------- */
  ST.batch('[data-fade]:not(.hero [data-fade]), [data-card]', {
    start: 'top 88%',
    onEnter: els => gsap.to(els, { opacity: 1, y: 0, duration: 1.1, stagger: 0.1, ease: 'expo.out' }),
  });

  /* ---------- Servicios: imagen que sigue al ratón ---------- */
  const hover = document.querySelector('[data-service-hover]');
  const list = document.querySelector('[data-service-list]');
  if (hover && list && finePointer) {
    const img = hover.querySelector('img');
    const xTo = gsap.quickTo(hover, 'x', { duration: 0.6, ease: 'power3' });
    const yTo = gsap.quickTo(hover, 'y', { duration: 0.6, ease: 'power3' });
    window.addEventListener('mousemove', e => { xTo(e.clientX); yTo(e.clientY); });
    list.querySelectorAll('.service-row').forEach(row => {
      row.addEventListener('mouseenter', () => {
        img.src = row.dataset.img;
        gsap.to(hover, { opacity: 1, scale: 1, rotate: gsap.utils.random(-6, 6), duration: 0.5, ease: 'expo.out' });
      });
    });
    list.addEventListener('mouseleave', () => gsap.to(hover, { opacity: 0, scale: 0.6, duration: 0.4 }));
  }
  /* Filas de servicio que entran desde la izquierda */
  gsap.utils.toArray('.service-row').forEach(row => {
    gsap.from(row, { x: -60, opacity: 0, duration: 1, ease: 'expo.out', scrollTrigger: { trigger: row, start: 'top 92%' } });
  });

  /* ---------- Proyectos: scroll horizontal fijado (escritorio) ---------- */
  const mm = gsap.matchMedia();
  mm.add('(min-width: 901px)', () => {
    const track = document.querySelector('[data-work-track]');
    const section = document.querySelector('[data-work]');
    if (!track || !section) return;
    const dist = () => Math.max(0, track.scrollWidth - (window.innerWidth - track.getBoundingClientRect().left) + 40);
    gsap.to(track, {
      x: () => -dist(), ease: 'none',
      scrollTrigger: { trigger: section, start: 'top top', end: () => '+=' + dist(), pin: '.work-pin', scrub: 0.8, invalidateOnRefresh: true },
    });
  });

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
