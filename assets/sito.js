(function () {
  var timer, calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
  window.initSito = function () {
    clearInterval(timer);
    var q = function (s, r) { return (r || document).querySelector(s); }, all = function (s, r) { return [].slice.call((r || document).querySelectorAll(s)); };
    // menu
    var b = q('.burger'), nav = q('#menu');
    function menu(o) { nav.classList.toggle('open', o); b.setAttribute('aria-expanded', o); q('.bt', b).textContent = o ? 'Chiudi' : 'Menu'; }
    b.onclick = function () { menu(!nav.classList.contains('open')); };
    nav.addEventListener('click', function (e) { if (e.target.closest('a') && !document.body.classList.contains('editing')) menu(false); });
    document.onkeydown = function (e) { if (e.key === 'Escape' && nav.classList.contains('open')) { menu(false); b.focus(); } };
    // sfondo
    var hero = q('.hero'), vid = q('.bg video'), S = all('.bg .slide'), D = all('.dots button'), p = q('.pause'), cur = 0, stop = calm;
    function go(n) {
      if (n === cur || !S[n]) return;
      var a = S[cur], z = S[n];
      if (z.dataset.src) { z.src = z.dataset.src; z.removeAttribute('data-src'); }
      (z.decode ? z.decode().catch(function () {}) : Promise.resolve()).then(function () {
        S.forEach(function (x) { x.classList.remove('was', 'go', 'on'); });
        a.classList.add('was'); z.classList.add('on', 'go');
        D.forEach(function (x, i) { i === n ? x.setAttribute('aria-current', 'true') : x.removeAttribute('aria-current'); });
      });
      cur = n;
    }
    function run() { clearInterval(timer); if (S.length > 1 && !stop) timer = setInterval(function () { if (!document.hidden) go((cur + 1) % S.length); }, hero.dataset.seconds * 1000); }
    function set(x) { stop = x; p.setAttribute('aria-pressed', x); p.setAttribute('aria-label', x ? 'Avvia lo sfondo in movimento' : 'Ferma lo sfondo in movimento'); if (vid) x ? vid.pause() : vid.play().catch(function () {}); run(); }
    // testo che si nasconde per lasciar vedere lo sfondo
    var qt, ed = document.body.classList.contains('editing'), pk = q('.peek');
    function quiet() { clearTimeout(qt); hero.classList.remove('quiet', 'cue'); if (hero.dataset.hide && !calm && !ed) qt = setTimeout(function () { if (!hero.contains(document.activeElement) || document.activeElement === document.body) hero.classList.add('quiet', 'cue'); }, hero.dataset.hide * 1000); }
    var dn = q('.down'); if (dn) dn.onclick = function (e) { e.preventDefault(); var n = hero.nextElementSibling; if (n) n.scrollIntoView({ behavior: calm ? 'auto' : 'smooth' }); };
    if (vid) vid.addEventListener('ended', function () { if (!ed) hero.classList.add('cue'); });
    if (vid && !vid.dataset.videos) vid.addEventListener('timeupdate', function () { if (!ed && vid.duration && vid.currentTime > vid.duration - .4) hero.classList.add('cue'); });
    if (pk) pk.onclick = quiet;
    hero.onpointerdown = function (e) { if (!e.target.closest('.ctl,.down')) quiet(); };
    hero.addEventListener('focusin', function (e) { if (!e.target.closest('.ctl')) { clearTimeout(qt); hero.classList.remove('quiet'); } });
    quiet();
    // barra del menu: vetro chiaro sopra lo sfondo, più scura scorrendo
    var top = q('.top'); window.onscroll = function () { top.classList.toggle('solid', scrollY > hero.offsetHeight - 90); }; window.onscroll();
    // numeri che contano e barre che si riempiono
    all('.stats').forEach(function (u) {
      if (ed || calm || !('IntersectionObserver' in window)) return;
      var items = all('li', u).map(function (li, k) {
        var s = q('strong', li); if (!s) return null; var t = q('.fx', s) || s, txt = t.textContent, m = txt.match(/^(\D*)([\d.,]+)(.*)$/);
        li.style.setProperty('--d2', k * .25 + 's');
        if (!m) return null; var dot = /\d[.,]\d{3}/.test(m[2]), n = parseInt(m[2].replace(/\D/g, ''), 10);
        t.textContent = m[1] + '0' + m[3]; return { t: t, n: n, a: m[1], z: m[3], dot: dot, d: k * 250 };
      });
      u.classList.add('run');
      var io = new IntersectionObserver(function (en) {
        if (!en[0].isIntersecting) return; io.disconnect(); requestAnimationFrame(function () { u.classList.add('go'); });
        items.forEach(function (it) { if (!it) return; var t0 = performance.now() + it.d;
          (function step(now) { var k = Math.min(1, Math.max(0, (now - t0) / 2200)), e = 1 - Math.pow(1 - k, 3), v = Math.round(it.n * e);
            it.t.textContent = it.a + (it.dot ? String(v).replace(/\B(?=(\d{3})+(?!\d))/g, '.') : v) + it.z; if (k < 1) requestAnimationFrame(step); })(t0);
        });
      }, { threshold: .4 });
      io.observe(u);
    });
    if (vid && vid.dataset.videos) {
      var L = JSON.parse(vid.dataset.videos), vi = 0, nx = document.createElement('video'); nx.preload = 'auto'; nx.muted = true;
      vid.onended = function () { vi = (vi + 1) % L.length; vid.src = L[vi]; if (!stop) vid.play().catch(function () {}); nx.src = L[(vi + 1) % L.length]; };
      nx.src = L[1];
    }
    D.forEach(function (x, i) { x.onclick = function () { go(i); run(); }; });
    if (p) { p.onclick = function () { set(!stop); }; set(stop); }
    // modulo contatti
    var f = q('.form');
    if (f && !document.body.classList.contains('editing')) f.onsubmit = function (e) {
      e.preventDefault();
      var m = q('.msg', f), bad = all('[required]', f).concat(all('[type=email]', f)).filter(function (x) { var ko = !x.checkValidity(); x.setAttribute('aria-invalid', ko); return ko; });
      function say(t, err) { m.hidden = false; m.textContent = t; m.classList.toggle('err', !!err); }
      if (bad.length) { say(bad[0].type === 'checkbox' ? 'Per inviare, conferma di aver letto la privacy policy.' : bad[0].type === 'email' ? 'Controlla l\'indirizzo email.' : 'Compila nome, telefono e messaggio.', 1); bad[0].focus(); return; }
      var btn = q('button', f); btn.disabled = true;
      fetch(f.action, { method: 'POST', body: new FormData(f), headers: { 'X-Requested-With': 'fetch' } }).then(function (r) { return r.json(); }).then(function (r) {
        say(r.msg, !r.ok); if (r.ok) f.reset();
      }).catch(function () { say('Connessione assente: il messaggio non è partito. Riprova o chiamaci.', 1); }).then(function () { btn.disabled = false; m.scrollIntoView({ block: 'center' }); });
    };
  };
  initSito();
  // app installabile
  var ask, ib = document.querySelector('.inst'), ios = /iphone|ipad|ipod/i.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
  var standalone = matchMedia('(display-mode: standalone)').matches || navigator.standalone;
  if ('serviceWorker' in navigator) navigator.serviceWorker.register('sw.js').catch(function () {});
  addEventListener('beforeinstallprompt', function (e) { e.preventDefault(); ask = e; if (ib) ib.hidden = false; });
  if (ib && !standalone) ib.hidden = false;
  window.etsInstall = function () {
    if (ask) { ask.prompt(); ask.userChoice.then(function () { ask = null; }); return; }
    var d = document.createElement('dialog'); d.className = 'inst-d';
    d.innerHTML = '<h2>Installa l\'app ETS</h2>' + (ios ? '<ol><li>Apri questa pagina con <b>Safari</b>.</li><li>Tocca il pulsante <b>Condividi</b> (il quadrato con la freccia in su).</li><li>Scegli <b>Aggiungi alla schermata Home</b>.</li></ol>' : '<ol><li>Apri il menu del browser (i tre puntini).</li><li>Scegli <b>Installa app</b> oppure <b>Aggiungi a schermata Home</b>.</li></ol>') + '<button type="button">Ho capito</button>';
    (document.getElementById('site') || document.body).append(d); d.querySelector('button').onclick = function () { d.close(); d.remove(); }; d.showModal();
  };
  if (ib) ib.onclick = window.etsInstall;
})();
