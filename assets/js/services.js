/* Filter a hľadanie služieb + video v hlavičke */
(function () {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const norm = (s) => (s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');

  const chips = $$('.chip[data-f]');
  const sections = $$('.svc-sec, .pb-block');
  const search = $('#svcSearch');
  const empty = $('#svcEmpty');
  let cat = 'all';

  function apply() {
    const q = norm(search ? search.value.trim() : '');
    let any = false;
    sections.forEach((sec) => {
      const catOk = cat === 'all' || sec.dataset.cat === cat;
      let visible = 0;
      $$('.row-svc, .pb-row', sec).forEach((row) => {
        const ok = !q || norm(row.dataset.name).includes(q);
        row.hidden = !ok;
        if (ok) visible++;
      });
      const show = catOk && visible > 0;
      sec.hidden = !show;
      if (show) any = true;
    });
    if (empty) empty.hidden = any;
    chips.forEach((c) => {
      const on = c.dataset.f === cat;
      c.classList.toggle('is-active', on);
      c.setAttribute('aria-selected', on);
    });
    if (window.AOS) setTimeout(() => AOS.refresh(), 60);
  }

  chips.forEach((c) => c.addEventListener('click', () => {
    cat = c.dataset.f;
    apply();
    const bar = $('#svcFilter');
    if (bar && window.scrollY > bar.offsetTop) bar.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }));
  if (search) search.addEventListener('input', apply);
  const reset = $('#svcReset');
  if (reset) reset.addEventListener('click', () => { cat = 'all'; if (search) search.value = ''; apply(); });

  // odkaz typu /sluzby#panske rovno prepne filter
  const h = location.hash.replace('#', '');
  if (['damske', 'panske', 'detske'].includes(h)) { cat = h; apply(); }

  // video: šetrenie pre ľudí s vypnutými animáciami
  const v = $('.hero-video video');
  if (v && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { v.removeAttribute('autoplay'); v.pause(); }
})();
