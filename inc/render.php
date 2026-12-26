<?php
/* Disegna la pagina a partire dai contenuti. In modalità $E (editor) aggiunge i riferimenti per modificare ogni elemento. */
declare(strict_types=1);

final class Page {
    private bool $sub = false;
    public function __construct(private array $S, private bool $E) {}
    private function fix(string $u): string { return $this->sub && str_starts_with($u, '#') ? '/' . $u : $u; }

    private function style($v): string {
        if (!is_array($v) || empty($v['s']) || !is_array($v['s'])) return '';
        $s = $v['s']; $o = '';
        if (isset($s['size'])) $o .= 'font-size:calc(1em*' . max(50, min(220, (int)$s['size'])) / 100 . ');--fs:' . max(50, min(220, (int)$s['size'])) / 100 . ';';
        if ($c = col($s['color'] ?? '')) $o .= "color:$c;";
        if (isset(FONTS[$s['font'] ?? ''])) $o .= 'font-family:' . FONTS[$s['font']] . ';';
        if (in_array($s['align'] ?? '', ['left', 'center', 'right'], true)) $o .= "text-align:{$s['align']};";
        if (isset($s['bold'])) $o .= 'font-weight:' . ($s['bold'] ? 750 : 400) . ';';
        if (!empty($s['italic'])) $o .= 'font-style:italic;';
        return $o;
    }
    /* testo modificabile */
    private function t(string $tag, $v, string $path, string $cls = ''): string {
        $x = tv($v); $st = $this->style($v);
        if ($x === '' && !$this->E) return '';
        $in = $st ? '<span class="fx" style="' . h($st) . '">' . nl2br(h($x), false) . '</span>' : nl2br(h($x), false);
        // l'allineamento vale sul blocco, il resto sul testo
        $al = is_array($v) && in_array($v['s']['align'] ?? '', ['left', 'center', 'right'], true) ? ' style="text-align:' . $v['s']['align'] . '"' : '';
        return "<$tag" . ($cls ? " class=\"$cls\"" : '') . $al . ($this->E ? ' data-e="' . h($path) . '"' : '') . ">$in</$tag>";
    }
    private function link(array $l, string $path, string $cls): string {
        $u = $this->fix(href($l['href'] ?? '#')); $x = str_starts_with($u, 'http') ? ' target="_blank" rel="noopener"' : '';
        if (tv($l['text'] ?? '') === '' && !$this->E) return '';
        return '<a class="' . $cls . '" href="' . h($u) . "\"$x" . ($this->E ? ' data-l="' . h($path) . '"' : '') . '>' . $this->t('span', $l['text'] ?? '', "$path.text") . '</a>';
    }
    private function pic($v, string $path, string $alt, string $cls = ''): string {
        $u = img($v); if (!$u && !$this->E) return '';
        $d = $u ? @getimagesize(ROOT . '/' . $u) : false;
        $wh = $d ? " width=\"{$d[0]}\" height=\"{$d[1]}\"" : '';
        $im = $u ? '<img src="' . h($u) . '" alt="' . h($alt) . "\"$wh loading=\"lazy\" decoding=\"async\">" : '<span class="nopic">Tocca per aggiungere una foto</span>';
        return '<div class="pic ' . $cls . '"' . ($this->E ? ' data-img="' . h($path) . '"' : '') . ">$im</div>";
    }
    private function list(string $path): string { return $this->E ? ' data-list="' . h($path) . '"' : ''; }
    private function it(int $k): string { return $this->E ? " data-i=\"$k\"" : ''; }

    public function vars(): string {
        $t = $this->S['theme'] ?? [];
        $p = col($t['primary'] ?? '', '#1b7016'); $a = col($t['accent'] ?? '', '#ffe500'); $d = col($t['dark'] ?? '', '#13241b');
        return "--p:$p;--p-ink:" . ink($p) . ";--a:$a;--a-ink:" . ink($a) . ";--d:$d;--soft:" . col($t['soft'] ?? '', '#edf4f8')
            . ';--fh:' . (FONTS[$t['head'] ?? ''] ?? FONTS['archivo']) . ';--fb:' . (FONTS[$t['body'] ?? ''] ?? FONTS['figtree'])
            . ';--k:' . max(80, min(130, (int)($t['size'] ?? 100))) / 100;
    }
    public function html(): string { return $this->header() . '<main id="main">' . $this->hero() . $this->sections() . '</main>' . $this->footer(); }

    private function header(): string {
        $H = $this->S['header']; $n = '';
        foreach (array_values($H['links'] ?? []) as $k => $l) $n .= '<li' . $this->it($k) . '>' . $this->link($l, "header.links.$k", 'nl') . '</li>';
        return '<header class="top"><a class="brand" href="/" aria-label="ETS Srls, inizio pagina">' . $this->pic($H['logo'] ?? '', 'header.logo', 'ETS Srls', 'logo') . '</a>'
            . '<button class="burger" type="button" aria-expanded="false" aria-controls="menu"><span class="bars" aria-hidden="true"></span><span class="bt">Menu</span></button>'
            . '<nav id="menu" aria-label="Menu principale"><ul' . $this->list('header.links') . ">$n</ul>" . $this->link($H['cta'] ?? [], 'header.cta', 'btn solid') . '</nav></header>';
    }
    private function hero(): string {
        $H = $this->S['hero']; $m = $H['mode'] ?? 'photo'; $bg = '';
        $sl = array_values(array_filter(array_map('img', $H['slides'] ?? [])));
        $vl = array_values(array_filter(array_map('img', is_array($H['videos'] ?? null) && $H['videos'] ? $H['videos'] : [$H['video'] ?? ''])));
        if ($m === 'video' && $vl) {
            $bg = '<video autoplay muted playsinline preload="auto"' . (count($vl) > 1 ? ' data-videos="' . h(json_encode($vl)) . '"' : ' loop') . ' poster="' . h(is_file(ROOT . '/' . ($pw = preg_replace('/\.\w+$/', '.webp', $vl[0]))) ? $pw : img($H['poster'] ?? '')) . '" src="' . h($vl[0]) . '"></video>';
        } elseif ($m === 'slider' && $sl) {
            foreach ($sl as $k => $u) $bg .= '<img class="slide' . ($k ? '' : ' on') . '" ' . ($k && !$this->E ? 'data-src' : 'src') . '="' . h($u) . '" alt=""' . ($k ? '' : ' fetchpriority="high"') . '>';
        } elseif ($u = img($H['photo'] ?? '')) $bg = '<img class="slide on" src="' . h($u) . '" alt="" fetchpriority="high">';
        $sh = max(0, min(90, (int)($H['shade'] ?? 50))) / 100; $n = count($sl);
        $dots = '';
        if ($m === 'slider' && $n > 1) { for ($k = 0; $k < $n; $k++) $dots .= '<button type="button" aria-label="Foto ' . ($k + 1) . " di $n\"" . ($k ? '' : ' aria-current="true"') . '></button>'; $dots = "<div class=\"dots\">$dots</div>"; }
        $pause = (!empty($H['hideText']) ? '<button class="peek" type="button">Mostra il testo</button>' : '') . (($m === 'video' || $dots) ? '<button class="pause" type="button" aria-pressed="false" aria-label="Ferma lo sfondo in movimento"></button>' : '');
        return '<section class="hero" id="inizio" style="--sh:' . $sh . ';--op:' . max(10, min(100, (int)($H['opacity'] ?? 100))) / 100 . '"' . (!empty($H['hideText']) ? ' data-hide="' . max(3, min(30, (int)($H['hideAfter'] ?? 7))) . '"' : '') . ' data-seconds="' . max(3, min(20, (int)($H['seconds'] ?? 6))) . '"' . ($this->E ? ' data-hero' : '') . '><div class="bg" aria-hidden="true">' . $bg . '</div><a class="down" href="#chi-siamo" aria-label="Scorri giù"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></a><div class="in">'
            . '<span class="energy" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span>' . $this->t('h1', $H['title'] ?? '', 'hero.title') . $this->t('p', $H['text'] ?? '', 'hero.text', 'lead')
            . '<div class="ctas">' . $this->link($H['cta'] ?? [], 'hero.cta', 'btn sun') . $this->link($H['cta2'] ?? [], 'hero.cta2', 'btn line') . '</div></div><div class="ctl">' . $dots . $pause . '</div></section>';
    }
    private function sections(): string {
        $o = '';
        foreach (array_values($this->S['sections'] ?? []) as $n => $s) {
            $on = !empty($s['on']); if (!$on && !$this->E) continue;
            $ty = $s['type'] ?? ''; $m = "s_$ty"; if (!method_exists($this, $m)) continue;
            $bg = col($s['bg'] ?? '', '#ffffff'); $P = "sections.$n";
            $o .= '<section class="sec s-' . $ty . ($on ? '' : ' off') . (ink($bg) === '#ffffff' ? ' on-dark' : '') . '" id="' . h(preg_replace('/[^a-z0-9-]/', '', $s['anchor'] ?? "sezione-$n")) . '" style="--bg:' . $bg . ';--ink:' . ink($bg) . '"' . ($this->E ? " data-s=\"$n\"" : '') . '><div class="wrap">' . $this->$m($s, $P) . '</div></section>';
        }
        return $o;
    }
    private function heading(array $s, string $P): string {
        return '<div class="hd">' . $this->t('h2', $s['title'] ?? '', "$P.title") . $this->t('p', $s['text'] ?? '', "$P.text", 'lead') . '</div>';
    }
    private function s_stats(array $s, string $P): string {
        $o = ''; foreach (array_values($s['items'] ?? []) as $k => $i) $o .= '<li' . $this->it($k) . '>' . $this->t('strong', $i['n'] ?? '', "$P.items.$k.n") . $this->t('span', $i['text'] ?? '', "$P.items.$k.text") . '<span class="bar" aria-hidden="true"><i></i></span></li>';
        return '<ul class="stats"' . $this->list("$P.items") . ">$o</ul>";
    }
    private function s_about(array $s, string $P): string {
        $o = ''; foreach (array_values($s['items'] ?? []) as $k => $i) $o .= '<li' . $this->it($k) . '>' . $this->t('h3', $i['title'] ?? '', "$P.items.$k.title") . $this->t('p', $i['text'] ?? '', "$P.items.$k.text") . '</li>';
        return '<div class="duo"><div>' . $this->heading($s, $P) . '</div>' . $this->pic($s['image'] ?? '', "$P.image", $s['alt'] ?? tv($s['title'] ?? ''), 'cut') . '</div>'
            . ($o || $this->E ? '<ul class="two"' . $this->list("$P.items") . ">$o</ul>" : '');
    }
    private function s_services(array $s, string $P): string {
        $o = ''; foreach (array_values($s['items'] ?? []) as $k => $i) $o .= '<li' . $this->it($k) . '>' . $this->pic($i['image'] ?? '', "$P.items.$k.image", $i['alt'] ?? tv($i['title'] ?? '')) . $this->t('h3', $i['title'] ?? '', "$P.items.$k.title") . $this->t('p', $i['text'] ?? '', "$P.items.$k.text") . '</li>';
        return $this->heading($s, $P) . '<ul class="svc"' . $this->list("$P.items") . ">$o</ul>";
    }
    private function s_audience(array $s, string $P): string {
        $o = ''; foreach (array_values($s['items'] ?? []) as $k => $i) $o .= '<li' . $this->it($k) . '>' . $this->t('h3', $i['title'] ?? '', "$P.items.$k.title") . $this->t('p', $i['text'] ?? '', "$P.items.$k.text") . '</li>';
        return '<div class="aud"><div>' . $this->heading($s, $P) . $this->t('p', $s['note'] ?? '', "$P.note", 'note') . '</div><ul' . $this->list("$P.items") . ">$o</ul></div>";
    }
    private function s_faq(array $s, string $P): string {
        $o = ''; foreach (array_values($s['items'] ?? []) as $k => $i) {
            $q = $this->t('span', $i['title'] ?? '', "$P.items.$k.title"); $a = $this->t('p', $i['text'] ?? '', "$P.items.$k.text");
            $o .= '<li' . $this->it($k) . '>' . ($this->E ? "<div class=\"qa\"><div class=\"q\">$q</div>$a</div>" : '<details' . ($k ? '' : ' open') . "><summary class=\"q\">$q</summary>$a</details>") . '</li>';
        }
        return '<div class="faq">' . $this->heading($s, $P) . '<ul' . $this->list("$P.items") . ">$o</ul></div>";
    }
    private function s_reviews(array $s, string $P): string {
        $o = ''; foreach (array_values($s['items'] ?? []) as $k => $i) $o .= '<li' . $this->it($k) . '><blockquote>' . $this->t('p', $i['text'] ?? '', "$P.items.$k.text") . '</blockquote>' . $this->t('cite', $i['name'] ?? '', "$P.items.$k.name") . '</li>';
        return $this->heading($s, $P) . '<ul class="rev"' . $this->list("$P.items") . ">$o</ul>";
    }
    private function s_gallery(array $s, string $P): string {
        $o = ''; $L = array_values($s['items'] ?? []); $n = count($L);
        foreach ($L as $k => $i) $o .= '<li' . $this->it($k) . ' aria-roledescription="foto" aria-label="' . ($k + 1) . " di $n\"><figure>" . $this->pic($i['image'] ?? '', "$P.items.$k.image", $i['alt'] ?? tv($i['title'] ?? $i['text'] ?? ''))
            . '<figcaption>' . $this->t('h3', $i['title'] ?? '', "$P.items.$k.title") . $this->t('p', $i['text'] ?? '', "$P.items.$k.text") . '</figcaption></figure></li>';
        $nav = $n > 1 && !$this->E ? '<div class="car-nav"><button class="car-b prev" type="button" aria-label="Foto precedente"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg></button><span class="car-n" aria-live="polite">1 / ' . $n . '</span><button class="car-b next" type="button" aria-label="Foto successiva"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></button><button class="car-p" type="button" aria-pressed="false">Pausa</button></div>' : '';
        return '<div class="car-hd">' . $this->heading($s, $P) . $nav . '</div><div class="car" data-speed="' . max(20, min(400, (int)($s['speed'] ?? 140))) . '" role="region" aria-roledescription="carosello" aria-label="' . h(tv($s['title'] ?? 'Foto')) . '"><ul class="gal" tabindex="' . ($this->E ? '-1' : '0') . '"' . $this->list("$P.items") . ">$o</ul></div>";
    }
    private function s_cta(array $s, string $P): string {
        return '<div class="call">' . $this->heading($s, $P) . $this->link($s['cta'] ?? [], "$P.cta", 'btn sun') . '</div>';
    }
    private function s_contact(array $s, string $P): string {
        $o = ''; foreach (array_values($s['items'] ?? []) as $k => $i) {
            $mail = tv($i['text'] ?? ''); $x = $this->t('span', $i['text'] ?? '', "$P.items.$k.text");
            $o .= '<li' . $this->it($k) . '>' . $this->t('b', $i['title'] ?? '', "$P.items.$k.title") . (filter_var($mail, FILTER_VALIDATE_EMAIL) ? '<a href="mailto:' . h($mail) . "\">$x</a>" : $x) . '</li>';
        }
        $tel = preg_replace('/\D/', '', tv($s['phone'] ?? '')); if ($tel && !str_starts_with($tel, '39')) $tel = '39' . $tel;
        $map = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(tv($s['address'] ?? ''));
        $d = $this->E ? ' disabled' : '';
        return '<div class="con"><div>' . $this->heading($s, $P)
            . '<a class="tel" href="tel:+' . h($tel) . '" aria-label="Chiama ETS al ' . h(tv($s['phone'] ?? '')) . '"><span class="ti" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg></span>' . $this->t('span', $s['phone'] ?? '', "$P.phone") . '</a>'
            . '<a class="adr" href="' . h($map) . '" target="_blank" rel="noopener">' . $this->t('span', $s['address'] ?? '', "$P.address") . '</a>'
            . (($ad = tv($s['address'] ?? '')) !== '' ? '<div class="map"><iframe src="https://maps.google.com/maps?q=' . rawurlencode('ETS Srls, ' . $ad) . '&amp;hl=it&amp;z=16&amp;output=embed" title="Mappa: dove si trova ETS Srls" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe><a class="btn line map-go" href="' . h($map) . '" target="_blank" rel="noopener">Indicazioni stradali</a></div>' : '')
            . (($z = trim((string)($this->S['seo']['areas'] ?? ''))) !== '' ? '<p class="zone"><b>Zone servite:</b> ' . h($z) . '.</p>' : '')
            . '<ul class="mails"' . $this->list("$P.items") . ">$o</ul></div>"
            . '<form class="form" method="post" action="contatto.php" novalidate><p class="msg" role="status" hidden></p>'
            . "<label>Nome e cognome<input name=\"nome\" autocomplete=\"name\" required maxlength=\"100\"$d></label>"
            . "<label>Telefono<input name=\"telefono\" type=\"tel\" autocomplete=\"tel\" required maxlength=\"30\"$d></label>"
            . "<label>Email (facoltativa)<input name=\"email\" type=\"email\" autocomplete=\"email\" maxlength=\"120\"$d></label>"
            . "<label>Cosa ti serve?<textarea name=\"messaggio\" rows=\"4\" required maxlength=\"2000\"$d></textarea></label>"
            . '<label class="hp" aria-hidden="true">Sito web<input name="sito" tabindex="-1" autocomplete="off"></label>'
            . "<label class=\"chk\"><input type=\"checkbox\" name=\"privacy\" value=\"1\" required$d><span>Ho letto la <a href=\"privacy.php\" target=\"_blank\">privacy policy</a></span></label>"
            . "<button class=\"btn sun\"$d>Invia la richiesta</button></form></div>";
    }
    private function footer(): string {
        $F = $this->S['footer']; $bg = col($F['bg'] ?? '', '#ffffff'); $n = '';
        foreach (array_values($this->S['header']['links'] ?? []) as $k => $l) $n .= '<li><a href="' . h($this->fix(href($l['href'] ?? '#'))) . '">' . h(tv($l['text'] ?? '')) . '</a></li>';
        $so = ''; foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram'] as $k => $v) if (!empty($F[$k])) $so .= '<li><a href="' . h(href($F[$k])) . "\" target=\"_blank\" rel=\"noopener\">$v</a></li>";
        $wa = preg_replace('/\D/', '', (string)($this->S['settings']['whatsapp'] ?? ''));
        $con = array_values(array_filter($this->S['sections'], fn($x) => ($x['type'] ?? '') === 'contact'))[0] ?? [];
        $ct = preg_replace('/\D/', '', tv($con['phone'] ?? '')); if ($ct && !str_starts_with($ct, '39')) $ct = '39' . $ct;
        $call = $ct ? '<a class="callf" href="tel:+' . h($ct) . '" aria-label="Chiama ETS al ' . h(tv($con['phone'] ?? '')) . '"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg><span>Chiama</span></a>' : '';
        return '<footer class="foot" style="--bg:' . $bg . ';--ink:' . ink($bg) . '"' . ($this->E ? ' data-foot' : '') . '><div class="wrap"><div class="fl"><img src="' . h(img($this->S['header']['logo'] ?? '')) . '" alt="" loading="lazy">'
            . $this->t('p', $F['text'] ?? '', 'footer.text') . "</div><ul>$n</ul><ul>$so<li><a href=\"privacy.php\">Privacy policy</a></li><li><a href=\"privacy.php#cookie\">Cookie policy</a></li>" . (preg_match('/^G-[A-Z0-9]{4,14}$/', (string)($this->S['seo']['ga'] ?? '')) && !$this->E ? '<li><button class="lnk cc-open" type="button">Preferenze cookie</button></li>' : '') . "<li><button class=\"inst\" type=\"button\" hidden>Installa l'app</button></li><li><a href=\"login.php\" rel=\"nofollow\">Area riservata</a></li></ul>"
            . $this->zones()
            . '<div class="cp"><span>© ' . date('Y') . ' ETS Srls.</span> ' . $this->t('span', $F['copy'] ?? '', 'footer.copy') . '</div></div></footer>'
            . ($wa ? '<a class="wa" href="https://wa.me/' . $wa . '" target="_blank" rel="noopener" aria-label="Scrivi a ETS su WhatsApp"><svg viewBox="0 0 32 32" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round" d="M5 27l1.700-6A11.500 11.500 0 1 1 11 25.400z"/><path fill="currentColor" d="M12.300 10c-.4-.9-1.300-.9-1.800-.3-2.200 2.500.5 6.500 3 8.700 2.500 2.200 6 3.700 7.900 1.200.6-.8.4-1.500-.2-1.900l-2-1.100c-.6-.3-1-.1-1.400.4l-.7.8c-1.700-.8-3-2-3.800-3.700l.8-.8c.4-.4.4-.8.2-1.300z"/></svg></a>' : '') . $call;
    }

    private function zones(): string {
        $L = pages(); $c = ''; $v = '';
        foreach ($L as $k => $x) { $a = '<li><a href="/' . h($k) . '">' . h($x['menu']) . '</a></li>'; if ($x['kind'] === 'citta' && !empty($x['main'])) $c .= $a; elseif ($x['kind'] === 'servizio') $v .= $a; }
        $n = count(array_filter($L, fn($x) => $x['kind'] === 'citta'));
        return '<nav class="zones" aria-label="Zone e servizi"><div><b>Dove lavoriamo</b><ul>' . $c . '<li><a class="all" href="/zone-servite">Tutte le zone (' . $n . ' comuni) →</a></li></ul></div><div><b>Servizi</b><ul>' . $v . '</ul></div></nav>';
    }
    private function hub(): string {
        $by = []; foreach (pages() as $k => $x) if ($x['kind'] === 'citta') $by[$x['prov']][$k] = $x['city'];
        $ord = ['Bologna', 'Ravenna', 'Forlì-Cesena', 'Rimini', 'Ferrara', 'Modena']; $o = '';
        foreach ($ord as $pr) if (!empty($by[$pr])) { asort($by[$pr]); $li = ''; foreach ($by[$pr] as $k => $c) $li .= '<li><a href="/' . h($k) . '">' . h($c) . '</a></li>';
            $o .= '<div class="hub-p"><h2>Provincia di ' . h($pr) . ' <small>' . count($by[$pr]) . ' comuni</small></h2><ul>' . $li . '</ul></div>'; }
        return '<section class="sec pg" id="contenuto" style="--bg:#ffffff;--ink:#000000"><div class="wrap"><div class="hub">' . $o . '</div>'
            . '<p class="pg-note">Il tuo comune non è nell\'elenco? Chiamaci lo stesso: lavoriamo in tutta l\'Emilia-Romagna e, per le aziende, in tutta Italia.</p></div></section>';
    }

    /* pagine dedicate a città e servizi */
    public function landing(string $slug, array $L, string $base): string {
        $this->sub = true; $S = $this->S;
        $con = []; foreach ($S['sections'] as $s) if (($s['type'] ?? '') === 'contact') $con = $s;
        $tel = preg_replace('/\D/', '', tv($con['phone'] ?? '')); $telx = tv($con['phone'] ?? '');
        if ($tel && !str_starts_with($tel, '39')) $tel = '39' . $tel;
        $wa = preg_replace('/\D/', '', (string)($S['settings']['whatsapp'] ?? ''));
        $gal = []; foreach ($S['sections'] as $s) if (($s['type'] ?? '') === 'gallery') foreach ($s['items'] ?? [] as $i) $gal[img($i['image'] ?? '')] = $i;
        $hero = '<section class="hero sub" id="inizio" style="--sh:.55;--op:1"><div class="bg" aria-hidden="true"><img class="slide on" src="' . h($L['photo']) . '" alt="" fetchpriority="high"></div><div class="in">'
            . '<nav class="crumb" aria-label="Percorso"><a href="/">Home</a> <span aria-hidden="true">›</span> <span>' . h($L['menu']) . '</span></nav>'
            . '<span class="energy" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span><h1>' . h($L['h1']) . '</h1><p class="lead">' . h($L['lead']) . '</p>'
            . '<div class="ctas"><a class="btn sun" href="tel:+' . h($tel) . '">Chiama ' . h($telx) . '</a>' . ($wa ? '<a class="btn line" href="https://wa.me/' . $wa . '" target="_blank" rel="noopener">Scrivi su WhatsApp</a>' : '') . '</div></div></section>';
        if ($L['kind'] === 'hub') return $this->header() . '<main id="main">' . str_replace('<span class="energy"', '<span class="energy"', $hero) . $this->hub() . $this->ctaBand($tel, $telx, '') . '</main>' . $this->footer();
        $p = ''; foreach ($L['p'] as $x) $p .= '<p>' . h($x) . '</p>';
        $li = ''; foreach ($L['list'] as $x) $li .= '<li>' . h($x) . '</li>';
        $intro = '<section class="sec pg" id="contenuto" style="--bg:#ffffff;--ink:#000000"><div class="wrap pg-in"><div class="pg-txt">'
            . '<h2>' . h($L['h2'] ?? ($L['kind'] === 'citta' ? 'Il tuo impianto fotovoltaico a ' . $L['city'] : 'Come lavoriamo')) . '</h2>' . $p
            . (!empty($L['table']) ? $this->ptable($L['table']) : '')
            . (!empty($L['note']) ? '<p class="pg-note">' . h($L['note']) . '</p>' : '') . '</div>'
            . '<aside class="pg-box"><h2>' . h($L['kind'] === 'citta' ? 'Cosa facciamo a ' . $L['city'] : 'Cosa comprende') . '</h2><ul class="chk">' . $li . '</ul><a class="btn sun" href="/#contatti">Chiedi un preventivo</a></aside></div></section>';
        $f = ''; foreach ($L['pics'] as $n) { $u = F . $n . '.webp'; $i = $gal[$u] ?? []; $d = @getimagesize(ROOT . '/' . $u);
            $f .= '<figure><img src="' . h($u) . '" alt="' . h(tv($i['alt'] ?? $i['title'] ?? $L['h1'])) . '"' . ($d ? " width=\"{$d[0]}\" height=\"{$d[1]}\"" : '') . ' loading="lazy" decoding="async"><figcaption><h3>' . h(tv($i['title'] ?? '')) . '</h3><p>' . h(tv($i['text'] ?? '')) . '</p></figcaption></figure>'; }
        $pics = '<section class="sec on-dark" style="--bg:#13241b;--ink:#ffffff"><div class="wrap"><div class="hd"><h2>Alcuni nostri lavori</h2><p class="lead">Foto di impianti installati dal team ETS.</p></div><div class="pg-gal">' . $f . '</div><p class="pg-more"><a class="btn line" href="/#lavori">Guarda tutti i lavori</a></p></div></section>';
        $q = ''; foreach ($L['faq'] as $k => $x) $q .= '<li><details' . ($k ? '' : ' open') . '><summary class="q"><span>' . h($x[0]) . '</span></summary><p>' . h($x[1]) . '</p></details></li>';
        $faq = '<section class="sec" style="--bg:#edf4f8;--ink:#000000"><div class="wrap"><div class="faq"><div class="hd"><h2>Domande frequenti</h2><p class="lead">' . h($L['kind'] === 'citta' ? 'Le domande che ci fanno più spesso a ' . $L['city'] . '.' : 'Le risposte alle domande più comuni.') . '</p></div><ul>' . $q . '</ul></div></div></section>';
        $rel = [];
        if ($L['kind'] === 'citta') {
            $near = $L['near'] ?? [];
            foreach (pages() as $k => $x) if ($k !== $slug && $x['kind'] === 'citta' && in_array($x['city'], $near, true)) $rel[$k] = $x;
            foreach (pages() as $k => $x) if ($k !== $slug && $x['kind'] === 'citta' && ($x['prov'] ?? '') === ($L['prov'] ?? '') && count($rel) < 14) $rel[$k] = $x;
        } else foreach (pages() as $k => $x) if ($k !== $slug && $x['kind'] === 'servizio') $rel[$k] = $x;
        $o = ''; foreach ($rel as $k => $x) $o .= '<li><a href="/' . h($k) . '">' . h($x['menu']) . '</a></li>';
        $o .= $L['kind'] === 'citta' ? '<li><a href="/zone-servite">Tutte le zone →</a></li>' : '';
        $cta = $this->ctaBand($tel, $telx, '<div class="pg-rel"><b>' . ($L['kind'] === 'citta' ? 'Lavoriamo anche a' : 'Altri servizi') . '</b><ul>' . $o . '</ul></div>');
        return $this->header() . '<main id="main">' . $hero . $intro . $pics . $faq . $cta . '</main>' . $this->footer();
    }
    private function ptable(array $t): string {
        $r = ''; foreach ($t[3] as $x) $r .= '<tr><th scope="row">' . h($x[0]) . '</th><td>' . h($x[1]) . '</td><td><b>' . h($x[2]) . '</b></td></tr>';
        return '<div class="pg-tab"><table><thead><tr><th scope="col">' . h($t[0]) . '</th><th scope="col">' . h($t[1]) . '</th><th scope="col">' . h($t[2]) . '</th></tr></thead><tbody>' . $r . '</tbody></table></div>';
    }
    private function ctaBand(string $tel, string $telx, string $extra): string {
        return '<section class="sec on-dark" style="--bg:#1b7016;--ink:#ffffff"><div class="wrap"><div class="call"><div class="hd"><h2>Parliamo del tuo impianto</h2><p class="lead">Sopralluogo, studio di fattibilità e preventivo con prezzo bloccato. Rispondiamo noi, senza call center.</p></div>'
            . '<a class="tel" href="tel:+' . h($tel) . '"><span class="ti" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg></span><span>' . h($telx) . '</span></a></div>' . $extra . '</div></section>';
    }
    public function landingJson(string $slug, array $L, string $base): string {
        $url = "$base/$slug"; $g = [];
        if ($L['kind'] === 'hub') { $g[] = ['@type' => 'CollectionPage', 'name' => $L['h1'], 'description' => $L['desc'], 'url' => $url, 'about' => ['@id' => "$base/#azienda"]]; $g[] = ['@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => "$base/"], ['@type' => 'ListItem', 'position' => 2, 'name' => $L['menu'], 'item' => $url]]]; return json_encode(['@context' => 'https://schema.org', '@graph' => $g], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG); }
        $g[] = ['@type' => 'Service', 'name' => $L['h1'], 'description' => $L['desc'], 'url' => $url, 'image' => "$base/" . $L['photo'], 'provider' => ['@type' => 'LocalBusiness', '@id' => "$base/#azienda", 'name' => 'ETS Srls', 'url' => "$base/",
            'telephone' => '+39 347 420 9231', 'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Via Ugo La Malfa, 33', 'postalCode' => '40026', 'addressLocality' => 'Imola', 'addressRegion' => 'BO', 'addressCountry' => 'IT']],
            'areaServed' => $L['kind'] === 'citta' ? ['@type' => 'City', 'name' => $L['city']] : ['@type' => 'Country', 'name' => 'Italia'], 'serviceType' => $L['menu']];
        $g[] = ['@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => "$base/"], ['@type' => 'ListItem', 'position' => 2, 'name' => $L['menu'], 'item' => $url]]];
        $g[] = ['@type' => 'FAQPage', 'mainEntity' => array_map(fn($x) => ['@type' => 'Question', 'name' => $x[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $x[1]]], $L['faq'])];
        return json_encode(['@context' => 'https://schema.org', '@graph' => $g], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
    }

    /* dati per Google */
    public function jsonld(string $base): string {
        $seo = $this->S['seo']; $b = ['@type' => 'LocalBusiness', '@id' => "$base/#azienda", 'name' => 'ETS Srls', 'url' => "$base/", 'description' => tv($seo['desc'] ?? ''), 'image' => $base . '/' . img($seo['image'] ?? ''), 'logo' => $base . '/' . img($this->S['header']['logo'] ?? ''), 'vatID' => 'IT04253881207',
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Via Ugo La Malfa, 33', 'postalCode' => '40026', 'addressLocality' => 'Imola', 'addressRegion' => 'BO', 'addressCountry' => 'IT']];
        if ($k = trim((string)($seo['keywords'] ?? ''))) $b['keywords'] = $k;
        $ar = array_values(array_filter(array_map('trim', preg_split('/,/', (string)($seo['areas'] ?? '')))));
        if ($ar) $b['areaServed'] = array_map(fn($c) => preg_match('/italia/i', $c) ? ['@type' => 'Country', 'name' => 'Italia'] : ['@type' => 'Place', 'name' => $c], $ar);
        $g = [];
        foreach ($this->S['sections'] as $s) {
            if (empty($s['on'])) continue;
            if ($s['type'] === 'contact') { $b['telephone'] = '+39 ' . tv($s['phone']); $b['email'] = tv($s['items'][0]['text'] ?? ''); }
            if ($s['type'] === 'services') $b['makesOffer'] = array_map(fn($i) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => tv($i['title'] ?? ''), 'description' => tv($i['text'] ?? '')]], $s['items'] ?? []);
            if ($s['type'] === 'gallery' && ($im = array_values(array_filter($s['items'] ?? [], fn($i) => img($i['image'] ?? ''))))) {
                $g[] = ['@type' => 'ImageGallery', 'name' => tv($s['title'] ?? ''), 'description' => tv($s['text'] ?? ''), 'url' => "$base/#" . preg_replace('/[^a-z0-9-]/', '', $s['anchor'] ?? ''),
                    'image' => array_map(fn($i) => ['@type' => 'ImageObject', 'contentUrl' => "$base/" . img($i['image']), 'name' => tv($i['title'] ?? ''), 'description' => tv($i['text'] ?? ''), 'caption' => tv($i['title'] ?? ''),
                        'creator' => ['@type' => 'Organization', 'name' => 'ETS Srls', 'url' => "$base/"], 'copyrightHolder' => ['@type' => 'Organization', 'name' => 'ETS Srls', 'url' => "$base/"], 'creditText' => 'ETS Srls', 'copyrightNotice' => '© ' . date('Y') . ' ETS Srls', 'license' => "$base/privacy.php#foto", 'acquireLicensePage' => "$base/#contatti"], $im)];
            }
            if ($s['type'] === 'faq') $g[] = ['@type' => 'FAQPage', 'mainEntity' => array_map(fn($i) => ['@type' => 'Question', 'name' => tv($i['title'] ?? ''), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => tv($i['text'] ?? '')]], $s['items'] ?? [])];
        }
        if ($so = array_values(array_filter([$this->S['footer']['facebook'] ?? '', $this->S['footer']['instagram'] ?? '']))) $b['sameAs'] = $so;
        array_unshift($g, $b, ['@type' => 'WebSite', 'url' => "$base/", 'name' => 'ETS Srls', 'inLanguage' => 'it-IT']);
        return json_encode(['@context' => 'https://schema.org', '@graph' => $g], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
    }
}
