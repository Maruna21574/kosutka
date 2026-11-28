/* Kaderníctvo Košútka – spoločné skripty */
(function () {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];

  // Header: stmavenie po scrolle
  const header = $('#header');
  const onScroll = () => header.classList.toggle('is-stuck', window.scrollY > 24);
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  // Mobilné menu
  const burger = $('#burger'), mm = $('#mmenu');
  const setMenu = (open) => {
    burger.setAttribute('aria-expanded', open);
    mm.classList.toggle('is-open', open);
    mm.setAttribute('aria-hidden', !open);
    burger.setAttribute('aria-label', open ? 'Zavrieť menu' : 'Otvoriť menu');
    document.body.classList.toggle('menu-open', open);
  };
  burger.addEventListener('click', () => setMenu(burger.getAttribute('aria-expanded') !== 'true'));
  $$('a', mm).forEach(a => a.addEventListener('click', () => setMenu(false)));
  const mmClose = $('#mmClose'); if (mmClose) mmClose.addEventListener('click', () => setMenu(false));
  window.matchMedia('(min-width: 1100px)').addEventListener('change', (e) => { if (e.matches) setMenu(false); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') setMenu(false); });

  // AOS + lightbox
  if (window.AOS) AOS.init({ duration: 700, easing: 'ease-out-cubic', once: true, offset: 60 });
  if (window.GLightbox) GLightbox({ selector: '.glightbox', touchNavigation: true, loop: true });

  // Tabs s panelmi (domov)
  $$('.tabs').forEach(tabs => {
    const buttons = $$('.tab[data-tab]', tabs);
    buttons.forEach(b => b.addEventListener('click', () => {
      buttons.forEach(x => { x.classList.toggle('is-active', x === b); x.setAttribute('aria-selected', x === b); });
      $$('.tab-panel').forEach(p => p.classList.toggle('is-active', p.dataset.panel === b.dataset.tab));
    }));
  });

  // Filter galérie
  const grid = $('#galleryGrid');
  if (grid) {
    $$('.tab[data-filter]').forEach(b => b.addEventListener('click', () => {
      $$('.tab[data-filter]').forEach(x => x.classList.toggle('is-active', x === b));
      $$('.g-item', grid).forEach(i => {
        const show = b.dataset.filter === 'all' || i.dataset.cat === b.dataset.filter;
        i.classList.toggle('is-hidden', !show);
      });
      if (window.AOS) AOS.refresh();
    }));
  }
})();

/* Nožnice na okraji stránky: ukazujú, ako ďaleko ste v stránke */
(function () {
  if (window.matchMedia('(max-width: 1359px)').matches) return;
  const t = document.createElement('div');
  t.className = 'trail';
  t.setAttribute('aria-hidden', 'true');
  t.innerHTML = '<i class="trail-line"></i><span class="trail-sc"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M20 4 8.1 15.9M14.5 14.5 20 20M8.1 8.1 12 12"/></svg></span>';
  document.body.appendChild(t);
  const sc = t.querySelector('.trail-sc');
  const update = () => {
    const max = document.documentElement.scrollHeight - innerHeight;
    const p = max > 0 ? scrollY / max : 0;
    const top = 110, bottom = innerHeight - 40 - 34;
    sc.style.transform = 'translateY(' + (p * (bottom - top)) + 'px) rotate(' + (p * 720) + 'deg)';
  };
  addEventListener('scroll', update, { passive: true }); addEventListener('resize', update); update();
})();

/* Výber služieb na domovskej stránke */
(function () {
  const tabs = [...document.querySelectorAll(".pick-tab")];
  if (!tabs.length) return;
  tabs.forEach(t => t.addEventListener("click", () => {
    const k = t.dataset.pick;
    tabs.forEach(x => { x.classList.toggle("is-active", x === t); x.setAttribute("aria-selected", x === t); });
    document.querySelectorAll(".pick-list").forEach(l => l.classList.toggle("is-active", l.dataset.list === k));
    document.querySelectorAll(".pick-photo img").forEach(i => i.classList.toggle("is-active", i.dataset.photo === k));
  }));
})();

/* Slider recenzií */
(function () {
  const track = document.querySelector(".rev-track");
  if (!track) return;
  const prev = document.querySelector(".rev-prev"), next = document.querySelector(".rev-next");
  const step = () => { const c = track.querySelector(".rev-card"); return c ? c.getBoundingClientRect().width + 22 : 360; };
  const update = () => {
    prev.disabled = track.scrollLeft < 8;
    next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 8;
  };
  prev.addEventListener("click", () => track.scrollBy({ left: -step(), behavior: "smooth" }));
  next.addEventListener("click", () => track.scrollBy({ left: step(), behavior: "smooth" }));
  track.addEventListener("scroll", () => requestAnimationFrame(update), { passive: true });
  track.addEventListener("keydown", (e) => { if (e.key === "ArrowRight") next.click(); if (e.key === "ArrowLeft") prev.click(); });
  window.addEventListener("resize", update); update();
})();

/* Filter galérie (lookbook) */
(function () {
  const grid = document.getElementById("galleryGrid");
  const chips = [...document.querySelectorAll(".chip[data-gf]")];
  if (!grid || !chips.length) return;
  chips.forEach((c) => c.addEventListener("click", () => {
    chips.forEach((x) => x.classList.toggle("is-active", x === c));
    grid.querySelectorAll(".look").forEach((i) => i.classList.toggle("is-hidden", !(c.dataset.gf === "all" || i.dataset.cat === c.dataset.gf)));
    if (window.AOS) setTimeout(() => AOS.refresh(), 60);
  }));
})();

/* 3D / hĺbka: otváranie hero pri skrolovaní, náklon kariet, pohyb fotiek za myšou */
(function () {
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduce) return;
  const fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

  // 1) hero sa „otvára“ podľa skrolovania (len na väčších obrazovkách, kde je rozstrih zvislý)
  const sh = document.querySelector('.split-hero');
  if (sh && window.matchMedia('(min-width: 820px)').matches) {
    let tick = false;
    const update = () => {
      tick = false;
      const top = sh.getBoundingClientRect().top + window.scrollY;
      const a = top - window.innerHeight * 0.5, b = top + sh.offsetHeight * 0.35;
      sh.style.setProperty('--open', clamp((window.scrollY - a) / (b - a), 0, 1).toFixed(3));
    };
    window.addEventListener('scroll', () => { if (!tick) { tick = true; requestAnimationFrame(update); } }, { passive: true });
    window.addEventListener('resize', update);
    update();
  }

  if (!fine) return;

  // 2) pohyb fotiek v hero do hĺbky za myšou
  if (sh) {
    sh.addEventListener('pointermove', (e) => {
      const r = sh.getBoundingClientRect();
      sh.style.setProperty('--px', ((e.clientX - r.left) / r.width - 0.5) * -20 + 'px');
      sh.style.setProperty('--py', ((e.clientY - r.top) / r.height - 0.5) * -12 + 'px');
    });
    sh.addEventListener('pointerleave', () => { sh.style.setProperty('--px', '0px'); sh.style.setProperty('--py', '0px'); });
  }

  // 3) 3D náklon kariet
  const tilt = (host, target, max) => {
    host.addEventListener('pointermove', (e) => {
      const r = host.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
      target.style.setProperty('--ry', (x * max).toFixed(2) + 'deg');
      target.style.setProperty('--rx', (-y * max).toFixed(2) + 'deg');
      target.style.setProperty('--gx', ((x + 0.5) * 100).toFixed(0) + '%');
      target.style.setProperty('--gy', ((y + 0.5) * 100).toFixed(0) + '%');
      target.classList.add('is-tilting');
    });
    host.addEventListener('pointerleave', () => {
      target.classList.remove('is-tilting');
      ['--rx', '--ry'].forEach((p) => target.style.setProperty(p, '0deg'));
    });
  };
  document.querySelectorAll('.look').forEach((el) => { const img = el.querySelector('img'); if (img) tilt(el, img, 9); });
  document.querySelectorAll('.rev-card').forEach((el) => tilt(el, el, 6));
  document.querySelectorAll('.svc-photos .ph1, .svc-photos .ph2').forEach((el) => tilt(el, el, 8));
})();
