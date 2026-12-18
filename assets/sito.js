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
    // lavori realizzati: nastro di foto che scorre di continuo, si ferma al tocco, frecce e foto a tutto schermo
    all('.s-gallery').forEach(function (sec) {
      var g = q('.gal', sec), it = all('.gal > li', sec), n = q('.car-n', sec), pv = q('.prev', sec), nx = q('.next', sec), pb = q('.car-p', sec);
      if (!g || !it.length) return;
      var N = it.length, off = false, rest = 0, hov = false, last = 0, raf, pos = 0, fine = matchMedia('(hover: hover) and (pointer: fine)').matches;
      var cr = q('.car', sec), speed = +(cr && cr.dataset.speed) || 140; // pixel al secondo
      if (!ed && N > 1) it.forEach(function (li) { var c = li.cloneNode(true); c.setAttribute('aria-hidden', 'true'); c.removeAttribute('aria-label'); all('a,button', c).forEach(function (x) { x.tabIndex = -1; }); g.append(c); });
      var cards = all('.gal > li', sec);
      function half() { return cards[N] ? cards[N].offsetLeft - cards[0].offsetLeft : g.scrollWidth; }
      function idx() { var x = g.scrollLeft + g.clientWidth * .3, best = 0; cards.forEach(function (li, i) { if (li.offsetLeft - cards[0].offsetLeft <= x) best = i; }); return best % N; }
      function upd() { if (n) n.textContent = (idx() + 1) + ' / ' + N; }
      function wrap() { var h = half(); if (h > 0) { if (g.scrollLeft >= h) g.scrollLeft -= h; else if (g.scrollLeft <= 0 && cards.length > N) g.scrollLeft += h; } }
      function moving() { return !off && !rest && !hov && !document.hidden && !ed; }
      function tick(t) {
        raf = requestAnimationFrame(tick);
        var dt = last ? Math.min(.05, (t - last) / 1000) : 0; last = t;
        if (!moving()) { g.classList.remove('flow'); pos = g.scrollLeft; return; }
        g.classList.add('flow'); pos += speed * dt; g.scrollLeft = pos; if (g.scrollLeft < pos - 2 || pos >= half()) { wrap(); pos = g.scrollLeft; }
      }
      function hold(ms) { clearTimeout(rest); rest = setTimeout(function () { rest = 0; last = 0; }, ms || 5000); g.classList.remove('flow'); }
      function to(d) { hold(6000); var c = cards[0], w = (c.offsetWidth + parseFloat(getComputedStyle(g).columnGap || 20)); wrap(); g.scrollBy({ left: d * w, behavior: calm ? 'auto' : 'smooth' }); }
      var st; g.addEventListener('scroll', function () { clearTimeout(st); st = setTimeout(function () { if (!g.classList.contains('flow')) wrap(); upd(); }, 80); }, { passive: true });
      if (pv) pv.onclick = function () { to(-1); }; if (nx) nx.onclick = function () { to(1); };
      if (pb) pb.onclick = function () { off = !off; pb.setAttribute('aria-pressed', off); pb.textContent = off ? 'Avvia' : 'Pausa'; last = 0; };
      ['touchstart', 'touchend', 'wheel'].forEach(function (e) { g.addEventListener(e, function () { hold(5000); }, { passive: true }); });
      if (fine) { g.onmouseenter = function () { hov = true; }; g.onmouseleave = function () { hov = false; last = 0; }; }
      g.onkeydown = function (e) { if (e.key === 'ArrowRight') { e.preventDefault(); to(1); } if (e.key === 'ArrowLeft') { e.preventDefault(); to(-1); } };
      g.addEventListener('focusin', function () { hold(8000); });
      if (!ed && N > 1) { if ('IntersectionObserver' in window) new IntersectionObserver(function (en) { cancelAnimationFrame(raf); last = 0; if (en[0].isIntersecting) raf = requestAnimationFrame(tick); }).observe(sec); else raf = requestAnimationFrame(tick); }
      upd();
      if (!ed && window.HTMLDialogElement) cards.forEach(function (li) {
        var pic = q('.pic', li); if (!pic) return;
        pic.onclick = function () {
          var d = document.createElement('dialog'), im = q('img', li), h3 = q('h3', li), p = q('figcaption p', li); d.className = 'lb';
          d.setAttribute('aria-label', h3 ? h3.textContent : 'Foto');
          d.innerHTML = '<button class="x" type="button" aria-label="Chiudi">×</button><img alt=""><div><h3></h3><p></p></div>';
          q('img', d).src = im.currentSrc || im.src; q('img', d).alt = im.alt; q('h3', d).textContent = h3 ? h3.textContent : ''; q('p', d).textContent = p ? p.textContent : '';
          (document.getElementById('site') || document.body).append(d); off = true;
          q('.x', d).onclick = function () { d.close(); }; d.onclick = function (e) { if (e.target === d) d.close(); }; d.onclose = function () { d.remove(); off = pb ? pb.getAttribute('aria-pressed') === 'true' : false; last = 0; };
          d.showModal();
        };
      });
    });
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
  function memo(k, v) { try { if (v === undefined) return localStorage.getItem(k); localStorage.setItem(k, v); } catch (e) { return null; } }
  // app già installata: non chiedere più di installarla
  var installed = standalone || !!memo('ets-app-ok');
  function gotApp() { installed = true; memo('ets-app-ok', Date.now()); if (ib) ib.hidden = true; var c = document.querySelector('.ip'); if (c) c.remove(); }
  if (standalone) gotApp();
  addEventListener('appinstalled', gotApp);
  if (navigator.getInstalledRelatedApps) navigator.getInstalledRelatedApps().then(function (a) { if (a && a.length) gotApp(); }).catch(function () {});
  addEventListener('beforeinstallprompt', function (e) { e.preventDefault(); ask = e; if (ib && !installed) ib.hidden = false; });
  if (ib && !installed) ib.hidden = false;
  window.etsInstall = function () {
    if (ask) { ask.prompt(); ask.userChoice.then(function (r) { ask = null; if (r && r.outcome === 'accepted') gotApp(); }); return; }
    var d = document.createElement('dialog'); d.className = 'inst-d';
    d.innerHTML = '<h2>Installa l\'app ETS</h2>' + (ios ? '<ol><li>Apri questa pagina con <b>Safari</b>.</li><li>Tocca il pulsante <b>Condividi</b> (il quadrato con la freccia in su).</li><li>Scegli <b>Aggiungi alla schermata Home</b>.</li></ol>' : '<ol><li>Apri il menu del browser (i tre puntini).</li><li>Scegli <b>Installa app</b> oppure <b>Aggiungi a schermata Home</b>.</li></ol>') + '<button type="button">Ho capito</button>';
    (document.getElementById('site') || document.body).append(d); d.querySelector('button').onclick = function () { d.close(); d.remove(); }; d.showModal();
  };
  if (ib) ib.onclick = window.etsInstall;
  var site = document.getElementById('site'), editing = document.body.classList.contains('editing');
  function mem(k, v) { try { if (v === undefined) return localStorage.getItem(k); localStorage.setItem(k, v); } catch (e) { return null; } }
  function card(cls, html) { var d = document.createElement('div'); d.className = cls; d.setAttribute('role', 'dialog'); d.innerHTML = html; site.append(d); return d; }
  // Google Analytics solo con il consenso del visitatore
  var GA = document.body.dataset.ga;
  function loadGA() { if (window.gtag || !GA) return; var s = document.createElement('script'); s.async = true; s.src = 'https://www.googletagmanager.com/gtag/js?id=' + GA; document.head.append(s); window.dataLayer = window.dataLayer || []; window.gtag = function () { dataLayer.push(arguments); }; gtag('js', new Date()); gtag('config', GA, { anonymize_ip: true }); }
  function askCookies(then) {
    var c = card('cc', '<p><b>Statistiche anonime</b></p><p>Con il tuo consenso usiamo Google Analytics per capire quante persone visitano il sito. Nessuna pubblicità. <a href="privacy.php#cookie">Leggi di più</a></p><div class="row2"><button type="button">Rifiuta</button><button type="button" class="ok">Accetta</button></div>');
    c.setAttribute('aria-label', 'Consenso cookie');
    var b = c.querySelectorAll('button'); b[0].onclick = function () { mem('ets-consenso', 'no'); c.remove(); then && then(); }; b[1].onclick = function () { mem('ets-consenso', 'si'); loadGA(); c.remove(); then && then(); };
    b[1].focus({ preventScroll: true });
  }
  var cc = document.querySelector('.cc-open'); if (cc) cc.onclick = function () { askCookies(); };
  // invito a installare l'app
  function invite() {
    if (editing || installed || !(ask || ios || /android/i.test(navigator.userAgent))) return;
    var no = +mem('ets-app-no') || 0; if (Date.now() - no < 14 * 864e5) return;
    var c = card('ip', '<img src="assets/img/icon-192.png" alt=""><b>Installa l\'app ETS</b><p>Contatti, assistenza e WhatsApp a portata di tocco, dalla schermata Home.</p><div class="row2"><button type="button">Non ora</button><button type="button" class="ok">Installa</button></div>');
    c.setAttribute('aria-label', 'Installa l\'app');
    var b = c.querySelectorAll('button'); b[0].onclick = function () { mem('ets-app-no', Date.now()); c.remove(); }; b[1].onclick = function () { c.remove(); if (!ask) mem('ets-app-no', Date.now() + 46 * 864e5); window.etsInstall(); };
  }
  function later() { setTimeout(invite, 9000); }
  if (!editing) {
    if (GA && !mem('ets-consenso')) askCookies(later); else { if (mem('ets-consenso') === 'si') loadGA(); later(); }
  }
})();
