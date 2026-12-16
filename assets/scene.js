/* Scena: alba sui colli con un campo di pannelli solari. draw(ctx,w,h,t) con t da 0 a 1, ciclo continuo. */
(function () {
  var TAU = Math.PI * 2;
  function mix(a, b, k) { return a + (b - a) * k; }
  function ridge(x, seed, rough) {
    return Math.sin(x * 2.1 + seed) * .5 + Math.sin(x * 4.7 + seed * 2.3) * .24 + Math.sin(x * 11 + seed * 5) * .07 * rough;
  }
  function draw(c, w, h, t) {
    var hz = h * .56, breathe = (1 - Math.cos(t * TAU)) / 2;
    var sx = w * (.68 + .02 * Math.sin(t * TAU)), sy = hz - h * (.10 + .05 * breathe), m = Math.max(w, h);
    var g = c.createLinearGradient(0, 0, 0, hz);
    g.addColorStop(0, '#0b4f8f'); g.addColorStop(.42, '#4ba6d3'); g.addColorStop(.78, '#ffe08a'); g.addColorStop(1, '#fff3bf');
    c.fillStyle = g; c.fillRect(0, 0, w, h);
    g = c.createRadialGradient(sx, sy, 0, sx, sy, m * .55);
    g.addColorStop(0, 'rgba(255,250,214,1)'); g.addColorStop(.06, 'rgba(255,240,150,.95)'); g.addColorStop(.2, 'rgba(255,228,110,.42)'); g.addColorStop(1, 'rgba(255,228,110,0)');
    c.fillStyle = g; c.fillRect(0, 0, w, hz + h * .1);
    // nuvole sottili
    for (var k = 0; k < 7; k++) {
      var cx = ((k * .173 + .05) % 1) * w + Math.sin(t * TAU + k) * w * .012, cy = h * (.08 + ((k * .29) % 1) * .27), cw = w * (.16 + (k % 3) * .06), ch = h * .016;
      c.save(); c.translate(cx, cy); c.scale(1, ch / cw);
      g = c.createRadialGradient(0, 0, 0, 0, 0, cw); g.addColorStop(0, 'rgba(255,255,255,.5)'); g.addColorStop(1, 'rgba(255,255,255,0)');
      c.fillStyle = g; c.beginPath(); c.arc(0, 0, cw, 0, TAU); c.fill(); c.restore();
    }
    // colli
    [['#9cc4c9', .085, 1.2, .030], ['#6aa48f', .050, 4.1, .034], ['#37803f', .012, 7.7, .030]].forEach(function (r, i) {
      c.beginPath(); c.moveTo(0, h);
      for (var x = 0; x <= w + 6; x += 6) c.lineTo(x, hz - h * r[1] - ridge(x / m * 3.2, r[2], i) * h * r[3]);
      c.lineTo(w, h); c.closePath(); c.fillStyle = r[0]; c.fill();
      g = c.createLinearGradient(0, hz - h * .12, 0, hz + h * .03); g.addColorStop(0, 'rgba(255,244,196,0)'); g.addColorStop(1, 'rgba(255,244,196,' + (.34 - i * .1) + ')');
      c.fillStyle = g; c.fill();
    });
    // cipressi
    c.fillStyle = '#1c5a2b';
    for (k = 0; k < 13; k++) {
      var tx = ((k * .0817 + (k % 4) * .031) % .98 + .01) * w, th = h * (.030 + (k * 7 % 5) * .006), ty = hz - h * .012 - ridge(tx / m * 3.2, 7.7, 2) * h * .03 + 2;
      c.beginPath(); c.moveTo(tx, ty - th); c.quadraticCurveTo(tx + th * .17, ty - th * .3, tx + th * .1, ty); c.lineTo(tx - th * .1, ty); c.quadraticCurveTo(tx - th * .17, ty - th * .3, tx, ty - th); c.fill();
    }
    // prato
    g = c.createLinearGradient(0, hz, 0, h); g.addColorStop(0, '#5c9a3a'); g.addColorStop(.35, '#2f7a2a'); g.addColorStop(1, '#0f4416');
    c.fillStyle = g; c.beginPath(); c.moveTo(0, h);
    for (x = 0; x <= w + 8; x += 8) c.lineTo(x, hz + h * .012 + Math.sin(x / m * 5) * h * .004);
    c.lineTo(w, h); c.closePath(); c.fill();
    // file di pannelli in prospettiva
    var rows = 8, vx = w * .5, f = h * .30;
    function P(X, Y, Z) { return [vx + X * f / Z, hz + (1.55 - Y) * f / Z]; }
    for (var r = rows - 1; r >= 0; r--) {
      var z0 = .98 + r * .82, z1 = z0 + .44, half = Math.ceil((w / 2) / f * z1 / .62) + 1, pw = .62, off = (r % 2) * .2;
      var a = P(-99, 0, z0), b = P(99, 0, z0 + .1);
      c.fillStyle = 'rgba(4,28,10,.42)'; c.fillRect(0, b[1] - 1, w, Math.max(2, a[1] - b[1] + h * .012));
      for (var i = -half; i <= half; i++) {
        var X0 = i * pw + off, X1 = X0 + pw * .97;
        if (((i + 200) % 9) === 0) continue; // corridoio
        var q = [P(X0, .16, z0), P(X1, .16, z0), P(X1, .56, z1), P(X0, .56, z1)];
        if (q[1][0] < -40 || q[0][0] > w + 40) continue;
        var midx = (q[0][0] + q[1][0]) / 2;
        // gambe
        c.strokeStyle = '#c9d3da'; c.lineWidth = Math.max(1, f / z0 * .018);
        var l0 = P(X0 + pw * .5, .2, z0 + .05), l1 = P(X0 + pw * .5, 0, z0 + .05);
        c.beginPath(); c.moveTo(l0[0], l0[1]); c.lineTo(l1[0], l1[1]); c.stroke();
        // riflesso del sole: fascia che scorre con il ciclo
        var d = (midx - sx) / w, near = Math.exp(-d * d * 14), sweep = .5 + .5 * Math.cos((midx / w - t) * TAU + r * .5), lit = Math.min(1, near * .55 + Math.pow(sweep, 6) * .5);
        g = c.createLinearGradient(0, q[2][1], 0, q[0][1]);
        g.addColorStop(0, 'rgb(' + [mix(30, 255, lit) | 0, mix(92, 232, lit) | 0, mix(158, 150, lit) | 0] + ')');
        g.addColorStop(.55, 'rgb(' + [mix(12, 90, lit) | 0, mix(52, 140, lit) | 0, mix(112, 176, lit) | 0] + ')');
        g.addColorStop(1, '#071a4a');
        c.fillStyle = g; c.beginPath(); c.moveTo(q[0][0], q[0][1]); for (k = 1; k < 4; k++) c.lineTo(q[k][0], q[k][1]); c.closePath(); c.fill();
        // celle
        c.strokeStyle = 'rgba(214,236,250,' + (.34 - r * .025) + ')'; c.lineWidth = Math.max(.5, f / z0 * .0045); c.beginPath();
        var n = r < 3 ? 6 : 3, v = r < 3 ? 5 : 2;
        for (k = 1; k < n; k++) { var e = k / n; c.moveTo(mix(q[0][0], q[1][0], e), q[0][1]); c.lineTo(mix(q[3][0], q[2][0], e), q[2][1]); }
        for (k = 1; k < v; k++) { e = k / v; c.moveTo(mix(q[0][0], q[3][0], e), mix(q[0][1], q[3][1], e)); c.lineTo(mix(q[1][0], q[2][0], e), mix(q[1][1], q[2][1], e)); }
        c.stroke();
        c.strokeStyle = 'rgba(236,244,248,.9)'; c.lineWidth = Math.max(.8, f / z0 * .011); c.beginPath(); c.moveTo(q[0][0], q[0][1]); for (k = 1; k < 4; k++) c.lineTo(q[k][0], q[k][1]); c.closePath(); c.stroke();
      }
    }
    // erba in primo piano
    for (k = 0; k < w / 5; k++) {
      var gx = k * 5 + (k * 37 % 7), gh = h * (.022 + (k * 53 % 17) / 17 * .045), sway = Math.sin(t * TAU + gx * .012) * gh * .16;
      c.strokeStyle = k % 3 ? '#0d4a19' : '#2d7d2c'; c.lineWidth = 2; c.beginPath(); c.moveTo(gx, h); c.quadraticCurveTo(gx, h - gh * .6, gx + sway + (k % 5 - 2) * 2, h - gh); c.stroke();
    }
  }
  window.SolarScene = {
    draw: draw,
    play: function (cv) {
      var c = cv.getContext('2d'), still = matchMedia('(prefers-reduced-motion: reduce)').matches, last = 0;
      function size() { var d = Math.min(devicePixelRatio || 1, 1.5); cv.width = innerWidth * d; cv.height = innerHeight * d; draw(c, cv.width, cv.height, .2); }
      size(); addEventListener('resize', size);
      if (!still) (function loop(n) { if (n - last > 40) { last = n; draw(c, cv.width, cv.height, (n / 16000) % 1); } requestAnimationFrame(loop); })(0);
    }
  };
})();
