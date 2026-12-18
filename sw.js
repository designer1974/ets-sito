/* App ETS: tiene in memoria foto, caratteri e stili. Le pagine arrivano sempre fresche dal server. */
const C = 'ets-v2';
self.addEventListener('install', e => self.skipWaiting());
self.addEventListener('activate', e => e.waitUntil(caches.keys().then(k => Promise.all(k.filter(x => x !== C).map(x => caches.delete(x)))).then(() => self.clients.claim())));
self.addEventListener('fetch', e => {
  const u = new URL(e.request.url);
  if (e.request.method !== 'GET' || u.origin !== location.origin) return;
  if (/\/assets\/(fonts|img)\//.test(u.pathname) && !/\.(mp4|webm)$/.test(u.pathname)) {
    e.respondWith(caches.open(C).then(c => c.match(e.request).then(r => r || fetch(e.request).then(n => { if (n.ok) c.put(e.request, n.clone()); return n; }))));
  } else if (e.request.mode === 'navigate') {
    e.respondWith(fetch(e.request).catch(() => new Response('<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>ETS Srls</title><body style="font:18px/1.5 system-ui;padding:40px 24px;color:#1e2c3f"><h1>Sei offline</h1><p>Controlla la connessione e riprova. Per urgenze chiama il 347 420 9231.</p>', {headers: {'Content-Type': 'text/html; charset=utf-8'}})));
  }
});
