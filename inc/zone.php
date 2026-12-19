<?php
/* 50 comuni dell'Emilia-Romagna. Ogni pagina unisce: il tipo di zona (pianura, collina, costa, città, borgo storico),
   un dettaglio locale vero e i comuni vicini. Così i testi cambiano davvero da una pagina all'altra. */
declare(strict_types=1);

// nome, provincia, tipo, comuni vicini, dettaglio locale
$Z = [
  // provincia di Ravenna
  ['Cervia', 'Ravenna', 'costa', ['Ravenna', 'Cesenatico', 'Russi'], 'Tra Cervia e Milano Marittima ci sono tante case vacanza, hotel e stabilimenti che consumano molta energia proprio d\'estate, quando i pannelli producono di più.'],
  ['Bagnacavallo', 'Ravenna', 'borgo', ['Lugo', 'Russi', 'Cotignola'], 'Il centro storico di Bagnacavallo ha vie e piazze tutelate: lì possono servire autorizzazioni particolari, mentre nelle frazioni e in campagna l\'installazione è di solito più semplice.'],
  ['Russi', 'Ravenna', 'pianura', ['Ravenna', 'Bagnacavallo', 'Faenza'], 'Russi si trova tra Ravenna e Faenza, in una pianura aperta e senza rilievi che facciano ombra: una zona ideale per il fotovoltaico.'],
  ['Alfonsine', 'Ravenna', 'pianura', ['Fusignano', 'Bagnacavallo', 'Ravenna'], 'Ad Alfonsine e nelle sue campagne ci sono molte aziende agricole, con stalle e magazzini dai tetti ampi.'],
  ['Conselice', 'Ravenna', 'pianura', ['Massa Lombarda', 'Lugo', 'Sant\'Agata sul Santerno'], 'Conselice è terra di agricoltura e capannoni: superfici grandi che si prestano bene a impianti di media potenza.'],
  ['Massa Lombarda', 'Ravenna', 'pianura', ['Sant\'Agata sul Santerno', 'Conselice', 'Mordano'], 'Massa Lombarda è un paese legato alla frutta: magazzini e celle frigorifere consumano molto di giorno, proprio quando i pannelli producono.'],
  ['Cotignola', 'Ravenna', 'pianura', ['Lugo', 'Bagnacavallo', 'Solarolo'], 'Cotignola, lungo il fiume Senio, ha case con giardino e tetti ben esposti, perfetti per un impianto domestico.'],
  ['Fusignano', 'Ravenna', 'pianura', ['Alfonsine', 'Bagnacavallo', 'Lugo'], 'A Fusignano molte case sono villette e abitazioni indipendenti, dove un impianto con accumulo può coprire buona parte dei consumi di famiglia.'],
  ['Castel Bolognese', 'Ravenna', 'pianura', ['Solarolo', 'Riolo Terme', 'Faenza'], 'Castel Bolognese è sulla via Emilia, a metà strada tra Imola e Faenza: per noi è una zona vicina e veloce da raggiungere.'],
  ['Solarolo', 'Ravenna', 'pianura', ['Castel Bolognese', 'Cotignola', 'Faenza'], 'Solarolo è un piccolo comune di pianura con molte case indipendenti e campagna intorno: tetti liberi da ombre e ben esposti.'],
  ['Riolo Terme', 'Ravenna', 'collina', ['Casola Valsenio', 'Castel Bolognese', 'Brisighella'], 'Riolo Terme è nella valle del Senio, tra le prime colline: l\'esposizione del tetto cambia molto da una casa all\'altra.'],
  ['Brisighella', 'Ravenna', 'collina', ['Faenza', 'Riolo Terme', 'Casola Valsenio'], 'Brisighella, nella valle del Lamone, ha un borgo storico tutelato e tante case sparse in collina, dove si lavora con attenzione su coppi e pendenze.'],
  ['Casola Valsenio', 'Ravenna', 'collina', ['Riolo Terme', 'Brisighella', 'Fontanelice'], 'Casola Valsenio è nell\'alta valle del Senio: case sparse, spesso lontane dalla rete, dove l\'accumulo dà più autonomia.'],
  ['Bagnara di Romagna', 'Ravenna', 'pianura', ['Mordano', 'Lugo', 'Cotignola'], 'Bagnara di Romagna è un piccolo comune di pianura tra Mordano e Lugo, a pochi minuti dalla nostra sede.'],
  ['Sant\'Agata sul Santerno', 'Ravenna', 'pianura', ['Massa Lombarda', 'Lugo', 'Conselice'], 'Sant\'Agata sul Santerno è in piena pianura: tetti aperti al sole e senza rilievi intorno.'],
  // provincia di Bologna
  ['Medicina', 'Bologna', 'pianura', ['Castel Guelfo di Bologna', 'Budrio', 'Castel San Pietro Terme'], 'Medicina ha un territorio di pianura molto vasto, con tante aziende agricole e case di campagna.'],
  ['Dozza', 'Bologna', 'borgo', ['Imola', 'Castel San Pietro Terme', 'Casalfiumanese'], 'Dozza è il borgo dei muri dipinti: nel centro storico servono attenzione e permessi, mentre nelle frazioni e nelle campagne si installa con più facilità.'],
  ['Mordano', 'Bologna', 'pianura', ['Imola', 'Bagnara di Romagna', 'Massa Lombarda'], 'Mordano confina con Imola: siamo a pochi minuti, per sopralluoghi e assistenza.'],
  ['Casalfiumanese', 'Bologna', 'collina', ['Imola', 'Borgo Tossignano', 'Dozza'], 'Casalfiumanese è all\'inizio della valle del Santerno, appena sopra Imola: colline vicine alla nostra sede.'],
  ['Borgo Tossignano', 'Bologna', 'collina', ['Casalfiumanese', 'Fontanelice', 'Imola'], 'Borgo Tossignano è nella valle del Santerno, tra le colline e la vena del gesso: case con esposizioni diverse da valutare una per una.'],
  ['Fontanelice', 'Bologna', 'collina', ['Borgo Tossignano', 'Casalfiumanese', 'Casola Valsenio'], 'Fontanelice è nell\'alta valle del Santerno: case in collina e in montagna, dove conta soprattutto l\'ombra dei rilievi.'],
  ['Castel Guelfo di Bologna', 'Bologna', 'pianura', ['Medicina', 'Imola', 'Castel San Pietro Terme'], 'Castel Guelfo è conosciuto per l\'outlet e le zone commerciali: negozi e attività consumano di giorno e sfruttano al meglio il fotovoltaico.'],
  ['San Lazzaro di Savena', 'Bologna', 'citta', ['Bologna', 'Ozzano dell\'Emilia', 'Pianoro'], 'San Lazzaro di Savena è alle porte di Bologna, con molte villette a schiera e condomini.'],
  ['Ozzano dell\'Emilia', 'Bologna', 'pianura', ['San Lazzaro di Savena', 'Castel San Pietro Terme', 'Bologna'], 'Ozzano dell\'Emilia è sulla via Emilia tra Bologna e Castel San Pietro, con una zona produttiva e molte case indipendenti.'],
  ['Budrio', 'Bologna', 'pianura', ['Medicina', 'Castenaso', 'Molinella'], 'Budrio è un comune di pianura a nord-est di Bologna, con tanta campagna e case dai tetti ampi.'],
  ['Castenaso', 'Bologna', 'pianura', ['Bologna', 'Budrio', 'Granarolo dell\'Emilia'], 'Castenaso è appena fuori Bologna: villette, case con giardino e piccole attività.'],
  ['Molinella', 'Bologna', 'pianura', ['Budrio', 'Medicina', 'Argenta'], 'Molinella è al confine con il Ferrarese, in una pianura agricola molto ben esposta.'],
  ['Casalecchio di Reno', 'Bologna', 'citta', ['Bologna', 'Zola Predosa', 'Sasso Marconi'], 'Casalecchio di Reno è alle porte di Bologna, con tanti condomini e palazzine.'],
  ['San Giovanni in Persiceto', 'Bologna', 'pianura', ['Bologna', 'Valsamoggia', 'Zola Predosa'], 'San Giovanni in Persiceto è nella pianura a ovest di Bologna, con un bel centro storico e campagne tutto intorno.'],
  ['Pianoro', 'Bologna', 'collina', ['San Lazzaro di Savena', 'Bologna', 'Sasso Marconi'], 'Pianoro è nella valle del Savena, tra le colline a sud di Bologna.'],
  ['Zola Predosa', 'Bologna', 'citta', ['Casalecchio di Reno', 'Valsamoggia', 'Bologna'], 'Zola Predosa unisce zone residenziali, aziende e prime colline, appena a ovest di Bologna.'],
  ['Valsamoggia', 'Bologna', 'collina', ['Zola Predosa', 'San Giovanni in Persiceto', 'Casalecchio di Reno'], 'Valsamoggia comprende Bazzano, Crespellano e altre località, tra pianura e colline: tetti molto diversi da valutare uno per uno.'],
  ['Sasso Marconi', 'Bologna', 'collina', ['Casalecchio di Reno', 'Pianoro', 'Valsamoggia'], 'Sasso Marconi è nella valle del Reno, tra le colline a sud di Bologna.'],
  ['Granarolo dell\'Emilia', 'Bologna', 'pianura', ['Castenaso', 'Bologna', 'Minerbio'], 'Granarolo dell\'Emilia è a nord-est di Bologna, con zone produttive e case di pianura.'],
  ['Minerbio', 'Bologna', 'pianura', ['Granarolo dell\'Emilia', 'Budrio', 'Molinella'], 'Minerbio è un comune agricolo di pianura, con aziende e case dai tetti ampi.'],
  // provincia di Forlì-Cesena
  ['Cesena', 'Forlì-Cesena', 'citta', ['Forlì', 'Cesenatico', 'Bertinoro'], 'Cesena ha un centro storico, quartieri residenziali e tante aziende: impianti per case, condomini e capannoni.'],
  ['Cesenatico', 'Forlì-Cesena', 'costa', ['Cervia', 'Cesena', 'Savignano sul Rubicone'], 'A Cesenatico molte strutture lavorano d\'estate, quando i consumi per l\'aria condizionata sono più alti e i pannelli producono di più.'],
  ['Forlimpopoli', 'Forlì-Cesena', 'pianura', ['Forlì', 'Bertinoro', 'Cesena'], 'Forlimpopoli è sulla via Emilia tra Forlì e Cesena, in pianura e con tetti ben esposti.'],
  ['Bertinoro', 'Forlì-Cesena', 'collina', ['Forlimpopoli', 'Forlì', 'Cesena'], 'Bertinoro, il "balcone della Romagna", è in collina: le case hanno spesso una vista aperta e un\'esposizione molto buona.'],
  ['Castrocaro Terme', 'Forlì-Cesena', 'collina', ['Forlì', 'Predappio', 'Meldola'], 'Castrocaro Terme è tra le prime colline sopra Forlì, nella valle del Montone.'],
  ['Meldola', 'Forlì-Cesena', 'collina', ['Forlì', 'Predappio', 'Bertinoro'], 'Meldola è nella valle del Bidente, tra pianura e collina.'],
  ['Predappio', 'Forlì-Cesena', 'collina', ['Castrocaro Terme', 'Meldola', 'Forlì'], 'Predappio è nella valle del Rabbi, con case in collina e campagne.'],
  ['Savignano sul Rubicone', 'Forlì-Cesena', 'pianura', ['Cesenatico', 'Santarcangelo di Romagna', 'Cesena'], 'Savignano sul Rubicone ha una forte presenza di aziende e laboratori, dove i consumi di giorno rendono il fotovoltaico molto conveniente.'],
  // provincia di Rimini
  ['Rimini', 'Rimini', 'costa', ['Riccione', 'Santarcangelo di Romagna', 'Cesenatico'], 'A Rimini alberghi, case vacanza e abitazioni consumano molto d\'estate, proprio quando il sole è più forte.'],
  ['Riccione', 'Rimini', 'costa', ['Rimini', 'Cattolica', 'Misano Adriatico'], 'Riccione vive di turismo: hotel e strutture ricettive possono abbattere i costi estivi dell\'energia con il fotovoltaico.'],
  ['Santarcangelo di Romagna', 'Rimini', 'borgo', ['Rimini', 'Savignano sul Rubicone', 'Cesena'], 'Santarcangelo ha un borgo storico in collina e una parte nuova in pianura: nel centro antico servono più attenzioni e permessi.'],
  // provincia di Ferrara
  ['Ferrara', 'Ferrara', 'borgo', ['Argenta', 'Bologna', 'Comacchio'], 'Il centro storico di Ferrara è patrimonio UNESCO e molto tutelato: lì l\'impianto va studiato con i permessi giusti, mentre nei quartieri esterni e in campagna è più semplice.'],
  ['Argenta', 'Ferrara', 'pianura', ['Molinella', 'Conselice', 'Ferrara'], 'Argenta è in una pianura agricola molto ampia, tra Ferrara e la Romagna: tetti grandi e senza ombre.'],
  ['Comacchio', 'Ferrara', 'costa', ['Ferrara', 'Argenta', 'Ravenna'], 'Comacchio e i suoi lidi sono tra valli e mare: salsedine e umidità richiedono materiali adatti e una pulizia più frequente dei pannelli.'],
  // provincia di Modena
  ['Modena', 'Modena', 'citta', ['Bologna', 'Carpi', 'Sassuolo'], 'Modena è una città di aziende e di case con tetti molto diversi, dai condomini ai capannoni.'],
];

/* testi per tipo di zona: due varianti per non avere pagine uguali */
$T = [
  'pianura' => [
    ['In pianura il sole arriva sul tetto per tutto il giorno, senza colline che facciano ombra. Per questo un impianto ben orientato a sud, o diviso tra est e ovest, rende molto bene.', 'Partiamo dalle tue bollette per capire quanti kW ti servono, poi scegliamo pannelli, inverter ed eventuali batterie. Il preventivo ha un prezzo bloccato.'],
    ['Nelle zone di pianura i tetti sono spesso ampi e ben esposti: si può installare la potenza giusta per la casa o per l\'azienda senza compromessi.', 'Durante il sopralluogo controlliamo orientamento, inclinazione e stato della copertura, poi ti proponiamo l\'impianto adatto ai tuoi consumi.'],
  ],
  'collina' => [
    ['In collina ogni casa è diversa: conta l\'esposizione del tetto e soprattutto l\'ombra di alberi e rilievi nelle diverse ore del giorno. La misuriamo durante il sopralluogo, prima di proporti qualsiasi impianto.', 'Sulle coperture in coppi, comuni in collina, ancoriamo i binari senza rompere le tegole. Se l\'esposizione non è buona te lo diciamo con sincerità.'],
    ['Tra le colline la produzione dipende molto da dove si trova la casa: un versante esposto a sud rende molto, uno in ombra molto meno. Per questo studiamo ogni tetto prima di fare il preventivo.', 'Nelle case isolate un sistema di accumulo dà più autonomia: l\'energia del giorno si usa la sera e nei giorni nuvolosi si compra meno corrente.'],
  ],
  'costa' => [
    ['Vicino al mare il sole non manca, ma salsedine e vento richiedono attenzione: usiamo strutture e fissaggi adatti e consigliamo controlli e pulizie più frequenti.', 'Per chi ha un\'attività stagionale il fotovoltaico conviene molto: i consumi più alti, come l\'aria condizionata, arrivano proprio quando i pannelli producono di più.'],
    ['Sulla costa la produzione estiva è molto alta. Per hotel, case vacanza e abitazioni significa coprire con il sole buona parte dei consumi dei mesi caldi.', 'L\'aria salmastra sporca i pannelli più in fretta: con il monitoraggio vediamo quando la produzione cala e interveniamo con la pulizia.'],
  ],
  'citta' => [
    ['In città i tetti hanno spesso comignoli, antenne e lucernari, e molte persone vivono in condominio. Il progetto parte da qui: dividiamo i pannelli in più gruppi per sfruttare ogni spazio utile.', 'Per i condomini ti aiutiamo a preparare le informazioni da portare in assemblea. Per villette e case a schiera proponiamo impianti con o senza accumulo.'],
    ['Nei centri abitati ogni tetto è un caso a sé: palazzine, villette a schiera, capannoni. Studiamo le ombre degli edifici vicini e scegliamo la disposizione dei pannelli che produce di più.', 'Ci occupiamo noi delle pratiche e dell\'allaccio, e ti seguiamo anche dopo con controlli e assistenza.'],
  ],
  'borgo' => [
    ['Nei centri storici tutelati un impianto fotovoltaico può richiedere autorizzazioni particolari. Ti aiutiamo a capire subito quali documenti servono, prima di qualsiasi lavoro.', 'Fuori dal centro storico, nelle frazioni e in campagna, l\'installazione è di solito più semplice. Possiamo proporre moduli full black, che si notano meno sul tetto.'],
    ['Dove ci sono vincoli sul paesaggio e sui centri storici, l\'estetica conta: proponiamo moduli scuri e disposizioni ordinate, che si inseriscono bene sulle coperture tradizionali.', 'Verifichiamo con te i permessi necessari prima di partire, così non ci sono sorprese a lavori iniziati.'],
  ],
];
$PICS = [
  'pianura' => ['impianto-fotovoltaico-tetto-a-falda-ets', 'impianto-fotovoltaico-casa-di-campagna-ets', 'impianto-fotovoltaico-tetto-in-lamiera-ets', 'fotovoltaico-casa-rurale-ets'],
  'collina' => ['impianto-fotovoltaico-casa-in-collina-ets', 'fotovoltaico-tetto-con-lucernario-ets', 'moduli-fotovoltaici-total-black-tetto-coppi-ets', 'inverter-ibrido-con-batterie-di-accumulo-ets'],
  'costa' => ['impianto-fotovoltaico-due-tetti-ets', 'pulizia-pannelli-fotovoltaici-ets', 'fotovoltaico-villetta-con-giardino-ets', 'batteria-di-accumulo-fotovoltaico-ets'],
  'citta' => ['fotovoltaico-tetto-con-comignoli-e-antenna-ets', 'fotovoltaico-tetto-nuovo-tegole-ets', 'ampliamento-impianto-fotovoltaico-ets', 'installazione-fotovoltaico-in-sicurezza-ponteggio-ets'],
  'borgo' => ['moduli-fotovoltaici-total-black-tetto-coppi-ets', 'impianto-fotovoltaico-full-black-due-falde-ets', 'fotovoltaico-tetto-in-coppi-due-campi-ets', 'fotovoltaico-tetto-con-lucernario-ets'],
];
$LIST = [
  'pianura' => ['Impianti per casa e azienda', 'Fotovoltaico per aziende agricole e capannoni', 'Batterie di accumulo', 'Pratiche e allaccio', 'Manutenzione e pulizia'],
  'collina' => ['Studio di ombre ed esposizione', 'Posa su coppi senza rotture', 'Accumulo per più autonomia', 'Pratiche e allaccio', 'Assistenza nel tempo'],
  'costa' => ['Strutture adatte a vento e salsedine', 'Impianti per hotel e case vacanza', 'Batterie di accumulo', 'Pulizia periodica dei pannelli', 'Monitoraggio della produzione'],
  'citta' => ['Impianti su tetti con ostacoli', 'Soluzioni per condomini', 'Accumulo per i consumi serali', 'Pratiche e allaccio', 'Controlli e assistenza'],
  'borgo' => ['Verifica di vincoli e permessi', 'Moduli full black', 'Posa ordinata su coppi', 'Batterie di accumulo', 'Assistenza nel tempo'],
];
$Q = [
  'pianura' => ['Il mio tetto è grande: conviene un impianto più potente?', 'Conviene dimensionarlo sui consumi reali. Se hai un\'attività o consumi molto, un impianto più grande si ripaga bene; altrimenti meglio puntare sull\'accumulo.'],
  'collina' => ['La mia casa ha ombre durante il giorno: conviene lo stesso?', 'Dipende da quanto e quando arrivano le ombre. Le misuriamo durante il sopralluogo e ti diciamo con sincerità se conviene.'],
  'costa' => ['La salsedine rovina i pannelli?', 'I pannelli sono fatti per stare all\'aperto, ma vicino al mare conviene usare fissaggi adatti e pulirli più spesso.'],
  'citta' => ['Abito in condominio: posso avere il fotovoltaico?', 'Sì, sul tetto comune o su una porzione assegnata. Ti aiutiamo a preparare le informazioni per l\'assemblea.'],
  'borgo' => ['Abito in centro storico: posso installare i pannelli?', 'Spesso sì, ma possono servire autorizzazioni. Le verifichiamo prima di tutto, insieme a te.'],
];

$out = [];
$slug = fn(string $n) => trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(strtr($n, ['à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u', "'" => '-']))), '-');
foreach ($Z as [$n, $prov, $ty, $near, $local]) {
    $k = 'fotovoltaico-' . $slug($n); $v = crc32($k) % 2; $t = $T[$ty][$v];
    $pv = $prov === $n ? 'e provincia' : "(provincia di $prov)";
    $nr = implode(', ', array_slice($near, 0, -1)) . ' e ' . end($near);
    $pics = $PICS[$ty]; $o = crc32($k) % 4; $pics = array_slice(array_merge(array_slice($pics, $o), array_slice($pics, 0, $o)), 0, 3);
    $out[$k] = [
        'kind' => 'citta', 'city' => $n, 'prov' => $prov, 'near' => $near, 'menu' => "Fotovoltaico $n",
        'title' => ($v ? "Fotovoltaico a $n – impianti e pannelli solari" : "Impianti fotovoltaici a $n – installazione pannelli solari") . ' | ETS Srls',
        'desc' => "Installazione di impianti fotovoltaici a $n $pv: pannelli solari, batterie di accumulo, pratiche e manutenzione. Sopralluogo e preventivo con prezzo bloccato.",
        'h1' => "Impianti fotovoltaici a $n",
        'lead' => $v ? "Pannelli solari e accumulo a $n e dintorni: progetto su misura, installazione e assistenza da un unico referente." : "Progettiamo e installiamo impianti fotovoltaici a $n, $nr, seguendoli anche dopo l'installazione.",
        'photo' => F . $pics[0] . '.webp',
        'p' => [$local, $t[0], $t[1], "Lavoriamo a $n e nei comuni vicini come $nr. Abbiamo sede a Imola e un solo referente, Mauro, ti segue dal sopralluogo all'assistenza."],
        'list' => $LIST[$ty], 'pics' => $pics,
        'faq' => [
            ["Fate sopralluoghi a $n?", "Sì. Concordiamo con te il giorno del sopralluogo a $n: guardiamo il tetto, le ombre e le tue bollette."],
            $Q[$ty],
            ['Il preventivo può cambiare dopo la firma?', 'No: il preventivo ha un prezzo bloccato, chiaro e senza costi nascosti.'],
        ],
    ];
}
return $out;
