(() => {
  'use strict';
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.documentElement.classList.add('js');

  /* ---------- home page ---------- */
  const reveal = $$('.bento .box, .steps li, .closing, .sec > h2');
  if (reveal.length && !calm && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.filter((e) => e.isIntersecting).forEach((e, i) => {
        e.target.style.transitionDelay = i * 70 + 'ms';
        e.target.classList.add('in');
        io.unobserve(e.target);
      });
    }, { threshold: 0.12 });
    reveal.forEach((el) => { el.classList.add('reveal'); io.observe(el); });
  }

  const claims = $$('.claimbox input');
  if (claims.length && !calm) {
    const names = ['mary', 'aamir', 'studio', 'sana', 'thebakery', 'yourname'];
    let n = 0, len = 0, dir = 1;
    const type = () => {
      len += dir;
      claims.forEach((c) => { c.placeholder = names[n].slice(0, len); });
      let wait = dir > 0 ? 110 : 50;
      if (len === names[n].length) { dir = -1; wait = 1500; }
      else if (len === 0) { dir = 1; n = (n + 1) % names.length; }
      setTimeout(type, wait);
    };
    type();
  }

  const float = $('.float');
  if (float && !calm) {
    addEventListener('pointermove', (e) => {
      const x = e.clientX / innerWidth - 0.5, y = e.clientY / innerHeight - 0.5;
      $$('.chip', float).forEach((c, i) => { c.style.transform = `translate(${x * (i + 1) * 7}px, ${y * (i + 1) * 7}px)`; });
    }, { passive: true });
  }

  /* ---------- menu ---------- */
  const menu = $('.menu');
  if (menu) {
    addEventListener('click', (e) => { if (!menu.contains(e.target) || e.target.closest('a')) menu.open = false; });
    addEventListener('keydown', (e) => { if (e.key === 'Escape') menu.open = false; });
  }

  /* ---------- dashboard ---------- */
  const dash = $('#dash');
  if (!dash) return;
  const items = $('#pv-items');
  const preview = $('.preview');
  let busy = Promise.resolve();
  let timer;

  const toast = (text, bad) => {
    const t = $('#toast');
    t.textContent = text;
    t.className = 'show' + (bad ? ' bad' : '');
    clearTimeout(timer);
    timer = setTimeout(() => { t.className = ''; }, 3200);
  };

  const rects = () => new Map($$('#links .link').map((el) => [el.dataset.id, el.getBoundingClientRect().top]));
  const slide = (before) => {
    if (calm) return;
    $$('#links .link').forEach((el) => {
      const was = before.get(el.dataset.id);
      if (was === undefined) {
        el.animate([{ opacity: 0, transform: 'translateY(-10px) scale(.97)' }, { opacity: 1, transform: 'none' }], { duration: 320, easing: 'ease-out' });
      } else if (was !== el.getBoundingClientRect().top) {
        el.animate([{ transform: `translateY(${was - el.getBoundingClientRect().top}px)` }, { transform: 'none' }], { duration: 280, easing: 'ease-out' });
      }
    });
  };

  // The preview mirrors what is in the editor, including text not yet saved.
  const paint = () => {
    const f = $('.profile', dash);
    const name = $('[name=name]', f).value.trim() || items.dataset.handle;
    $('#pv-name').textContent = name;
    $('#pv-av').textContent = [...name][0].toUpperCase();
    $('#pv-bio').textContent = $('[name=bio]', f).value;
    const av = $('#pv-av'), x = $('[name=photo_x]', dash);
    if (x) av.style.setProperty('--x', x.value + '%');
    $('.pv').className = 'pv ' + $('[name=theme]:checked', f).value;
    items.replaceChildren(...$$('#links .link', dash).map((row) => {
      const tile = $('.tile', row).cloneNode(true);
      const a = document.createElement('div');
      a.className = 'item ' + tile.classList[1];
      const t = document.createElement('span');
      t.className = 't';
      t.textContent = $('[name=title]', row).value;
      a.append(tile, t);
      return a;
    }));
  };

  const enhance = () => {
    $$('[data-copy], .grip, .edit, .quick', dash).forEach((el) => { el.hidden = false; });
    $$('[data-share]', dash).forEach((el) => { el.hidden = !navigator.share; });
  };

  // Send one change at a time, then swap in the fresh editor the server returns.
  const send = (form, quiet) => {
    busy = busy.then(async () => {
      const current = form.isConnected ? form : $$('form', dash).find((f) => f.getAttribute('action') === form.getAttribute('action')) || form;
      const body = new FormData(current);
      const token = $('input[name^=csrf]', dash);
      if (token) body.set(token.name, token.value);
      current.classList.add('saving');
      const res = await fetch(current.getAttribute('action'), { method: 'POST', body, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      if (new URL(res.url).pathname === '/login') { location.href = '/login'; return; }
      const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
      const next = $('#dash', doc);
      if (!res.ok || !next) { location.reload(); return; }
      const failed = $('.note.bad', next), done = $('.note:not(.bad)', next);

      // Keep anything typed elsewhere but not saved yet, and keep the open panel open.
      const open = $$('#links .link.open', dash).map((el) => el.dataset.id);
      const action = current.getAttribute('action');
      const key = (el) => el.form.getAttribute('action') + '|' + el.name;
      const typed = new Map($$('input:not([type=hidden]):not([type=radio]):not([type=file]), textarea', dash)
        .filter((el) => el.value !== el.defaultValue && (failed || el.form.getAttribute('action') !== action))
        .map((el) => [key(el), el.value]));
      const before = rects(), focus = document.activeElement && document.activeElement.form ? key(document.activeElement) : '';
      dash.replaceChildren(...next.childNodes);
      $$('.note', dash).forEach((n) => n.remove());
      $$('input:not([type=hidden]), textarea', dash).forEach((el) => {
        if (typed.has(key(el))) el.value = typed.get(key(el));
        if (key(el) === focus) el.focus({ preventScroll: true });
      });
      open.forEach((id) => { const row = $(`#links .link[data-id="${id}"]`, dash); if (row) toggle(row, true); });
      enhance();
      const freshAv = $('#pv-av', doc);
      if (freshAv) $('#pv-av').setAttribute('style', freshAv.getAttribute('style') || '');
      paint();
      slide(before);
      if (failed) toast(failed.textContent, true);
      else if (done) toast(done.textContent);
      else if (!quiet) toast('Saved.');
    }).catch(() => {
      form.classList.remove('saving');
      toast('Could not save. Check your connection.', true);
    });
  };

  const toggle = (row, open) => {
    row.classList.toggle('open', open);
    const b = $('.edit', row);
    b.textContent = open ? 'Close' : 'Edit';
    b.setAttribute('aria-expanded', open);
  };

  dash.addEventListener('submit', (e) => {
    const form = e.target;
    if ('native' in form.dataset) return;
    e.preventDefault();
    if ('confirm' in form.dataset) {
      const b = $('button', form);
      if (!b.classList.contains('sure')) {
        const label = b.textContent;
        b.classList.add('sure');
        b.textContent = 'Tap again to confirm';
        setTimeout(() => { b.classList.remove('sure'); b.textContent = label; }, 3000);
        return;
      }
    }
    send(form);
  });

  dash.addEventListener('input', paint);
  dash.addEventListener('change', (e) => {
    const form = e.target.closest('[data-autosave]');
    if (!form) return;
    paint();
    if (e.target.type === 'file') shrink(e.target).then(() => send(form, true));
    else send(form, true);
  });

  // Phone photos are large, so make them smaller before they are sent.
  const shrink = async (input) => {
    try {
      const file = input.files[0];
      const bmp = await createImageBitmap(file, { imageOrientation: 'from-image' });
      const k = Math.min(1, 1600 / Math.max(bmp.width, bmp.height));
      const c = document.createElement('canvas');
      c.width = Math.round(bmp.width * k);
      c.height = Math.round(bmp.height * k);
      const g = c.getContext('2d');
      g.fillStyle = '#fff';
      g.fillRect(0, 0, c.width, c.height);
      g.drawImage(bmp, 0, 0, c.width, c.height);
      const blob = await new Promise((ok) => c.toBlob(ok, 'image/jpeg', 0.86));
      const data = new DataTransfer();
      data.items.add(new File([blob], 'photo.jpg', { type: 'image/jpeg' }));
      input.files = data.files;
    } catch { /* send the original; the server checks it */ }
  };

  dash.addEventListener('click', async (e) => {
    const b = e.target.closest('button');
    if (!b) return;
    if (b.classList.contains('edit')) {
      const row = b.closest('.link');
      toggle(row, !row.classList.contains('open'));
    } else if (b.dataset.copy) {
      try { await navigator.clipboard.writeText(b.dataset.copy); toast('Copied.'); }
      catch { toast(b.dataset.copy); }
    } else if (b.dataset.share) {
      navigator.share({ url: b.dataset.share }).catch(() => {});
    } else if (b.dataset.prefix) {
      const f = b.closest('form'), url = $('[name=url]', f), title = $('[name=title]', f);
      url.value = b.dataset.prefix;
      if (!title.value) title.value = b.dataset.title;
      url.focus();
    }
  });

  // Drag to reorder, with mouse or finger.
  dash.addEventListener('pointerdown', (e) => {
    const grip = e.target.closest('.grip');
    if (!grip || e.button > 0) return;
    e.preventDefault();
    const row = grip.closest('.link'), list = row.parentNode;
    const order = () => $$('.link', list).map((el) => el.dataset.id).join();
    const start = order();
    row.classList.add('drag');
    const move = (ev) => {
      const after = $$('.link', list).filter((el) => el !== row)
        .find((el) => { const r = el.getBoundingClientRect(); return ev.clientY < r.top + r.height / 2; }) || null;
      if (row.nextElementSibling !== after) {
        const before = rects();
        list.insertBefore(row, after);
        before.delete(row.dataset.id);
        $$('.link', list).filter((el) => el !== row && before.has(el.dataset.id)).forEach((el) => {
          const d = before.get(el.dataset.id) - el.getBoundingClientRect().top;
          if (d && !calm) el.animate([{ transform: `translateY(${d}px)` }, { transform: 'none' }], { duration: 200, easing: 'ease-out' });
        });
        paint();
      }
      if (ev.clientY < 70) scrollBy(0, -12);
      else if (ev.clientY > innerHeight - 70) scrollBy(0, 12);
    };
    const up = () => {
      removeEventListener('pointermove', move);
      removeEventListener('pointerup', up);
      removeEventListener('pointercancel', up);
      row.classList.remove('drag');
      if (order() === start) return;
      const form = $('#order', dash);
      $$('[name="ids[]"]', form).forEach((el) => el.remove());
      order().split(',').forEach((id) => {
        const i = document.createElement('input');
        i.type = 'hidden'; i.name = 'ids[]'; i.value = id;
        form.append(i);
      });
      send(form, true);
    };
    addEventListener('pointermove', move);
    addEventListener('pointerup', up);
    addEventListener('pointercancel', up);
  });

  const peek = $('.peek');
  peek.hidden = false;
  peek.addEventListener('click', () => preview.classList.add('show'));
  preview.addEventListener('click', (e) => { if (e.target === preview || e.target.closest('.close')) preview.classList.remove('show'); });
  addEventListener('keydown', (e) => { if (e.key === 'Escape') preview.classList.remove('show'); });

  enhance();
  $$('.note', dash).forEach((n) => { toast(n.textContent, n.classList.contains('bad')); n.remove(); });
})();
