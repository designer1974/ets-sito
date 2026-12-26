<?php
require __DIR__ . '/inc/lib.php';
headers_sec(); header('Cache-Control: no-store'); header('X-Robots-Tag: noindex');
if (!is_admin()) { header('Location: login.php'); exit; }
$host = preg_replace('/^www\./', '', preg_replace('/[^a-z0-9.-]/i', '', $_SERVER['HTTP_HOST'] ?? 'etssrls.com'));
?><!DOCTYPE html>
<html lang="it"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title>Visitatori | ETS Srls</title><link rel="icon" href="/favicon.ico"><meta name="theme-color" content="#13241b">
<style>
@font-face{font-family:Archivo;src:url(assets/fonts/archivo.woff2);font-weight:100 900;font-stretch:62% 125%}@font-face{font-family:Figtree;src:url(assets/fonts/figtree.woff2);font-weight:300 900}
:root{--g:#1b7016;--b:#0b6cb0;--wa:#1aa354;--ink:#16231b;--mu:#5b6b62;--ln:#e2e8e4;--bg:#f3f6f4;--red:#c0392b}
*{box-sizing:border-box}body{margin:0;background:var(--bg);font:400 16px/1.45 Figtree,Arial,sans-serif;color:var(--ink)}
a{color:var(--g)}button{font:inherit;color:inherit;cursor:pointer}:focus-visible{outline:3px solid var(--b);outline-offset:2px}
.top{position:sticky;top:0;z-index:5;display:flex;flex-wrap:wrap;align-items:center;gap:12px 18px;padding:12px clamp(14px,3vw,32px);background:#fff;border-bottom:1px solid var(--ln)}
.top img{height:44px}.top h1{margin:0;font:750 clamp(1.25rem,2.4vw,1.7rem)/1.1 Archivo,Arial,sans-serif;font-stretch:108%;letter-spacing:-.02em}
.on{display:inline-flex;align-items:center;gap:6px;font-weight:600;color:var(--mu)}.dot{width:10px;height:10px;border-radius:50%;background:#b9c4bd}.dot.live{background:#22b14c;box-shadow:0 0 0 0 #22b14c88;animation:pl 2s infinite}
@keyframes pl{70%{box-shadow:0 0 0 8px #22b14c00}100%{box-shadow:0 0 0 0 #22b14c00}}
.tabs{display:flex;gap:4px;margin-left:auto;padding:4px;background:var(--bg);border-radius:10px;overflow-x:auto}.tabs button{border:0;background:none;padding:8px 13px;border-radius:7px;font-weight:600;white-space:nowrap}.tabs button[aria-pressed=true]{background:#fff;box-shadow:0 1px 4px #13241b26}
.upd{font-size:.9rem;color:var(--mu)}.nav{display:flex;gap:14px;font-weight:600;font-size:.95rem}
main{padding:20px clamp(14px,3vw,32px) 60px;display:grid;gap:18px;max-width:1500px;margin:auto}
.card{background:#fff;border:1px solid var(--ln);border-radius:14px;padding:20px}.card h2{margin:0 0 14px;font:700 1.12rem/1.2 Archivo,Arial,sans-serif;letter-spacing:-.01em}
.leads{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.ld{position:relative;padding:18px 18px 16px;border-radius:14px;color:#fff;overflow:hidden}.ld b{display:block;font:800 2.4rem/1 Archivo,Arial,sans-serif}.ld span{font-weight:600}.ld small{display:block;margin-top:6px;opacity:.9}
.ld svg{position:absolute;right:14px;top:14px;width:34px;height:34px;opacity:.35;fill:currentColor}
.ld.tel{background:linear-gradient(135deg,#0b6cb0,#0a4f82)}.ld.wa{background:linear-gradient(135deg,#1aa354,#127a3d)}.ld.form{background:linear-gradient(135deg,#e7a400,#c27a00)}.ld.maps{background:linear-gradient(135deg,#5b6b62,#3c4a42)}
.grid{display:grid;grid-template-columns:minmax(0,1fr) 360px;gap:18px;align-items:start}
.kpis{display:grid;grid-template-columns:repeat(5,1fr);border-bottom:1px solid var(--ln);margin:-20px -20px 14px}
.kpi{padding:16px 18px;border:0;border-bottom:3px solid transparent;background:none;text-align:left}.kpi.sel{border-bottom-color:var(--b)}.kpi span{display:block;font-size:.92rem;color:var(--mu)}.kpi b{display:block;margin:4px 0 2px;font:800 1.75rem/1.1 Archivo,Arial,sans-serif}
.dl{font-size:.88rem;font-weight:600}.up{color:var(--g)}.dn{color:var(--red)}.eq{color:var(--mu)}
.chart{position:relative;height:280px}.chart svg{width:100%;height:100%;overflow:visible}.tip{position:absolute;pointer-events:none;padding:8px 11px;background:#fff;border:1px solid var(--ln);border-radius:8px;box-shadow:0 4px 16px #13241b26;font-size:.9rem;white-space:nowrap;transform:translate(-50%,-110%)}
.rt b.big{display:block;font:800 2.6rem/1 Archivo,Arial,sans-serif}.rt p{margin:4px 0 12px;color:var(--mu)}.rt .ax{display:flex;justify-content:space-between;font-size:.8rem;color:var(--mu);margin:4px 0 18px}
.bars{display:flex;align-items:flex-end;gap:2px;height:70px;border-bottom:1px dashed #b9c4bd}.bars i{flex:1;background:var(--b);border-radius:2px 2px 0 0;min-height:0}
.three{display:grid;grid-template-columns:1.4fr 1fr 1fr;gap:18px;align-items:start}
.tbl{width:100%;border-collapse:collapse;font-size:.95rem}.tbl th{text-align:left;font-size:.82rem;color:var(--mu);font-weight:600;padding:0 6px 8px}.tbl td{padding:8px 6px;border-top:1px solid var(--ln);vertical-align:top}.tbl td.n{text-align:right;font-weight:700;white-space:nowrap}.tbl small{display:block;color:var(--mu)}
.row{position:relative;display:flex;justify-content:space-between;gap:10px;padding:8px 10px;margin-bottom:6px;border-radius:7px;overflow:hidden}.row i{position:absolute;inset:0 auto 0 0;background:#e3f0e2;z-index:0}.row span,.row b{position:relative}
.lead-l li{display:grid;grid-template-columns:38px 1fr auto;gap:10px;align-items:center;padding:10px 0;border-top:1px solid var(--ln)}.lead-l ul{list-style:none;margin:0;padding:0}.ic{width:38px;height:38px;border-radius:50%;display:grid;place-items:center;color:#fff}.ic svg{width:20px;height:20px;fill:currentColor}
.ic.tel{background:var(--b)}.ic.wa{background:var(--wa)}.ic.form{background:#e7a400}.ic.maps{background:#5b6b62}.lead-l small{display:block;color:var(--mu)}.lead-l time{font-size:.88rem;color:var(--mu);text-align:right}
.empty{color:var(--mu);margin:0}.note{font-size:.88rem;color:var(--mu);margin:12px 0 0}
@media(max-width:1100px){.grid,.three{grid-template-columns:1fr}.kpis{grid-template-columns:repeat(3,1fr)}}
@media(max-width:700px){.leads{grid-template-columns:1fr 1fr}.kpis{grid-template-columns:1fr 1fr}.tabs{margin-left:0;width:100%}.ld b{font-size:2rem}.chart{height:220px}.nav{width:100%}}
</style></head><body>
<header class="top"><a href="./"><img src="assets/img/logo.webp" alt="ETS Srls, vai al sito"></a><h1>Visitatori di <?= h($host) ?></h1><span class="on"><i class="dot" id="dot"></i><b id="onn">0</b> adesso</span>
<div class="tabs" role="group" aria-label="Periodo"><button data-r="oggi" aria-pressed="true">Oggi</button><button data-r="7">7 giorni</button><button data-r="28">28 giorni</button><button data-r="90">90 giorni</button><button data-r="365">1 anno</button></div>
<span class="upd" id="upd" role="status"></span></header>
<main>
<section class="card" aria-labelledby="h-on"><h2 id="h-on"><i class="dot" id="dot2" style="display:inline-block;margin-right:6px"></i>Online adesso <span id="onn2">0</span></h2><p class="empty" id="onl">Nessuno sul sito in questo momento.</p></section>
<section aria-label="Contatti dal sito" class="leads">
<div class="ld tel"><svg viewBox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg><b id="c-tel">0</b><span>Chiamate</span><small id="d-tel"></small></div>
<div class="ld wa"><svg viewBox="0 0 32 32"><path d="M16 3a13 13 0 0 0-11.2 19.600L3 29l6.600-1.700A13 13 0 1 0 16 3z"/></svg><b id="c-wa">0</b><span>WhatsApp</span><small id="d-wa"></small></div>
<div class="ld form"><svg viewBox="0 0 24 24"><path d="M3 5h18v14H3zM3 6l9 7 9-7" stroke="currentColor" stroke-width="2" fill="none"/></svg><b id="c-form">0</b><span>Richieste dal modulo</span><small id="d-form"></small></div>
<div class="ld maps"><svg viewBox="0 0 24 24"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7zm0 9.500A2.500 2.500 0 1 1 12 6.500a2.500 2.500 0 0 1 0 5z"/></svg><b id="c-maps">0</b><span>Indicazioni stradali</span><small id="d-maps"></small></div>
</section>
<div class="grid">
<section class="card"><div class="kpis" id="kpis"></div><div class="chart" id="chart"></div></section>
<section class="card rt"><h2 style="display:flex;justify-content:space-between">Tempo reale <span class="on" style="font-size:.9rem"><i class="dot live"></i>ogni 20 s</span></h2>
<b class="big" id="v30">0</b><p>visitatori negli ultimi 30 minuti</p><div class="bars" id="m60"></div><div class="ax"><span>60 min fa</span><span>adesso</span></div>
<b class="big" id="h48n">0</b><p>visualizzazioni nelle ultime 48 ore</p><div class="bars" id="h48"></div><div class="ax"><span>48 ore fa</span><span>adesso</span></div>
<h2 style="font-size:1rem;margin-top:6px">Pagine aperte nell'ultima ora</h2><div id="last"></div></section>
</div>
<div class="three">
<section class="card lead-l"><h2>Ultimi contatti</h2><ul id="ll"></ul><p class="note">Ogni riga è una persona che ha toccato Chiama, WhatsApp o Indicazioni, oppure ha inviato il modulo. I messaggi del modulo li leggi in Modifica il sito → Altro.</p></section>
<section class="card"><h2>Da dove arrivano</h2><div id="src"></div><h2 style="margin-top:22px">Dispositivi</h2><div id="dev"></div></section>
<section class="card"><h2>Pagine più viste</h2><table class="tbl"><thead><tr><th>Pagina</th><th style="text-align:right">Viste</th><th style="text-align:right">Visitatori</th></tr></thead><tbody id="pg"></tbody></table></section>
</div>
<p class="note">Statistiche anonime, senza cookie: nessun banner da accettare. Le tue visite da amministratore non vengono contate. <a href="./?modifica">← Modifica il sito</a> · <a href="./">Vedi il sito</a> · <a href="https://search.google.com/search-console?resource_id=sc-domain:<?= h($host) ?>" target="_blank" rel="noopener">Search Console</a></p>
</main>
<script>
(function () {
  var CS = <?= json_encode(csrf()) ?>, R = 'oggi', D = null, M = 'views', busy = 0;
  var IC = { tel: '<path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/>', wa: '<path d="M12 2.500a9.500 9.500 0 0 0-8.200 14.300L2.500 21.500l4.800-1.300A9.500 9.500 0 1 0 12 2.500z"/>', form: '<path d="M3 5h18v14H3z"/>', maps: '<path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7z"/>' };
  var NM = { tel: 'Ha toccato Chiama', wa: 'Ha aperto WhatsApp', form: 'Ha inviato il modulo', maps: 'Ha aperto le indicazioni' };
  function $(i) { return document.getElementById(i); }
  function esc(s) { var d = document.createElement('i'); d.textContent = s == null ? '' : s; return d.innerHTML; }
  function fmtT(s) { return s < 60 ? s + ' s' : Math.floor(s / 60) + ' min ' + (s % 60 ? s % 60 + ' s' : ''); }
  function delta(a, b) { if (!b && !a) return '<span class="dl eq">—</span>'; if (!b) return '<span class="dl up">▲ nuovo</span>'; var p = Math.round((a - b) / b * 100); return '<span class="dl ' + (p > 0 ? 'up">▲ +' : p < 0 ? 'dn">▼ ' : 'eq">') + p + '% vs prima</span>'; }
  function load() {
    if (busy) return; busy = 1;
    fetch('api.php?a=stats', { method: 'POST', headers: { 'X-CSRF': CS, 'Content-Type': 'application/json' }, body: JSON.stringify({ r: R }) })
      .then(function (r) { if (r.status === 401) { location.href = 'login.php'; throw 0; } return r.json(); })
      .then(function (d) { D = d; draw(); $('upd').textContent = 'aggiornato ' + d.now; })
      .catch(function (e) { if (e) $('upd').textContent = 'Connessione assente, riprovo…'; }).then(function () { busy = 0; });
  }
  function draw() {
    var d = D, c = d.cur, p = d.prev;
    ['onn', 'onn2'].forEach(function (i) { $(i).textContent = d.online; }); ['dot', 'dot2'].forEach(function (i) { $(i).classList.toggle('live', d.online > 0); });
    var op = Object.keys(d.onpages); $('onl').innerHTML = op.length ? op.map(function (k) { return '<span class="row" style="display:inline-flex;margin-right:8px"><i style="width:100%"></i><span>' + esc(k) + '</span>&nbsp;<b>' + d.onpages[k] + '</b></span>'; }).join('') : 'Nessuno sul sito in questo momento.';
    ['tel', 'wa', 'form', 'maps'].forEach(function (k) { $('c-' + k).textContent = c[k]; $('d-' + k).innerHTML = (p[k] || c[k]) ? (c[k] - p[k] >= 0 ? '+' : '') + (c[k] - p[k]) + ' rispetto a prima' : 'periodo precedente: 0'; });
    var K = [['views', 'Visualizzazioni', c.views, p.views], ['visitors', 'Visitatori', c.visitors, p.visitors], ['time', 'Tempo medio sulla pagina', c.time, p.time, fmtT], ['ppv', 'Pagine per visitatore', c.ppv, p.ppv], ['contacts', 'Contatti totali', c.tel + c.wa + c.form, p.tel + p.wa + p.form]];
    $('kpis').innerHTML = K.map(function (k) { return '<button class="kpi' + (k[0] === M ? ' sel' : '') + '" data-m="' + k[0] + '"' + (k[0] === 'views' ? '' : ' disabled style="cursor:default"') + '><span>' + k[1] + '</span><b>' + (k[4] ? k[4](k[2]) : String(k[2]).replace('.', ',')) + '</b>' + delta(k[2], k[3]) + '</button>'; }).join('');
    chart(); bars('m60', d.m60); bars('h48', d.h48); $('v30').textContent = d.v30; $('h48n').textContent = d.h48n;
    $('last').innerHTML = d.last.length ? d.last.map(function (x) { return '<div class="row"><span>' + esc(x[0]) + '</span><b>' + x[1] + '</b></div>'; }).join('') : '<p class="empty">Nessun dato in questo periodo.</p>';
    $('ll').innerHTML = d.leads.length ? d.leads.map(function (l) { var t = new Date(l.t * 1000); return '<li><span class="ic ' + l.a + '"><svg viewBox="0 0 24 24">' + IC[l.a] + '</svg></span><span><b>' + NM[l.a] + '</b><small>' + esc(l.p) + ' · ' + esc(l.d) + (l.r ? ' · da ' + esc(l.r) : '') + '</small></span><time>' + t.toLocaleDateString('it-IT', { day: '2-digit', month: 'short' }) + '<br>' + t.toLocaleTimeString('it-IT', { hour: '2-digit', minute: '2-digit' }) + '</time></li>'; }).join('') : '<li style="display:block"><p class="empty">Ancora nessun contatto in questo periodo.</p></li>';
    list('src', d.sources); list('dev', d.devices);
    $('pg').innerHTML = d.pages.length ? d.pages.map(function (x) { return '<tr><td>' + esc(x[0]) + '<small>' + esc(x[1]) + '</small></td><td class="n">' + x[2] + '</td><td class="n">' + x[3] + '</td></tr>'; }).join('') : '<tr><td colspan="3" class="empty">Nessun dato in questo periodo.</td></tr>';
  }
  function list(id, a) { var mx = Math.max.apply(0, a.map(function (x) { return x[1]; }).concat(1)); $(id).innerHTML = a.length ? a.map(function (x) { return '<div class="row"><i style="width:' + (x[1] / mx * 100) + '%"></i><span>' + esc(x[0]) + '</span><b>' + x[1] + '</b></div>'; }).join('') : '<p class="empty">Nessun dato in questo periodo.</p>'; }
  function bars(id, a) { var mx = Math.max.apply(0, a.concat(1)); $(id).innerHTML = a.map(function (v) { return '<i style="height:' + (v / mx * 100) + '%"></i>'; }).join(''); }
  function chart() {
    var el = $('chart'), s = D.series, L = D.labels, W = el.clientWidth || 600, H = el.clientHeight || 260, pl = 34, pb = 26, pt = 10;
    var mx = Math.max(4, Math.max.apply(0, s)); mx = Math.ceil(mx / 4) * 4;
    var x = function (i) { return pl + (s.length < 2 ? 0 : i * (W - pl - 8) / (s.length - 1)); }, y = function (v) { return pt + (H - pt - pb) * (1 - v / mx); };
    var g = '', i; for (i = 0; i <= 4; i++) { var v = mx / 4 * i; g += '<line x1="' + pl + '" x2="' + W + '" y1="' + y(v) + '" y2="' + y(v) + '" stroke="#e2e8e4"/><text x="' + (pl - 8) + '" y="' + (y(v) + 4) + '" text-anchor="end" font-size="12" fill="#5b6b62">' + v + '</text>'; }
    var step = Math.ceil(s.length / (W < 500 ? 4 : 7)), lb = function (i) { return D.hourly ? L[i].slice(0, 5) : new Date(L[i] + 'T12:00').toLocaleDateString('it-IT', { day: 'numeric', month: 'short' }); };
    for (i = 0; i < s.length; i += step) g += '<text x="' + x(i) + '" y="' + (H - 6) + '" text-anchor="middle" font-size="12" fill="#5b6b62">' + lb(i) + '</text>';
    var pts = s.map(function (v, i) { return x(i) + ',' + y(v); }).join(' ');
    g += '<polygon points="' + x(0) + ',' + y(0) + ' ' + pts + ' ' + x(s.length - 1) + ',' + y(0) + '" fill="#0b6cb01f"/><polyline points="' + pts + '" fill="none" stroke="#0b6cb0" stroke-width="2.5" stroke-linejoin="round"/>';
    if (s.length <= 92) g += s.map(function (v, i) { return '<circle cx="' + x(i) + '" cy="' + y(v) + '" r="3" fill="#0b6cb0"/>'; }).join('');
    g += '<line id="cur" y1="' + pt + '" y2="' + y(0) + '" stroke="#5b6b62" stroke-dasharray="3 3" visibility="hidden"/>';
    el.innerHTML = '<svg viewBox="0 0 ' + W + ' ' + H + '" role="img" aria-label="Grafico delle visualizzazioni">' + g + '</svg><div class="tip" hidden></div>';
    var tip = el.querySelector('.tip'), cur = el.querySelector('#cur');
    el.onpointermove = function (e) { var r = el.getBoundingClientRect(), k = Math.max(0, Math.min(s.length - 1, Math.round((e.clientX - r.left - pl) / ((W - pl - 8) / Math.max(1, s.length - 1))))); tip.hidden = false; tip.style.left = x(k) + 'px'; tip.style.top = y(s[k]) + 'px'; tip.innerHTML = (D.hourly ? 'Oggi, ' + L[k].replace(/^0/, '') : lb(k)) + '<br><b>' + s[k] + '</b> visualizzazioni'; cur.setAttribute('x1', x(k)); cur.setAttribute('x2', x(k)); cur.setAttribute('visibility', 'visible'); };
    el.onpointerleave = function () { tip.hidden = true; cur.setAttribute('visibility', 'hidden'); };
  }
  document.querySelector('.tabs').onclick = function (e) { var b = e.target.closest('[data-r]'); if (!b) return; R = b.dataset.r; [].forEach.call(this.children, function (x) { x.setAttribute('aria-pressed', x === b); }); load(); };
  addEventListener('resize', function () { if (D) chart(); });
  load(); setInterval(function () { if (!document.hidden) load(); }, 20000);
})();
</script>
</body></html>
