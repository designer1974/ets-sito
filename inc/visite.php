<?php
/* Statistiche visitatori senza cookie: ogni giorno un codice anonimo diverso (IP + browser + data, cifrato). */
const VDIR = DATA . '/visite';

function v_secret(): string {
    $f = DATA . '/segreto.txt';
    if (!is_file($f)) { file_put_contents($f, bin2hex(random_bytes(24))); @chmod($f, 0600); }
    return (string)file_get_contents($f);
}
function v_bot(string $ua): bool {
    return $ua === '' || (bool)preg_match('~bot|crawl|spider|slurp|lighthouse|headless|inspection|preview|python|curl|wget|httpclient|monitor|scan|facebookexternalhit|whatsapp/~i', $ua);
}
function v_device(string $ua): string {
    if (preg_match('~ipad|tablet|kindle|silk|android(?!.*mobile)~i', $ua)) return 'Tablet';
    if (preg_match('~mobi|iphone|ipod|android~i', $ua)) return 'Telefono';
    return 'Computer';
}
function v_source(string $ref): string {
    $h = strtolower((string)parse_url($ref, PHP_URL_HOST));
    if ($h === '' ) return $ref === '' ? 'Diretto' : '';
    $own = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
    if ($h === $own || str_ends_with($h, '.' . $own) || $h === 'etssrls.com' || $h === 'www.etssrls.com') return '';
    foreach (['google' => 'Google', 'bing' => 'Bing', 'duckduckgo' => 'DuckDuckGo', 'yahoo' => 'Yahoo', 'ecosia' => 'Ecosia', 'facebook' => 'Facebook', 'fb.' => 'Facebook', 'instagram' => 'Instagram',
        'chatgpt' => 'ChatGPT', 'openai' => 'ChatGPT', 'perplexity' => 'Perplexity', 'claude.ai' => 'Claude', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'prontopro' => 'ProntoPro', 'paginegialle' => 'Pagine Gialle', 'etssrls.it' => 'etssrls.it'] as $k => $v)
        if (str_contains($h, $k)) return $v;
    return preg_replace('/^www\./', '', $h);
}
function v_path($p): string {
    $p = '/' . ltrim(strtolower((string)parse_url((string)$p, PHP_URL_PATH)), '/');
    return preg_match('~^/[a-z0-9./-]{0,90}$~', $p) ? ($p === '/index.php' ? '/' : $p) : '/';
}
function v_label(string $p): string {
    if ($p === '/') return 'Home';
    $L = pages()[trim($p, '/')] ?? null;
    if ($L) return (string)($L['h1'] ?? $L['menu'] ?? $p);
    return ['/privacy.php' => 'Privacy', '/login.php' => 'Area riservata'][$p] ?? $p;
}

/* legge i giorni [da, a] e passa ogni riga a $fn */
function v_read(int $from, int $to, callable $fn): void {
    for ($d = strtotime(date('Y-m-d', $from)); $d <= $to; $d = strtotime('+1 day', $d)) {
        $f = VDIR . '/' . date('Y-m-d', $d) . '.log';
        if (!is_file($f)) continue;
        $h = fopen($f, 'r');
        while (($l = fgets($h)) !== false) { $e = json_decode($l, true); if (is_array($e) && isset($e['t'])) $fn($e); }
        fclose($h);
    }
}

function v_stats(string $r): array {
    $now = time(); $today = strtotime('today');
    $n = ['oggi' => 0, '7' => 7, '28' => 28, '90' => 90, '365' => 365][$r] ?? 0;
    if ($n === 0) { $a = $today; $b = $now; $pa = $today - 86400; $pb = $now - 86400; }
    else { $a = strtotime('-' . ($n - 1) . ' days', $today); $b = $now; $pa = strtotime("-$n days", $a); $pb = $a - 1; }
    $hourly = $n === 0;
    $slots = []; $lab = [];
    if ($hourly) for ($i = 0; $i < 24; $i++) { $slots[] = 0; $lab[] = sprintf('%02d:00', $i); }
    else for ($d = $a; $d <= $b; $d = strtotime('+1 day', $d)) { $slots[] = 0; $lab[] = date('Y-m-d', $d); }
    $blank = fn() => ['views' => 0, 'vis' => [], 'dur' => 0, 'durn' => 0, 'tel' => 0, 'wa' => 0, 'form' => 0, 'maps' => 0];
    $cur = $blank(); $prev = $blank(); $pages = []; $src = []; $dev = []; $leads = []; $vs = $slots;
    $rt = ['m60' => array_fill(0, 60, 0), 'h48' => array_fill(0, 48, 0), 'v30' => [], 'last' => []];
    v_read(min($pa, $now - 172800), $now, function ($e) use (&$cur, &$prev, &$pages, &$src, &$dev, &$leads, &$vs, &$rt, $a, $b, $pa, $pb, $hourly, $now) {
        $t = (int)$e['t']; $k = $e['k'] ?? '';
        if ($k === 'v') {
            $ago = $now - $t;
            if ($ago < 3600) { $rt['m60'][59 - intdiv($ago, 60)]++; $rt['last'][$e['p']] = ($rt['last'][$e['p']] ?? 0) + 1; }
            if ($ago < 1800) $rt['v30'][$e['v']] = 1;
            if ($ago < 172800) $rt['h48'][47 - intdiv($ago, 3600)]++;
        }
        if ($t >= $a && $t <= $b) $S = &$cur; elseif ($t >= $pa && $t <= $pb) $S = &$prev; else return;
        $day = date('Y-m-d', $t);
        if ($k === 'v') {
            $S['views']++; $S['vis'][$day . $e['v']] = 1;
            if ($t >= $a) {
                $i = $hourly ? (int)date('G', $t) : (int)round((strtotime($day) - strtotime(date('Y-m-d', $a))) / 86400);
                if (isset($vs[$i])) $vs[$i]++;
                $p = $e['p'] ?? '/'; $pages[$p][0] = ($pages[$p][0] ?? 0) + 1; $pages[$p][1][$day . $e['v']] = 1;
                if (($e['r'] ?? '') !== '') $src[$e['r']][$day . $e['v']] = 1;
                $dev[$e['d'] ?? 'Computer'][$day . $e['v']] = 1;
            }
        } elseif ($k === 'd') { $S['dur'] += min(1800, max(0, (int)$e['s'])); $S['durn']++; }
        elseif ($k === 'c' && isset($S[$e['a'] ?? ''])) {
            $S[$e['a']]++;
            if ($t >= $a) $leads[] = ['t' => $t, 'a' => $e['a'], 'p' => v_label($e['p'] ?? '/'), 'd' => $e['d'] ?? '', 'r' => $e['r'] ?? ''];
        }
        unset($S);
    });
    if ($hourly) { $h = (int)date('G', $now) + 1; $vs = array_slice($vs, 0, $h); $lab = array_slice($lab, 0, $h); }
    $fin = function ($S) { $v = count($S['vis']); return ['views' => $S['views'], 'visitors' => $v, 'time' => $S['durn'] ? (int)round($S['dur'] / $S['durn']) : 0, 'ppv' => $v ? round($S['views'] / $v, 1) : 0, 'tel' => $S['tel'], 'wa' => $S['wa'], 'form' => $S['form'], 'maps' => $S['maps']]; };
    $top = function ($m, $lim = 10) { arsort($m); return array_slice(array_map(null, array_keys($m), array_values($m)), 0, $lim); };
    $pg = []; foreach ($pages as $p => $x) $pg[] = [v_label($p), $p, $x[0], count($x[1])]; usort($pg, fn($x, $y) => $y[2] <=> $x[2]);
    $live = read_json('visite/live'); $on = []; foreach ($live as $v => $x) if ($now - $x[0] < 120) $on[] = v_label($x[1]);
    usort($leads, fn($x, $y) => $y['t'] <=> $x['t']);
    arsort($rt['last']); $last = []; foreach (array_slice($rt['last'], 0, 8, true) as $p => $c) $last[] = [v_label($p), $c];
    return ['ok' => true, 'range' => $r, 'hourly' => $hourly, 'now' => date('H:i:s', $now), 'cur' => $fin($cur), 'prev' => $fin($prev), 'labels' => $lab, 'series' => $vs,
        'pages' => array_slice($pg, 0, 15), 'sources' => $top(array_map('count', $src)), 'devices' => $top(array_map('count', $dev)), 'leads' => array_slice($leads, 0, 40),
        'online' => count($on), 'onpages' => array_count_values($on), 'v30' => count($rt['v30']), 'm60' => $rt['m60'], 'h48' => $rt['h48'], 'h48n' => array_sum($rt['h48']), 'last' => $last];
}
