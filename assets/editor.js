(function () {
  'use strict';
  var init = JSON.parse(document.getElementById('stato').textContent), S = init.s, CS = init.csrf;
  var site = document.getElementById('site'), hist = [JSON.stringify(S)], pos = 0, saved = hist[0], cur = null, panel = null, media = null, KEY = 'ets-bozza';
  var I = {
    grab: '<circle cx="9" cy="6" r="1"/><circle cx="15" cy="6" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="9" cy="18" r="1"/><circle cx="15" cy="18" r="1"/>',
    up: '<path d="M6 15l6-6 6 6"/>', down: '<path d="M6 9l6 6 6-6"/>', x: '<path d="M6 6l12 12M18 6L6 18"/>', eye: '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
    off: '<path d="M3 3l18 18M10 5.200A10 10 0 0 1 12 5c6 0 10 7 10 7a18 18 0 0 1-3.200 3.900M6.500 6.700A17 17 0 0 0 2 12s4 7 10 7a9.500 9.500 0 0 0 4.500-1.100"/>',
    copy: '<rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V5a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3"/>', trash: '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/>',
    undo: '<path d="M8 5L4 9l4 4M4 9h10a6 6 0 0 1 0 12h-3"/>', redo: '<path d="M16 5l4 4-4 4M20 9H10a6 6 0 0 0 0 12h3"/>',
    bg: '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 16l5-5 4 4 3-3 6 6"/><circle cx="15.500" cy="8.500" r="1.500"/>', menu: '<path d="M4 7h16M4 12h16M4 17h10"/>',
    style: '<path d="M5 20l5-14 5 14M7 15h6M18 10v10M18 10a2 2 0 1 0 0 0"/>', sec: '<rect x="4" y="3" width="16" height="5" rx="1"/><rect x="4" y="10" width="16" height="5" rx="1"/><path d="M8 20h8M12 18v4"/>',
    g: '<circle cx="11" cy="11" r="7"/><path d="M16 16l5 5"/>', more: '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-5 4-7 8-7s8 2 8 7"/>', link: '<path d="M10 14a4 4 0 0 0 6 0l3-3a4 4 0 0 0-6-6l-1 1M14 10a4 4 0 0 0-6 0l-3 3a4 4 0 0 0 6 6l1-1"/>',
    st: '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
    l: '<path d="M4 6h16M4 12h10M4 18h13"/>', c: '<path d="M4 6h16M7 12h10M5 18h14"/>', r: '<path d="M4 6h16M10 12h10M7 18h13"/>'
  };
  function ic(n) { return '<svg viewBox="0 0 24 24" aria-hidden="true">' + I[n] + '</svg>'; }
  function el(tag, cls, html) { var e = document.createElement(tag); if (cls) e.className = cls; if (html != null) e.innerHTML = html; return e; }
  function esc(s) { var d = document.createElement('i'); d.textContent = s == null ? '' : s; return d.innerHTML.replace(/"/g, '&quot;'); }
  function $(s, r) { return (r || document).querySelector(s); }
  function $$(s, r) { return [].slice.call((r || document).querySelectorAll(s)); }
  function get(p) { return p.split('.').reduce(function (o, k) { return o == null ? o : o[k]; }, S); }
  function set(p, v) { var a = p.split('.'), k = a.pop(), o = a.reduce(function (o, k) { return o[k] == null ? (o[k] = {}) : o[k]; }, S); o[k] = v; }
  function tv(v) { return v && typeof v === 'object' ? v.t || '' : v == null ? '' : String(v); }
  function clone(v) { return JSON.parse(JSON.stringify(v)); }

  /* ---- server ---- */
  function api(a, body, form) {
    return fetch('api.php?a=' + a, { method: 'POST', headers: form ? { 'X-Csrf': CS } : { 'X-Csrf': CS, 'Content-Type': 'application/json' }, body: form || JSON.stringify(body || {}) })
      .catch(function () { throw new Error('Connessione assente. Riprova tra poco.'); })
      .then(function (r) { return r.json().catch(function () { throw new Error('Il server non ha risposto. Riprova tra poco.'); }); })
      .then(function (r) { if (!r.ok) throw new Error(r.msg); return r; });
  }
  var tt; function toast(m, bad) { var t = $('.ed-toast') || document.body.appendChild(el('div', 'ed ed-toast')); t.setAttribute('role', bad ? 'alert' : 'status'); t.className = 'ed ed-toast' + (bad ? ' bad' : ''); t.textContent = m; clearTimeout(tt); tt = setTimeout(function () { t.remove(); }, bad ? 6000 : 2600); }
  function fail(e) { toast(e.message, true); }

  /* ---- cronologia ---- */
  function status() {
    var j = JSON.stringify(S), d = j !== saved;
    $('.ed-st').textContent = d ? 'Modifiche da pubblicare' : 'Tutto pubblicato';
    $('.pub').disabled = !d; $('.un').disabled = pos < 1; $('.re').disabled = pos >= hist.length - 1;
    try { d ? localStorage.setItem(KEY, j) : localStorage.removeItem(KEY); } catch (e) {}
  }
  function commit(draw) { var j = JSON.stringify(S); if (j !== hist[pos]) { hist = hist.slice(0, pos + 1).slice(-60); hist.push(j); pos = hist.length - 1; } status(); if (draw !== false) render(); }
  function jump(d) { if (!hist[pos + d]) return; blur(); pos += d; S = JSON.parse(hist[pos]); status(); render(); if (panel) open(panel, true); }
  var seq = 0;
  function render() {
    var me = ++seq;
    return api('preview', S).then(function (r) { if (me !== seq) return; var y = scrollY; site.setAttribute('style', r.vars); site.innerHTML = r.html; bind(); scrollTo({ top: y, behavior: 'instant' }); }).catch(fail);
  }
  function publish() {
    blur(); var b = $('.pub'), j = JSON.stringify(S); b.disabled = true; b.textContent = 'Pubblico…';
    api('save', S).then(function () { saved = j; toast('Pubblicato. Il sito è aggiornato.'); }).catch(fail).then(function () { b.textContent = 'Pubblica'; status(); });
  }

  /* ---- testo ---- */
  function focusText(n) {
    if (cur === n) return; blur(); cur = n;
    n.setAttribute('contenteditable', 'plaintext-only'); if (n.contentEditable !== 'plaintext-only') n.setAttribute('contenteditable', 'true');
    n.focus(); fmt();
  }
  function store() {
    if (!cur) return; var p = cur.dataset.e, v = get(p), t = cur.innerText.replace(/ /g, ' ').replace(/\n+$/, '');
    if (t === tv(v)) return; if (v && typeof v === 'object') v.t = t; else set(p, t); status();
  }
  function blur() { if (!cur) return; store(); var n = cur; cur = null; n.removeAttribute('contenteditable'); $('.ed-fmt').hidden = true; commit(false); }
  function sty() { var v = get(cur.dataset.e); return v && typeof v === 'object' && v.s && !Array.isArray(v.s) ? v.s : {}; }
  function setSty(k, val, live) {
    store(); var p = cur.dataset.e, v = get(p); if (!v || typeof v !== 'object') { v = { t: tv(v), s: {} }; set(p, v); } if (!v.s || Array.isArray(v.s)) v.s = {};
    if (val === null) delete v.s[k]; else v.s[k] = val;
    var f = $('.fx', cur); if (!f) { f = el('span', 'fx'); while (cur.firstChild) f.appendChild(cur.firstChild); cur.appendChild(f); }
    var s = v.s; f.style.cssText = ''; if (s.size) f.style.fontSize = s.size / 100 + 'em'; if (s.color) f.style.color = s.color; if (s.font) f.style.fontFamily = FONT[s.font][1]; if ('bold' in s) f.style.fontWeight = s.bold ? 750 : 400; if (s.italic) f.style.fontStyle = 'italic';
    cur.style.textAlign = s.align || ''; if (!live) fmt(); status();
  }
  var FONT = { montserrat: ['Montserrat', 'Montserrat'], archivo: ['Archivo', 'Archivo'], figtree: ['Figtree', 'Figtree'], manrope: ['Manrope', 'Manrope'], fraunces: ['Fraunces', 'Fraunces'], malt: ['Montserrat Alternates', '"Montserrat Alternates"'], sistema: ['Del telefono', 'system-ui'] };
  function hex(c) { var m = /(\d+)\D+(\d+)\D+(\d+)/.exec(c); return m ? '#' + [1, 2, 3].map(function (i) { return (+m[i]).toString(16).padStart(2, '0'); }).join('') : '#000000'; }
  function fonts(v, first) { return (first ? '<option value="">' + first + '</option>' : '') + Object.keys(FONT).map(function (k) { return '<option value="' + k + '"' + (k === v ? ' selected' : '') + '>' + FONT[k][0] + '</option>'; }).join(''); }
  function fmt() {
    var b = $('.ed-fmt'), s = sty(), z = s.size || 100, f = $('.fx', cur) || cur, lk = cur.closest('[data-l]'), w = parseInt(getComputedStyle(f).fontWeight, 10) >= 600;
    b.hidden = false;
    b.innerHTML = '<button data-f="-" aria-label="Testo più piccolo">A−</button><output>' + z + '%</output><button data-f="+" aria-label="Testo più grande"><b>A+</b></button><input type="color" aria-label="Colore del testo" value="' + hex(getComputedStyle(f).color) + '">'
      + '<button data-f="b" aria-pressed="' + w + '" aria-label="Grassetto"><b>G</b></button><button data-f="i" aria-pressed="' + !!s.italic + '" aria-label="Corsivo"><i>C</i></button>'
      + '<select aria-label="Carattere">' + fonts(s.font, 'Carattere') + '</select>'
      + ['left', 'center', 'right'].map(function (a, i) { return '<button data-f="' + a + '" aria-pressed="' + (s.align === a) + '" aria-label="Allinea ' + ['a sinistra', 'al centro', 'a destra'][i] + '">' + ic('lcr'[i]) + '</button>'; }).join('')
      + (lk ? '<button data-f="link" aria-label="Cambia collegamento">' + ic('link') + '</button>' : '') + '<button data-f="reset">Azzera</button><button class="ok" data-f="ok">Fatto</button>';
  }

  /* ---- foto e video ---- */
  function upload(files, done) {
    var list = [].slice.call(files); if (!list.length) return;
    list.reduce(function (q, f, i) {
      return q.then(function () { toast('Carico ' + (list.length > 1 ? i + 1 + ' di ' + list.length : f.name) + '…'); var d = new FormData(); d.append('file', f); return api('upload', null, d).then(function (r) { media = null; done(r.f, !!r.video); }); });
    }, Promise.resolve()).then(function () { toast('Caricato. Quando hai finito tocca Pubblica.'); }).catch(fail);
  }
  function pick(kind, multi, done) { var i = el('input'); i.type = 'file'; i.accept = kind === 'video' ? 'video/mp4,video/webm' : 'image/*'; i.multiple = !!multi; i.onchange = function () { upload(i.files, done); }; i.click(); }
  function isVid(f) { return /\.(mp4|webm)$/.test(f); }
  function setImg(p, f) { set(p, f); commit(); }
  function loadMedia() { return media ? Promise.resolve(media) : api('media').then(function (r) { return media = r.items; }); }

  /* ---- agganci alla pagina ---- */
  var NEW = {
    stats: { n: '100', text: 'nuovo dato' }, about: { title: 'Nuovo punto', text: 'Scrivi qui una breve descrizione.' }, services: { title: 'Nuovo servizio', text: 'Scrivi qui una breve descrizione.', image: '' },
    audience: { title: 'Nuovo gruppo', text: 'Scrivi qui una breve descrizione.' }, faq: { title: 'Nuova domanda?', text: 'Scrivi qui la risposta.' }, reviews: { text: 'Scrivi qui le parole del cliente.', name: 'Nome del cliente' },
    gallery: { image: '', title: 'Nuovo lavoro', text: 'Descrivi il lavoro in una frase.' }, contact: { title: 'Reparto', text: 'nome@etssrls.it' }, links: { text: 'Nuova voce', href: '#contatti' }
  };
  function move(arr, a, b) { arr.splice(b, 0, arr.splice(a, 1)[0]); }
  function bind() {
    window.initSito();
    $$('[data-img]', site).forEach(function (n) {
      n.tabIndex = 0;
      n.ondragover = function (e) { e.preventDefault(); n.classList.add('drop'); }; n.ondragleave = function () { n.classList.remove('drop'); };
      n.ondrop = function (e) {
        e.preventDefault(); e.stopPropagation(); n.classList.remove('drop'); var f = e.dataTransfer.getData('text/ets');
        if (f) { if (!isVid(f)) setImg(n.dataset.img, f); } else if (e.dataTransfer.files.length) upload([e.dataTransfer.files[0]], function (f, v) { v ? toast('Qui serve una foto, non un video.', true) : setImg(n.dataset.img, f); });
      };
    });
    var h = $('[data-hero]', site); if (h) {
      h.ondragover = function (e) { e.preventDefault(); };
      h.ondrop = function (e) { e.preventDefault(); var f = e.dataTransfer.getData('text/ets'); f ? heroAdd(f) : upload(e.dataTransfer.files, heroAdd); };
    }
    $$('[data-s]', site).forEach(function (n) {
      var k = +n.dataset.s, s = S.sections[k], b = el('div', 'e-sec');
      b.innerHTML = '<button class="grab" aria-label="Trascina la sezione">' + ic('grab') + '</button><button data-a="up" aria-label="Sposta su"' + (k ? '' : ' disabled') + '>' + ic('up') + '</button><button data-a="down" aria-label="Sposta giù"' + (k < S.sections.length - 1 ? '' : ' disabled') + '>' + ic('down') + '</button>'
        + '<label aria-label="Colore di sfondo"><input type="color" value="' + s.bg + '"></label><button data-a="on" aria-label="' + (s.on ? 'Nascondi' : 'Mostra') + ' la sezione">' + ic(s.on ? 'eye' : 'off') + '</button><button data-a="copy" aria-label="Duplica la sezione">' + ic('copy') + '</button><button data-a="del" aria-label="Elimina la sezione">' + ic('trash') + '</button>';
      $('input', b).oninput = function () { n.style.setProperty('--bg', this.value); }; $('input', b).onchange = function () { s.bg = this.value; commit(); };
      b.onclick = function (e) {
        var a = e.target.closest('[data-a]'); if (!a) return; blur(); a = a.dataset.a;
        if (a === 'up' || a === 'down') { move(S.sections, k, k + (a === 'up' ? -1 : 1)); commit(); }
        if (a === 'on') { s.on = !s.on; commit(); } if (a === 'copy') { var c = clone(s); c.anchor = (s.anchor || s.type) + '-' + Date.now().toString(36).slice(-4); S.sections.splice(k + 1, 0, c); commit(); }
        if (a === 'del') { S.sections.splice(k, 1); commit(); toast('Sezione eliminata. Tocca Annulla per recuperarla.'); }
      };
      n.prepend(b);
    });
    new Sortable($('#main', site), { handle: '.e-sec .grab', draggable: '[data-s]', animation: 180, scrollSensitivity: 90, onEnd: function (e) { var a = e.oldDraggableIndex, b = e.newDraggableIndex; if (a !== b) { blur(); move(S.sections, a, b); commit(); } } });
    $$('[data-list]', site).forEach(function (n) {
      var p = n.dataset.list, nav = p === 'header.links'; if (nav) return;
      var arr = get(p) || []; if (!Array.isArray(arr)) arr = [];
      $$('[data-i]', n).forEach(function (li) {
        var b = el('div', 'e-it', '<button class="grab" aria-label="Trascina">' + ic('grab') + '</button><button aria-label="Elimina">' + ic('x') + '</button>');
        b.lastChild.onclick = function (e) { e.stopPropagation(); blur(); arr.splice(+li.dataset.i, 1); commit(); toast('Eliminato. Tocca Annulla per recuperarlo.'); }; li.append(b);
      });
      new Sortable(n, { handle: '.e-it .grab', draggable: '[data-i]', animation: 180, onEnd: function (e) { if (e.oldDraggableIndex !== e.newDraggableIndex) { blur(); move(arr, e.oldDraggableIndex, e.newDraggableIndex); commit(); } } });
      var ty = S.sections[+p.split('.')[1]].type, add = el('button', 'e-add', ty === 'gallery' ? 'Aggiungi foto' : 'Aggiungi'); add.type = 'button';
      add.onclick = function () { blur(); if (!get(p)) set(p, []); if (ty === 'gallery') return pick('image', true, function (f, v) { if (v) return toast('Qui servono foto, non video.', true); get(p).unshift({ image: f, title: 'Nuovo lavoro', text: 'Descrivi il lavoro in una frase.' }); commit(); toast('Foto aggiunta per prima nello slider. Scrivi titolo e descrizione, poi tocca Pubblica.'); }); get(p).push(clone(NEW[ty])); commit(); };
      n.after(add);
    });
  }
  site.addEventListener('click', function (e) {
    if (e.target.closest('.e-sec,.e-it,.e-add,.burger,.dots,.pause')) return;
    if (e.target.closest('a,button,summary,label')) e.preventDefault();
    var t = e.target.closest('[data-e]'); if (t) return focusText(t);
    var l = e.target.closest('[data-l]'); if (l) { t = $('[data-e]', l); if (t) return focusText(t); }
    blur(); var m = e.target.closest('[data-img]'); if (m) return open({ n: 'foto', p: m.dataset.img });
    if (e.target.closest('[data-hero]')) open({ n: 'sfondo' });
  });
  site.addEventListener('input', store);
  site.addEventListener('keydown', function (e) {
    if (cur && e.key === 'Escape') blur();
    if (cur && e.key === 'Enter' && /^(H\d|SPAN|STRONG|B|CITE)$/.test(cur.tagName) && !e.shiftKey && !/footer|address/.test(cur.dataset.e)) { e.preventDefault(); blur(); }
    if (!cur && e.key === 'Enter' && e.target.dataset && e.target.dataset.img) open({ n: 'foto', p: e.target.dataset.img });
  });
  site.addEventListener('paste', function (e) { if (cur) { e.preventDefault(); document.execCommand('insertText', false, e.clipboardData.getData('text/plain')); } });

  function vids() { var H = S.hero; if (!Array.isArray(H.videos) || !H.videos.length) H.videos = H.video ? [H.video] : []; return H.videos; }
  function heroAdd(f) {
    var H = S.hero; if (isVid(f)) { vids(); if (H.videos.indexOf(f) < 0) H.videos.push(f); H.video = H.videos[0]; H.mode = 'video'; }
    else if (H.mode === 'photo') H.photo = f; else { H.slides.push(f); H.mode = 'slider'; }
    commit(); if (panel && panel.n === 'sfondo') open(panel, true);
  }

  /* ---- pannelli ---- */
  var sheet, body;
  function field(label, p, o) {
    o = o || {}; var f = el('label', 'fld'), v = tv(get(p)); f.innerHTML = label + (o.area ? '<textarea rows="4"></textarea>' : '<input type="' + (o.type || 'text') + '">') + (o.hint ? '<small>' + o.hint + '</small>' : '');
    var i = $('input,textarea', f); i.value = v; if (o.ph) i.placeholder = o.ph; i.oninput = function () { set(p, i.value.trim()); status(); o.on && o.on(i.value); }; i.onchange = function () { commit(o.draw === true); }; body.append(f); return f;
  }
  function sw(label, on, fn, hint) { var f = el('label', 'row', '<span>' + label + (hint ? '<br><small style="font-weight:400;color:#3e4a66">' + hint + '</small>' : '') + '</span><input type="checkbox" role="switch" class="sw">'); $('input', f).checked = on; $('input', f).onchange = function () { fn(this.checked); }; body.append(f); return f; }
  function btn(t, fn, c) { var b = el('button', 'b ' + (c || ''), esc(t)); b.type = 'button'; b.onclick = fn; body.append(b); return b; }
  function h3(t) { body.append(el('h3', '', t)); } function para(t) { var p = el('p', '', t); body.append(p); return p; }
  function range(label, p, min, max, unit, vr) { var f = el('label', 'fld', label + '<span><input type="range" min="' + min + '" max="' + max + '"></span><small></small>'), i = $('input', f), s = $('small', f); i.value = get(p); s.textContent = i.value + unit; i.oninput = function () { s.textContent = i.value + unit; set(p, +i.value); vr && vr(+i.value); }; i.onchange = function () { commit(!vr); }; body.append(f); }
  function thumb(f) { return isVid(f) ? '<video src="' + esc(f) + '#t=0.1" preload="metadata" muted></video>' : '<img src="' + esc(f) + '" alt="" loading="lazy">'; }
  function grid(items, o) {
    var g = el('div', 'grid'); items.forEach(function (f, k) {
      var t = el('div', 'th', thumb(f)); t.tabIndex = 0; t.setAttribute('role', 'button'); t.setAttribute('aria-label', f.split('/').pop()); t.dataset.f = f;
      if (o.click) { t.onclick = function () { o.click(f); }; t.onkeydown = function (e) { if (e.key === 'Enter') o.click(f); }; }
      if (o.drag) { t.draggable = true; t.ondragstart = function (e) { e.dataTransfer.setData('text/ets', f); }; }
      if (o.del && o.del(f, k, 1)) { var x = el('button', 'x', ic('x')); x.setAttribute('aria-label', 'Togli'); x.onclick = function (e) { e.stopPropagation(); o.del(f, k); }; t.append(x); }
      g.append(t);
    }); body.append(g); return g;
  }
  function library(kind, click) {
    h3('Le tue foto e i tuoi video'); para('Tocca per usare. Dal computer puoi anche trascinare sulla pagina.'); var at = body, box = el('div'); body.append(box);
    loadMedia().then(function (m) {
      if (!box.isConnected) return; var keep = body; body = box; body.style.display = 'grid';
      grid(m.filter(function (f) { return kind === 'all' || isVid(f) === (kind === 'video'); }).filter(function (f) { return !/icon|favicon/.test(f); }), { click: click, drag: true });
      body = keep;
    }).catch(fail);
  }
  var P = {
    foto: ['Cambia foto', function (a) {
      btn('Carica dal telefono o computer', function () { pick('image', false, function (f, v) { if (!v) setImg(a.p, f); }); }, 'f');
      if (/\.image$/.test(a.p)) field('Descrizione della foto', a.p.replace(/image$/, 'alt'), { hint: 'La leggono Google e chi non vede le immagini.' });
      library('image', function (f) { setImg(a.p, f); });
    }],
    sfondo: ['Sfondo di apertura', function () {
      var H = S.hero; function mode(m) { H.mode = m; commit(); open(panel, true); }
      sw('Slideshow di foto', H.mode === 'slider', function (v) { mode(v ? 'slider' : 'photo'); }, 'Le foto si alternano da sole');
      sw('Video di sfondo', H.mode === 'video', function (v) { mode(v ? 'video' : 'photo'); }, 'Senza audio, si ripete');
      if (H.mode === 'slider') {
        h3('Foto dello slideshow'); para('Trascina per cambiare ordine.');
        var g = grid(H.slides, { del: function (f, k, ask) { if (ask) return H.slides.length > 1; H.slides.splice(k, 1); commit(); open(panel, true); } });
        new Sortable(g, { animation: 160, delay: 120, delayOnTouchOnly: true, onEnd: function (e) { move(H.slides, e.oldIndex, e.newIndex); commit(); } });
        btn('Aggiungi foto', function () { pick('image', true, heroAdd); }, 'f'); range('Durata di ogni foto', 'hero.seconds', 3, 20, ' secondi');
      } else if (H.mode === 'video') {
        vids(); h3('Video in fila'); para('Partono uno dopo l\'altro e poi ricominciano. Trascina per cambiare ordine.');
        var gv = grid(H.videos, { del: function (f, k, ask) { if (ask) return H.videos.length > 1; H.videos.splice(k, 1); H.video = H.videos[0]; commit(); open(panel, true); } });
        new Sortable(gv, { animation: 160, delay: 120, delayOnTouchOnly: true, onEnd: function (e) { move(H.videos, e.oldIndex, e.newIndex); H.video = H.videos[0]; commit(); } });
        btn('Carica un video', function () { pick('video', false, heroAdd); }, 'f'); para('MP4 o WebM, fino a 80 MB. Meglio breve, 10 o 20 secondi: la pagina si apre più veloce.'); }
      else { para('Slideshow e video sono spenti: si vede una sola foto.'); grid([H.photo], {}); btn('Cambia foto', function () { pick('image', false, heroAdd); }, 'f'); }
      if (S.hero.opacity == null) S.hero.opacity = 100;
      range('Opacità ' + (H.mode === 'video' ? 'del video' : H.mode === 'slider' ? 'delle foto' : 'della foto'), 'hero.opacity', 10, 100, '%', function (v) { $('.hero', site).style.setProperty('--op', v / 100); });
      if (H.hideText == null) H.hideText = false; if (!H.hideAfter) H.hideAfter = 7;
      sw('Nascondi il testo dopo qualche secondo', !!H.hideText, function (v) { H.hideText = v; commit(); open(panel, true); }, 'Così si vede bene lo sfondo. Torna con un tocco.');
      if (H.hideText) range('Il testo resta visibile per', 'hero.hideAfter', 3, 30, ' secondi');
      range('Ombra sotto il testo', 'hero.shade', 0, 90, '%', function (v) { $('.hero', site).style.setProperty('--sh', v / 100); });
      library(H.mode === 'video' ? 'video' : 'image', heroAdd);
    }],
    menu: ['Menu e piè di pagina', function () {
      h3('Voci del menu'); para('Trascina per cambiare ordine.'); var L = S.header.links, box = el('div');
      L.forEach(function (l, k) { var r = el('div', 'ln', '<button class="grab" aria-label="Trascina">' + ic('grab') + '</button><div class="two-in"><input aria-label="Nome"><select aria-label="Dove porta"></select></div><button class="ic" aria-label="Elimina voce">' + ic('trash') + '</button>'); line(r, l); $('.ic', r).onclick = function () { L.splice(k, 1); commit(); open(panel, true); }; box.append(r); });
      body.append(box); new Sortable(box, { handle: '.grab', animation: 160, onEnd: function (e) { move(L, e.oldIndex, e.newIndex); commit(); } });
      btn('Aggiungi voce', function () { L.push(clone(NEW.links)); commit(); open(panel, true); });
      h3('Pulsante in alto'); var c = el('div', 'ln', '<span></span><div class="two-in"><input aria-label="Nome"><select aria-label="Dove porta"></select></div><span></span>'); line(c, S.header.cta); body.append(c);
      h3('Logo'); btn('Cambia logo', function () { open({ n: 'foto', p: 'header.logo' }); });
      h3('Piè di pagina'); colour('Colore di sfondo', 'footer.bg', function (v) { $('.foot', site).style.setProperty('--bg', v); }, true);
      field('Facebook', 'footer.facebook', { draw: true, ph: 'https://facebook.com/…' }); field('Instagram', 'footer.instagram', { draw: true, ph: 'https://instagram.com/…' });
      field('Numero WhatsApp', 'settings.whatsapp', { draw: true, hint: 'Con il prefisso 39. Vuoto per togliere il pulsante verde.' });
    }],
    stile: ['Colori e caratteri', function () {
      colour('Colore principale', 'theme.primary', function (v) { site.style.setProperty('--p', v); }, true); colour('Colore dei pulsanti', 'theme.accent', function (v) { site.style.setProperty('--a', v); }, true); colour('Colore scuro', 'theme.dark', function (v) { site.style.setProperty('--d', v); }, true);
      [['Carattere dei titoli', 'head', '--fh'], ['Carattere dei testi', 'body', '--fb']].forEach(function (x) { var f = el('label', 'fld', x[0] + '<select>' + fonts(S.theme[x[1]]) + '</select>'); $('select', f).onchange = function () { S.theme[x[1]] = this.value; commit(); }; body.append(f); });
      range('Grandezza dei testi', 'theme.size', 80, 130, '%', function (v) { site.style.setProperty('--k', v / 100); });
      para('Per cambiare un testo solo, toccalo nella pagina: in alto compaiono colore, grandezza e carattere.');
    }],
    sezioni: ['Sezioni', function () {
      para('Trascina per cambiare ordine. Con l\'interruttore la sezione si vede o si nasconde.'); var box = el('div');
      S.sections.forEach(function (s) { var r = el('div', 'ln', '<button class="grab" aria-label="Trascina">' + ic('grab') + '</button><b>' + esc(tv(s.title) || NAME[s.type] || s.type) + '</b><input type="checkbox" role="switch" class="sw" aria-label="Mostra">'); $('.sw', r).checked = s.on; $('.sw', r).onchange = function () { s.on = this.checked; commit(); }; box.append(r); });
      body.append(box); new Sortable(box, { handle: '.grab', animation: 160, onEnd: function (e) { move(S.sections, e.oldIndex, e.newIndex); commit(); } });
      h3('Aggiungi una sezione');
      [['about', 'Testo con foto'], ['gallery', 'Lavori realizzati (slider di foto)'], ['cta', 'Invito con pulsante'], ['reviews', 'Testimonianze'], ['faq', 'Domande e risposte'], ['stats', 'Numeri']].forEach(function (x) {
        btn(x[1], function () {
          var t = x[0], s = { type: t, anchor: t + '-' + Date.now().toString(36).slice(-4), on: true, bg: t === 'cta' || t === 'stats' ? S.theme.dark : '#ffffff', title: x[1], text: 'Scrivi qui il testo.', items: t === 'about' || t === 'gallery' ? [] : [clone(NEW[t] || {})] };
          if (t === 'cta') { s.cta = { text: 'Contattaci', href: '#contatti' }; delete s.items; } if (t === 'about') s.image = 'assets/img/campo-solare.webp';
          S.sections.splice(Math.max(0, S.sections.length - 1), 0, s); blur(); commit(false); render().then(function () { var n = document.getElementById(s.anchor); if (n) n.scrollIntoView(); }); if (innerWidth < 761) shut(); else open(panel, true);
        });
      });
    }],
    google: ['Visibilità su Google', function () {
      var sp = el('div', 'serp', '<span></span><b></b><p></p>'); body.append(sp);
      function pv() { $('span', sp).textContent = location.host; $('b', sp).textContent = cut(S.seo.title, 60); $('p', sp).textContent = cut(S.seo.desc, 158); cnt(a, tv(S.seo.title).length, 30, 60); cnt(b, tv(S.seo.desc).length, 110, 158); }
      function cut(s, n) { s = tv(s); return s.length > n ? s.slice(0, n).replace(/\s\S*$/, '') + ' …' : s; }
      function cnt(f, n, lo, hi) { if (!f) return; var s = $('small', f); s.className = 'cnt' + (n < lo || n > hi ? ' bad' : ''); s.textContent = n + ' caratteri. ' + (n < lo ? 'Troppo corto: arriva almeno a ' + lo + '.' : n > hi ? 'Troppo lungo: Google taglia dopo circa ' + hi + '.' : 'Lunghezza giusta.'); }
      var a, b; a = field('Titolo', 'seo.title', { hint: ' ', on: pv }); b = field('Descrizione', 'seo.desc', { area: 1, hint: ' ', on: pv }); pv();
      sw('Visibile su Google', !!S.seo.index, function (v) { S.seo.index = v; commit(false); }, 'Accendi solo sul dominio definitivo');
      h3('Foto quando condividi il link'); grid([S.seo.image], {}); btn('Cambia foto', function () { pick('image', false, function (f) { S.seo.image = f; commit(false); open(panel, true); }); });
      field('Codice di verifica Google', 'seo.verify', { hint: 'Da Search Console, solo il codice tra virgolette.' });
      h3('Parole chiave'); field('Le parole che i clienti cercano', 'seo.keywords', { area: 1, hint: 'Separate da virgole. Usale anche nei titoli e nei testi della pagina: è lì che Google le legge davvero.' });
      field('Zone in cui lavorate', 'seo.areas', { area: 1, draw: true, hint: 'Separate da virgole. Scrivete \"Tutta Italia\" se lavorate ovunque. Compaiono nei contatti e aiutano nelle ricerche locali, come \"fotovoltaico Faenza\".' });
      h3('Statistiche'); field('Codice Google Analytics', 'seo.ga', { ph: 'G-XXXXXXXXXX', hint: 'Da analytics.google.com. Ai visitatori chiediamo prima il consenso, come vuole la legge.' });
    }],
    altro: ['Messaggi e account', function () {
      h3('Visitatori e contatti'); para('Quante persone visitano il sito e quante toccano Chiama o WhatsApp.'); btn('Apri le statistiche', function () { store(); location.href = 'statistiche.php'; });
      h3('Richieste dal sito'); var box = el('div'); box.style.cssText = 'display:grid;gap:10px'; body.append(box);
      function draw(r) {
        box.innerHTML = r.items.length ? '' : '<p>Nessuna richiesta per ora. Arrivano qui quando qualcuno compila il modulo contatti.</p>';
        r.items.forEach(function (l) { var c = el('div', 'lead-c' + (l.letto ? '' : ' new'), '<b>' + esc(l.nome) + '</b><small>' + new Date(l.quando).toLocaleString('it-IT', { dateStyle: 'medium', timeStyle: 'short' }) + '</small><p>' + esc(l.messaggio) + '</p><a href="tel:' + esc(l.telefono.replace(/[^\d+]/g, '')) + '">Chiama ' + esc(l.telefono) + '</a>' + (l.email ? '<a href="mailto:' + esc(l.email) + '">' + esc(l.email) + '</a>' : '')), d = el('button', 'b d', 'Elimina'); d.onclick = function () { if (d.dataset.ok) api('leads', { del: l.id }).then(draw).catch(fail); else { d.dataset.ok = 1; d.textContent = 'Tocca ancora per eliminare per sempre'; } }; c.append(d); box.append(c); });
      }
      api('leads', { seen: 1 }).then(function (r) { draw(r); badge(0); }).catch(fail);
      field('Email per gli avvisi', 'settings.notify', { type: 'email', ph: 'info@etssrls.it', hint: 'Ogni richiesta arriva anche qui. Ricordati di pubblicare.' });
      h3('Versioni precedenti'); para('Riporta il sito a prima. Poi controlla e tocca Pubblica.'); var vs = el('label', 'fld', '<select aria-label="Versione"><option value="">Scegli una versione</option><option value="originale">Contenuti iniziali</option></select>'), se = $('select', vs); body.append(vs);
      api('versions').then(function (r) { r.items.forEach(function (v) { var m = v.match(/(\d{4})(\d\d)(\d\d)-(\d\d)(\d\d)/), o = el('option', '', m[3] + '/' + m[2] + '/' + m[1] + ', ore ' + m[4] + ':' + m[5]); o.value = v; se.append(o); }); }).catch(fail);
      se.onchange = function () { if (se.value) api('version', { id: se.value }).then(function (r) { S = r.s; commit(); toast('Versione caricata. Tocca Pubblica per confermare.'); }).catch(fail); };
      h3('Cambia password'); var f = el('form', '', '<label class="fld">Password attuale<input type="password" autocomplete="current-password" required></label><br><label class="fld">Nuova password<input type="password" autocomplete="new-password" minlength="10" required><small>Almeno 10 caratteri.</small></label><br><button class="b">Cambia password</button>'); f.onsubmit = function (e) { e.preventDefault(); var i = $$('input', f); api('password', { old: i[0].value, 'new': i[1].value }).then(function () { f.reset(); toast('Password cambiata.'); }).catch(fail); }; body.append(f);
      h3('App sul telefono'); para('Installa il sito come app su Android, iPhone o tablet: si apre dall\'icona e ti porta subito qui.'); btn('Installa l\'app', function () { window.etsInstall(); });
      h3('Account'); btn('Esci', function () { location.href = 'login.php?esci=' + CS; });
    }]
  };
  var NAME = { stats: 'Numeri', cta: 'Invito con pulsante', gallery: 'Galleria' };
  function line(r, l) {
    var i = $('input', r), s = $('select', r), h = l.href; i.value = tv(l.text); i.onchange = function () { l.text = i.value; commit(); };
    var tel = S.sections.filter(function (x) { return x.type === 'contact'; })[0], n = tel ? tv(tel.phone).replace(/\D/g, '') : '';
    var o = [['#inizio', 'Inizio pagina']].concat(S.sections.map(function (x) { return ['#' + x.anchor, 'Sezione: ' + (tv(x.title) || NAME[x.type])]; }), n ? [['tel:+39' + n.replace(/^39(?=\d{9,})/, ''), 'Chiama ' + tv(tel.phone)]] : [], S.settings.whatsapp ? [['https://wa.me/' + S.settings.whatsapp, 'Apre WhatsApp']] : []);
    if (!o.some(function (x) { return x[0] === h; })) o.push([h, h]); o.push(['?', 'Altro indirizzo…']);
    s.innerHTML = o.map(function (x) { return '<option value="' + esc(x[0]) + '"' + (x[0] === h ? ' selected' : '') + '>' + esc(x[1]) + '</option>'; }).join('');
    s.onchange = function () { if (s.value !== '?') { l.href = s.value; return commit(); } var x = el('input'); x.placeholder = 'https://…'; x.setAttribute('aria-label', 'Indirizzo'); x.onchange = function () { var v = x.value.trim(); if (v && !/^(https?:|mailto:|tel:|#|\/)/.test(v)) v = 'https://' + v; if (v) { l.href = v; commit(); } }; s.after(x); x.focus(); };
  }
  function colour(label, p, live, draw) { var f = el('label', 'row', label + '<input type="color">'), i = $('input', f); i.value = get(p); i.oninput = function () { live(i.value); }; i.onchange = function () { set(p, i.value); commit(draw); }; body.append(f); }
  function open(a, keep) {
    if (!keep) blur(); var y = keep ? body.scrollTop : 0; panel = a; sheet.hidden = false; body.innerHTML = '';
    if (a.n === 'link') { $('h2', sheet).textContent = 'Collegamento'; var r = el('div', 'ln', '<span></span><div class="two-in"><input aria-label="Nome"><select aria-label="Dove porta"></select></div><span></span>'); line(r, get(a.p)); body.append(r); }
    else { $('h2', sheet).textContent = P[a.n][0]; P[a.n][1](a); }
    body.scrollTop = y; $$('.ed-bar button').forEach(function (b) { b.setAttribute('aria-expanded', b.dataset.p === a.n); });
  }
  function shut() { sheet.hidden = true; panel = null; $$('.ed-bar button').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); }); }
  function badge(n) { var b = $('.ed-bar [data-p=altro]'), i = $('i', b); if (i) i.remove(); if (n) b.append(el('i', '', n)); }

  /* ---- avvio ---- */
  var top = el('div', 'ed ed-top', '<span class="ed-st" role="status"></span><button class="un" aria-label="Annulla">' + ic('undo') + '</button><button class="re" aria-label="Ripeti">' + ic('redo') + '</button><button class="stt" aria-label="Visitatori e contatti">' + ic('st') + '<span class="lbl">Visitatori</span></button><button class="vw" aria-label="Guarda il sito come un visitatore">' + ic('eye') + '<span class="lbl">Guarda il sito</span></button><button class="pub">Pubblica</button>');
  var f = el('div', 'ed ed-fmt'); f.hidden = true; f.setAttribute('role', 'toolbar'); f.setAttribute('aria-label', 'Formato del testo');
  sheet = el('aside', 'ed ed-sheet', '<header><h2></h2><button aria-label="Chiudi">' + ic('x') + '</button></header><div class="ed-body"></div>'); sheet.hidden = true; body = $('.ed-body', sheet);
  var bar = el('nav', 'ed ed-bar', [['sfondo', 'bg', 'Sfondo'], ['menu', 'menu', 'Menu'], ['stile', 'style', 'Stile'], ['sezioni', 'sec', 'Sezioni'], ['google', 'g', 'Google'], ['altro', 'more', 'Altro']].map(function (x) { return '<button data-p="' + x[0] + '" aria-expanded="false">' + ic(x[1]) + x[2] + '</button>'; }).join('')); bar.setAttribute('aria-label', 'Strumenti');
  document.body.append(top, f, sheet, bar);
  $('.un').onclick = function () { jump(-1); }; $('.re').onclick = function () { jump(1); }; $('.pub').onclick = publish; $('.stt').onclick = function () { store(); location.href = 'statistiche.php'; }; $('.vw').onclick = function () { window.open('./', '_blank'); };
  $('header button', sheet).onclick = shut; bar.onclick = function (e) { var b = e.target.closest('[data-p]'); if (!b) return; panel && panel.n === b.dataset.p ? shut() : open({ n: b.dataset.p }); if (b.dataset.p === 'sfondo' && panel) scrollTo(0, 0); };
  f.onmousedown = function (e) { if (e.target.closest('button')) e.preventDefault(); };
  f.onclick = function (e) {
    var b = e.target.closest('[data-f]'); if (!b || !cur) return; var a = b.dataset.f, s = sty(), z = s.size || 100;
    if (a === 'ok') return blur(); if (a === '-') return setSty('size', Math.max(50, z - 10)); if (a === '+') return setSty('size', Math.min(220, z + 10));
    if (a === 'b') return setSty('bold', b.getAttribute('aria-pressed') !== 'true'); if (a === 'i') return setSty('italic', !s.italic);
    if (a === 'link') { var p = cur.closest('[data-l]').dataset.l; return open({ n: 'link', p: p }); }
    if (a === 'reset') { store(); var v = get(cur.dataset.e), q = cur.dataset.e; set(q, tv(v)); blur(); return commit(); }
    setSty('align', s.align === a ? null : a);
  };
  f.oninput = function (e) { if (cur && e.target.type === 'color') setSty('color', e.target.value, true); }; f.onchange = function (e) { if (cur && e.target.tagName === 'SELECT') setSty('font', e.target.value || null); };
  addEventListener('keydown', function (e) { if ((e.ctrlKey || e.metaKey) && !cur && !/INPUT|TEXTAREA/.test(e.target.tagName) && e.key.toLowerCase() === 'z') { e.preventDefault(); jump(e.shiftKey ? 1 : -1); } if ((e.ctrlKey || e.metaKey) && e.key === 's') { e.preventDefault(); publish(); } });
  addEventListener('beforeunload', function (e) { store(); if (JSON.stringify(S) !== saved) e.preventDefault(); });
  addEventListener('dragover', function (e) { e.preventDefault(); }); addEventListener('drop', function (e) { e.preventDefault(); });
  bind(); var draft; try { draft = localStorage.getItem(KEY); } catch (e) {} 
  if (draft && draft !== saved) { try { S = JSON.parse(draft); commit(); toast('Ho ritrovato le modifiche non ancora pubblicate.'); } catch (e) { status(); } } else status();
  api('leads').then(function (r) { badge(r.items.filter(function (l) { return !l.letto; }).length); }).catch(function () {});
})();
