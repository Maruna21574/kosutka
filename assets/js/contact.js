(function () {
  const form = document.getElementById('contactForm');
  if (!form) return;
  const msg = document.getElementById('contactMsg');
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = form.querySelector('button[type=submit]');
    msg.className = 'form-msg'; msg.textContent = '';
    if (!form.checkValidity()) { msg.className = 'form-msg err'; msg.textContent = 'Vyplňte prosím všetky povinné polia a potvrďte súhlas.'; return; }
    btn.disabled = true; btn.textContent = 'Odosielam…';
    try {
      const r = await fetch(window.KOS.base + '/api/contact.php', { method: 'POST', body: new FormData(form) });
      const j = await r.json();
      if (j.ok) { form.reset(); msg.className = 'form-msg ok'; msg.textContent = 'Ďakujeme! Správu sme prijali, čoskoro sa vám ozveme.'; }
      else { msg.className = 'form-msg err'; msg.textContent = j.error || 'Odoslanie sa nepodarilo.'; }
    } catch (_) { msg.className = 'form-msg err'; msg.textContent = 'Chyba pripojenia. Skúste to znova.'; }
    btn.disabled = false; btn.textContent = 'Odoslať správu';
  });
})();
