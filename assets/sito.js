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
        if (vid && vid.dataset.videos) {
      var L = JSON.parse(vid.dataset.videos), vi = 0, nx = document.createElement('video'); nx.preload = 'auto'; nx.muted = true;
      vid.onended = function () { vi = (vi + 1) % L.length; vid.src = L[vi]; if (!stop) vid.play().catch(function () {}); nx.src = L[(vi + 1) % L.length]; };
      nx.src = L[1];
    }
    D.forEach(function (x, i) { i === n ? x.setAttribute('aria-current', 'true') : x.removeAttribute('aria-current'); });
      });
      cur = n;
    }
    function run() { clearInterval(timer); if (S.length > 1 && !stop) timer = setInterval(function () { if (!document.hidden) go((cur + 1) % S.length); }, hero.dataset.seconds * 1000); }
    function set(x) { stop = x; p.setAttribute('aria-pressed', x); p.setAttribute('aria-label', x ? 'Avvia lo sfondo in movimento' : 'Ferma lo sfondo in movimento'); if (vid) x ? vid.pause() : vid.play().catch(function () {}); run(); }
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
})();
