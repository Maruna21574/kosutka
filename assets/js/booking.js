/* Rezervačný systém – front-end */
(function () {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const SERVICES = window.KOS_SERVICES || {};
  const state = { service: null, date: null, time: null };
  let fp = null, available = new Set();
  const loadedMonths = new Set();

  const DAYS = ['nedeľa', 'pondelok', 'utorok', 'streda', 'štvrtok', 'piatok', 'sobota'];
  const MONTHS = ['januára', 'februára', 'marca', 'apríla', 'mája', 'júna', 'júla', 'augusta', 'septembra', 'októbra', 'novembra', 'decembra'];
  const fmtDate = (iso) => { const d = new Date(iso + 'T12:00:00'); return `${DAYS[d.getDay()]} ${d.getDate()}. ${MONTHS[d.getMonth()]} ${d.getFullYear()}`; };
  const ymd = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
  const api = (qs) => fetch(`${window.KOS.base}/api/availability.php?${qs}`).then(r => r.json());

  /* ---- Kroky ---- */
  function goto(n) {
    $$('.bstep').forEach(s => s.classList.toggle('is-active', +s.dataset.step === n));
    $$('#stepper li').forEach(li => {
      const s = +li.dataset.s;
      li.classList.toggle('is-active', s === n);
      li.classList.toggle('is-done', s < n || n === 4);
    });
    $('#booking').scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
  $$('[data-back]').forEach(b => b.addEventListener('click', () => goto(+b.dataset.back)));

  /* ---- Súhrn ---- */
  function renderSummary() {
    const s = state.service && SERVICES[state.service];
    $('#sum-service').textContent = s ? s.name : '–';
    $('#sum-dur').textContent = s ? (s.duration >= 60 ? `${Math.floor(s.duration / 60)} h${s.duration % 60 ? ' ' + (s.duration % 60) + ' min' : ''}` : s.duration + ' min') : '–';
    $('#sum-price').textContent = s ? s.price : '–';
    $('#sum-when').textContent = state.date && state.time ? `${fmtDate(state.date)}, ${state.time}` : (state.date ? fmtDate(state.date) : '–');
  }

  /* ---- Krok 1: služba ---- */
  $$('.tab[data-cat]').forEach(t => t.addEventListener('click', () => {
    $$('.tab[data-cat]').forEach(x => x.classList.toggle('is-active', x === t));
    $$('.opt-list').forEach(l => l.classList.toggle('is-active', l.dataset.catlist === t.dataset.cat));
  }));
  function pickService(id) {
    state.service = id; state.date = null; state.time = null;
    $('#to2').disabled = !id;
    available = new Set(); loadedMonths.clear();
    renderSummary();
  }
  $$('input[name=service]').forEach(r => r.addEventListener('change', () => pickService(+r.value)));
  const pre = $('input[name=service]:checked');
  if (pre) {
    pickService(+pre.value);
    const cat = SERVICES[pre.value]?.cat;
    $$('.tab[data-cat]').forEach(x => x.classList.toggle('is-active', x.dataset.cat === cat));
    $$('.opt-list').forEach(l => l.classList.toggle('is-active', l.dataset.catlist === cat));
  }

  $('#to2').addEventListener('click', () => { goto(2); initCalendar(); });

  /* ---- Krok 2: kalendár ---- */
  async function loadMonth(year, month) {
    const key = `${year}-${String(month + 1).padStart(2, '0')}`;
    if (loadedMonths.has(key)) return;
    loadedMonths.add(key);
    $('#calHint').textContent = 'Načítavam voľné dni…';
    try {
      const j = await api(`service=${state.service}&month=${key}`);
      (j.days || []).forEach(d => available.add(d));
    } catch (_) { loadedMonths.delete(key); }
    if (fp) fp.redraw();
    $('#calHint').textContent = available.size ? 'Zelene označené dni majú voľné termíny.' : 'V tomto mesiaci nie sú voľné termíny. Skúste ďalší mesiac.';
  }

  function initCalendar() {
    state.date = null; state.time = null; $('#to3').disabled = true;
    $('#slots').innerHTML = ''; $('#slotsTitle').textContent = 'Vyberte deň';
    renderSummary();
    if (fp) fp.destroy();
    const max = new Date(); max.setDate(max.getDate() + (window.KOS_MAXDAYS || 60));
    fp = flatpickr('#datePicker', {
      inline: true, locale: 'sk', minDate: 'today', maxDate: max, disableMobile: true,
      disable: [(d) => !available.has(ymd(d))],
      onDayCreate: (_, __, ___, el) => { if (available.has(ymd(el.dateObj))) el.classList.add('has-free'); },
      onMonthChange: (_, __, inst) => loadMonth(inst.currentYear, inst.currentMonth),
      onYearChange: (_, __, inst) => loadMonth(inst.currentYear, inst.currentMonth),
      onChange: (sel) => { if (sel[0]) loadSlots(ymd(sel[0])); },
    });
    const now = new Date();
    loadMonth(now.getFullYear(), now.getMonth()).then(() => {
      // ak v tomto mesiaci nič nie je, automaticky skús ďalší
      if (!available.size) { fp.changeMonth(1); }
    });
  }

  async function loadSlots(date) {
    state.date = date; state.time = null; $('#to3').disabled = true; renderSummary();
    $('#slotsTitle').textContent = fmtDate(date);
    const box = $('#slots'); box.innerHTML = '<span class="muted">Načítavam…</span>';
    try {
      const j = await api(`service=${state.service}&date=${date}`);
      if (!j.slots || !j.slots.length) { box.innerHTML = '<span class="muted">Tento deň už nie je nič voľné.</span>'; return; }
      box.innerHTML = '';
      j.slots.forEach(t => {
        const b = document.createElement('button');
        b.type = 'button'; b.className = 'slot'; b.textContent = t;
        b.addEventListener('click', () => {
          $$('.slot', box).forEach(x => x.classList.toggle('is-active', x === b));
          state.time = t; $('#to3').disabled = false; renderSummary();
        });
        box.appendChild(b);
      });
    } catch (_) { box.innerHTML = '<span class="muted">Nepodarilo sa načítať termíny.</span>'; }
  }
  $('#to3').addEventListener('click', () => { goto(3); });

  /* ---- Krok 3: odoslanie ---- */
  const form = $('#bookForm'), msg = $('#bookMsg');
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    msg.className = 'form-msg'; msg.textContent = '';
    $('#f-service').value = state.service; $('#f-date').value = state.date; $('#f-time').value = state.time;
    if (!form.checkValidity()) { msg.className = 'form-msg err'; msg.textContent = 'Vyplňte prosím meno, telefón, e-mail a potvrďte súhlas.'; form.reportValidity(); return; }
    const btn = $('#submitBtn'); btn.disabled = true; btn.textContent = 'Odosielam…';
    try {
      const r = await fetch(window.KOS.base + '/api/book.php', { method: 'POST', body: new FormData(form) });
      const j = await r.json();
      if (j.ok) {
        const s = SERVICES[state.service];
        $('#doneText').textContent = j.status === 'confirmed'
          ? 'Váš termín je potvrdený. Potvrdenie sme vám poslali e-mailom.'
          : 'Ďakujeme! Termín vám potvrdíme e-mailom. Skontrolujte aj priečinok Spam.';
        $('#doneTitle').textContent = j.status === 'confirmed' ? 'Termín je potvrdený!' : 'Rezervácia odoslaná!';
        $('#doneSum').innerHTML = `<div><span>Služba</span><b></b></div><div><span>Termín</span><b></b></div>`;
        const bs = $$('#doneSum b'); bs[0].textContent = s.name; bs[1].textContent = `${fmtDate(state.date)}, ${state.time}`;
        $('#doneManage').href = `${window.KOS.base}/zrusit?t=${j.token}`;
        $('#summary').style.display = 'none';
        goto(4);
      } else {
        msg.className = 'form-msg err'; msg.textContent = j.error || 'Rezerváciu sa nepodarilo odoslať.';
        if (/nie je voľný/i.test(j.error || '')) { loadedMonths.clear(); goto(2); loadSlots(state.date); }
      }
    } catch (_) { msg.className = 'form-msg err'; msg.textContent = 'Chyba pripojenia. Skúste to prosím znova.'; }
    btn.disabled = false; btn.textContent = 'Odoslať rezerváciu';
  });
})();
