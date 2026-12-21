<?php
/* Pagine dedicate a città e servizi: ognuna risponde a una ricerca precisa su Google. */
declare(strict_types=1);

const F = 'assets/img/lavori/';

$P = [
/* ---------------- CITTÀ ---------------- */
'fotovoltaico-imola' => [
  'kind' => 'citta', 'city' => 'Imola', 'menu' => 'Fotovoltaico Imola',
  'title' => 'Impianti fotovoltaici a Imola – installazione pannelli solari | ETS Srls',
  'desc' => 'Installatore di impianti fotovoltaici a Imola: pannelli solari, batterie di accumulo, manutenzione e pratiche. Sede in Via Ugo La Malfa 33. Sopralluogo e preventivo gratuito.',
  'h1' => 'Impianti fotovoltaici a Imola',
  'lead' => 'Siamo un installatore di Imola: progettiamo, montiamo e seguiamo nel tempo impianti fotovoltaici per case, condomini e aziende.',
  'photo' => F . 'impianto-fotovoltaico-casa-di-campagna-ets.webp',
  'p' => [
    'ETS Srls ha sede a Imola, in Via Ugo La Malfa 33. Per chi abita in città o nelle frazioni il sopralluogo è rapido: veniamo a vedere il tetto, controlliamo l\'esposizione e le ombre, e leggiamo con te le bollette per capire quanti kW ti servono davvero.',
    'Nell\'imolese si incontrano tetti molto diversi: coppi tradizionali sulle case di campagna, tegole sulle villette, lamiera su capannoni e magazzini. Per ognuno usiamo il sistema di fissaggio adatto, senza rompere le tegole e senza infiltrazioni.',
    'Dopo l\'installazione non sparisci dai nostri radar: ci occupiamo delle pratiche, del monitoraggio, della pulizia dei pannelli quando serve e di eventuali guasti. Hai un solo referente, Mauro, dall\'inizio alla fine.',
  ],
  'list' => ['Sopralluogo e studio di fattibilità', 'Impianti per casa, condominio e azienda', 'Batterie di accumulo e inverter ibridi', 'Pratiche e allaccio alla rete', 'Manutenzione, pulizia e monitoraggio'],
  'pics' => ['impianto-fotovoltaico-casa-di-campagna-ets', 'impianto-fotovoltaico-tetto-a-falda-ets', 'inverter-ibrido-con-batterie-di-accumulo-ets'],
  'faq' => [
    ['Fate sopralluoghi a Imola e nelle frazioni?', 'Sì. Essendo di Imola arriviamo in poco tempo in città e nelle frazioni, e anche nei comuni vicini come Castel San Pietro Terme, Dozza, Mordano e Casalfiumanese.'],
    ['Quanto tempo serve per installare un impianto?', 'Per un impianto domestico il montaggio richiede di solito pochi giorni. I tempi complessivi dipendono soprattutto dalle pratiche e dall\'allaccio alla rete: te li diciamo con il preventivo.'],
    ['Posso aggiungere le batterie a un impianto che ho già?', 'In molti casi sì. Controlliamo l\'inverter e l\'impianto esistente e ti diciamo se conviene aggiungere un accumulo o se serve un inverter ibrido.'],
  ],
],
'fotovoltaico-bologna' => [
  'kind' => 'citta', 'city' => 'Bologna', 'menu' => 'Fotovoltaico Bologna',
  'title' => 'Impianti fotovoltaici a Bologna e provincia – pannelli solari | ETS Srls',
  'desc' => 'Installazione di impianti fotovoltaici a Bologna e provincia: pannelli solari per casa e azienda, accumulo, manutenzione. Installatore con sede a Imola. Preventivo gratuito.',
  'h1' => 'Impianti fotovoltaici a Bologna e provincia',
  'lead' => 'Installiamo pannelli solari e sistemi di accumulo a Bologna e in tutta la provincia, con un unico referente dal sopralluogo all\'assistenza.',
  'photo' => F . 'fotovoltaico-tetto-con-comignoli-e-antenna-ets.webp',
  'p' => [
    'A Bologna capita spesso di lavorare su palazzine e tetti con comignoli, antenne e lucernari. Il progetto parte da qui: disponiamo i moduli in più gruppi per sfruttare ogni metro utile senza creare ombre tra un pannello e l\'altro.',
    'Nei condomini e negli edifici in centro possono servire permessi o il parere dell\'assemblea: ti aiutiamo a capire quali documenti servono prima di partire, così non ci sono sorprese a lavori iniziati.',
    'Da Imola raggiungiamo Bologna e i comuni della provincia, da San Lazzaro a Budrio, da Medicina a Castenaso. Dopo l\'installazione restiamo il tuo riferimento per controlli, pulizia e guasti.',
  ],
  'list' => ['Impianti su villette, palazzine e condomini', 'Progetti su tetti con ostacoli', 'Accumulo per usare l\'energia la sera', 'Assistenza sulle pratiche', 'Manutenzione e monitoraggio'],
  'pics' => ['fotovoltaico-tetto-con-comignoli-e-antenna-ets', 'impianto-fotovoltaico-due-tetti-ets', 'fotovoltaico-tetto-nuovo-tegole-ets'],
  'faq' => [
    ['Lavorate anche in condominio?', 'Sì. Valutiamo il tetto comune o le porzioni disponibili e ti aiutiamo a preparare le informazioni da portare in assemblea.'],
    ['Venite in tutta la provincia di Bologna?', 'Sì, lavoriamo in tutta la provincia. Per i comuni più lontani concordiamo con te il giorno del sopralluogo.'],
    ['Il mio tetto ha comignoli e antenna: si può fare?', 'Quasi sempre sì. Dividiamo i pannelli in più gruppi e scegliamo la posizione che dà più produzione con meno ombre.'],
  ],
],
'fotovoltaico-ravenna' => [
  'kind' => 'citta', 'city' => 'Ravenna', 'menu' => 'Fotovoltaico Ravenna',
  'title' => 'Impianti fotovoltaici a Ravenna e provincia – installazione pannelli | ETS Srls',
  'desc' => 'Pannelli solari e impianti fotovoltaici a Ravenna e provincia: case, aziende agricole, capannoni. Accumulo, pratiche e manutenzione. Preventivo gratuito.',
  'h1' => 'Impianti fotovoltaici a Ravenna e provincia',
  'lead' => 'Case di campagna, aziende agricole, capannoni: installiamo impianti fotovoltaici in tutta la provincia di Ravenna.',
  'photo' => F . 'fotovoltaico-casa-rurale-ets.webp',
  'p' => [
    'La provincia di Ravenna ha tanta campagna e tante case con tetti lunghi e ben esposti: sono le condizioni ideali per un impianto fotovoltaico che copra buona parte dei consumi di casa.',
    'Sulle case rurali con coppi vecchi lavoriamo con attenzione: ancoriamo i binari sotto i coppi esistenti e, quando serve, usiamo una piattaforma aerea per non camminare sulla copertura.',
    'Seguiamo anche aziende agricole e capannoni, dove i consumi di giorno sono alti e il fotovoltaico si ripaga più in fretta. Dalla provincia di Ravenna a Lugo, Faenza e Cervia, il referente resta lo stesso.',
  ],
  'list' => ['Impianti per case di campagna e casali', 'Fotovoltaico per aziende agricole', 'Installazione con piattaforma aerea', 'Batterie di accumulo', 'Pulizia e manutenzione dei pannelli'],
  'pics' => ['fotovoltaico-casa-rurale-ets', 'impianto-fotovoltaico-casa-di-campagna-ets', 'pulizia-pannelli-fotovoltaici-ets'],
  'faq' => [
    ['Fate impianti per aziende agricole?', 'Sì. Valutiamo i consumi dell\'azienda e i tetti disponibili, anche di stalle, magazzini e capannoni.'],
    ['Il mio tetto in coppi è vecchio: si può installare?', 'Prima controlliamo lo stato della copertura. Se è in buone condizioni ancoriamo i binari senza rompere i coppi; se va sistemata, te lo diciamo prima.'],
    ['Ogni quanto vanno puliti i pannelli in campagna?', 'Dipende da polvere, pollini e uccelli. Con il monitoraggio vediamo quando la produzione cala e interveniamo solo quando serve.'],
  ],
],
'fotovoltaico-faenza' => [
  'kind' => 'citta', 'city' => 'Faenza', 'menu' => 'Fotovoltaico Faenza',
  'title' => 'Impianti fotovoltaici a Faenza – pannelli solari e accumulo | ETS Srls',
  'desc' => 'Installazione di pannelli solari a Faenza: impianti fotovoltaici su misura, batterie di accumulo, pratiche e assistenza. Installatore a 20 minuti, sede a Imola. Preventivo gratuito.',
  'h1' => 'Impianti fotovoltaici a Faenza',
  'lead' => 'A circa venti minuti dalla nostra sede di Imola: progettiamo e installiamo impianti fotovoltaici a Faenza e nei dintorni.',
  'photo' => F . 'impianto-fotovoltaico-full-black-due-falde-ets.webp',
  'p' => [
    'A Faenza molte case hanno tetti a più falde. Spesso conviene dividere l\'impianto su due lati, per esempio est e ovest: si produce energia dal mattino fino al tardo pomeriggio, proprio quando in casa si consuma di più.',
    'Chi tiene all\'estetica può scegliere moduli full black, tutti neri, che si notano meno sul tetto e stanno bene sia sui coppi sia sulle tegole.',
    'Ci occupiamo noi anche di pratiche, allaccio e assistenza nel tempo. E se hai già un impianto, possiamo controllarlo, pulirlo o aggiungere le batterie.',
  ],
  'list' => ['Impianti su due falde est-ovest', 'Moduli full black', 'Batterie di accumulo', 'Pratiche e allaccio', 'Controllo di impianti esistenti'],
  'pics' => ['impianto-fotovoltaico-full-black-due-falde-ets', 'moduli-fotovoltaici-total-black-tetto-coppi-ets', 'fotovoltaico-tetto-in-coppi-due-campi-ets'],
  'faq' => [
    ['Conviene mettere i pannelli su due falde?', 'Spesso sì: con due lati la produzione è distribuita su più ore della giornata e si usa più energia direttamente in casa.'],
    ['I pannelli full black producono meno?', 'Le differenze dipendono dal modello. Ti proponiamo moduli che uniscono una buona resa all\'aspetto che preferisci.'],
    ['Seguite impianti installati da altri?', 'Sì, possiamo fare controlli, pulizia e manutenzione anche su impianti che non abbiamo installato noi.'],
  ],
],
'fotovoltaico-lugo' => [
  'kind' => 'citta', 'city' => 'Lugo', 'menu' => 'Fotovoltaico Lugo',
  'title' => 'Impianti fotovoltaici a Lugo e Bassa Romagna | ETS Srls',
  'desc' => 'Pannelli solari a Lugo e nella Bassa Romagna: impianti fotovoltaici per casa, azienda e campagna, accumulo e manutenzione. Preventivo gratuito.',
  'h1' => 'Impianti fotovoltaici a Lugo e nella Bassa Romagna',
  'lead' => 'Da Lugo a Bagnacavallo, da Cotignola a Massa Lombarda: impianti fotovoltaici progettati sulla tua casa e sui tuoi consumi.',
  'photo' => F . 'impianto-fotovoltaico-tetto-a-falda-ets.webp',
  'p' => [
    'La Bassa Romagna è pianura aperta e soleggiata: i tetti hanno raramente ombre di colline o palazzi alti, e un impianto ben orientato rende molto bene.',
    'Per le famiglie che consumano soprattutto la sera proponiamo l\'accumulo: le batterie conservano l\'energia prodotta di giorno e la restituiscono quando torni a casa.',
    'Lavoriamo sia su abitazioni sia su capannoni e aziende agricole. Ti seguiamo anche dopo, con controlli, pulizia dei pannelli e gestione dei guasti.',
  ],
  'list' => ['Impianti per casa e azienda', 'Accumulo per i consumi serali', 'Fotovoltaico su capannoni', 'Pratiche e allaccio', 'Assistenza dopo l\'installazione'],
  'pics' => ['impianto-fotovoltaico-tetto-a-falda-ets', 'inverter-e-batteria-accumulo-fotovoltaico-ets', 'impianto-fotovoltaico-tetto-in-lamiera-ets'],
  'faq' => [
    ['Arrivate anche nei comuni della Bassa Romagna?', 'Sì, lavoriamo a Lugo e in tutti i comuni vicini. Concordiamo con te il giorno del sopralluogo.'],
    ['Mi conviene l\'accumulo?', 'Dipende da quando consumi. Se usi molta energia la sera o nel weekend, le batterie aumentano molto l\'energia che usi direttamente.'],
    ['Fate impianti sui capannoni?', 'Sì, anche su lamiera grecata, con staffe adatte al tipo di copertura.'],
  ],
],
'fotovoltaico-forli' => [
  'kind' => 'citta', 'city' => 'Forlì', 'menu' => 'Fotovoltaico Forlì',
  'title' => 'Impianti fotovoltaici a Forlì e Cesena – pannelli solari | ETS Srls',
  'desc' => 'Installazione di impianti fotovoltaici a Forlì, Cesena e provincia: pannelli solari, batterie di accumulo, pratiche e manutenzione. Preventivo gratuito.',
  'h1' => 'Impianti fotovoltaici a Forlì e Cesena',
  'lead' => 'Pannelli solari e sistemi di accumulo a Forlì, Cesena e nei comuni della provincia, con preventivo chiaro e prezzo bloccato.',
  'photo' => F . 'fotovoltaico-villetta-con-giardino-ets.webp',
  'p' => [
    'Per una villetta o una casa con giardino a Forlì l\'impianto si progetta partendo dalle bollette: guardiamo quanta energia usi e in quali ore, poi scegliamo il numero di pannelli e se aggiungere le batterie.',
    'Il preventivo che ricevi ha un prezzo bloccato: quello che firmi è quello che paghi, senza voci che spuntano a lavori finiti.',
    'Montiamo l\'impianto con linea vita e protezioni, ci occupiamo delle pratiche e restiamo a disposizione per controlli, pulizia e guasti.',
  ],
  'list' => ['Progetto basato sulle tue bollette', 'Prezzo bloccato e trasparente', 'Installazione in sicurezza', 'Accumulo e inverter ibridi', 'Assistenza nel tempo'],
  'pics' => ['fotovoltaico-villetta-con-giardino-ets', 'installazione-fotovoltaico-in-sicurezza-ponteggio-ets', 'batteria-di-accumulo-fotovoltaico-ets'],
  'faq' => [
    ['Cosa serve per il preventivo?', 'Bastano le ultime bollette della luce e qualche foto del tetto. Poi fissiamo il sopralluogo.'],
    ['Il prezzo può cambiare dopo la firma?', 'No: il preventivo ha un prezzo bloccato, chiaro e senza costi nascosti.'],
    ['Lavorate anche a Cesena?', 'Sì, in tutta la provincia di Forlì-Cesena.'],
  ],
],
'fotovoltaico-castel-san-pietro-terme' => [
  'kind' => 'citta', 'city' => 'Castel San Pietro Terme', 'menu' => 'Fotovoltaico Castel San Pietro Terme',
  'title' => 'Impianti fotovoltaici a Castel San Pietro Terme e Dozza | ETS Srls',
  'desc' => 'Pannelli solari a Castel San Pietro Terme, Dozza e Medicina: impianti fotovoltaici, accumulo, pratiche e manutenzione. Installatore a pochi minuti, sede a Imola. Preventivo gratuito.',
  'h1' => 'Impianti fotovoltaici a Castel San Pietro Terme',
  'lead' => 'Siamo a pochi minuti: impianti fotovoltaici a Castel San Pietro Terme, Dozza, Medicina e nelle colline vicine.',
  'photo' => F . 'impianto-fotovoltaico-casa-in-collina-ets.webp',
  'p' => [
    'Tra pianura e prime colline, le case di questa zona hanno esposizioni molto diverse. Durante il sopralluogo misuriamo l\'orientamento del tetto e le ombre di alberi e rilievi, per non installare pannelli dove renderebbero poco.',
    'Nelle case in collina il tetto è spesso in coppi: disponiamo i moduli su più file seguendo la copertura, lasciando liberi comignoli e lucernari.',
    'Essendo vicini, interveniamo in fretta anche per controlli e guasti. È uno dei vantaggi di scegliere un installatore della zona.',
  ],
  'list' => ['Sopralluogo rapido', 'Impianti su case in collina', 'Studio di ombre e orientamento', 'Accumulo', 'Interventi veloci in caso di guasto'],
  'pics' => ['impianto-fotovoltaico-casa-in-collina-ets', 'fotovoltaico-tetto-con-lucernario-ets', 'ampliamento-impianto-fotovoltaico-ets'],
  'faq' => [
    ['La mia casa è in collina, conviene il fotovoltaico?', 'Dipende dall\'esposizione e dalle ombre. Le misuriamo durante il sopralluogo e ti diciamo con sincerità se conviene.'],
    ['Potete ampliare un impianto esistente?', 'Sì, valutiamo se aggiungere pannelli o batterie all\'impianto che hai già.'],
    ['Quanto ci mettete a intervenire per un guasto?', 'Essendo a pochi minuti da Imola, possiamo intervenire in tempi brevi.'],
  ],
],

/* ---------------- SERVIZI ---------------- */
'batterie-di-accumulo-fotovoltaico' => [
  'kind' => 'servizio', 'menu' => 'Batterie di accumulo',
  'title' => 'Batterie di accumulo per fotovoltaico – installazione | ETS Srls',
  'desc' => 'Batterie di accumulo per impianti fotovoltaici: usa di sera l\'energia prodotta di giorno. Installazione con inverter ibrido, anche su impianti esistenti. Imola e tutta Italia. Preventivo gratuito.',
  'h1' => 'Batterie di accumulo per il fotovoltaico',
  'lead' => 'Le batterie conservano l\'energia che i pannelli producono di giorno, così la usi la sera e compri meno corrente dalla rete.',
  'photo' => F . 'inverter-ibrido-con-batterie-di-accumulo-ets.webp',
  'p' => [
    'Senza batterie, l\'energia che non consumi mentre c\'è il sole va in rete. Con un sistema di accumulo resta a casa tua: la sera, quando cucini, lavi o accendi le luci, usi l\'energia prodotta durante il giorno.',
    'Secondo alcuni studi del settore, con i soli pannelli sul tetto si usa direttamente il 35-40% dell\'energia prodotta, mentre con un sistema di accumulo la quota può arrivare fino al 90%.',
    'Installiamo batterie al litio modulari con inverter ibrido, ordinate a parete e collegate a un quadro di protezione. Possiamo aggiungerle a un impianto nuovo o, in molti casi, a uno che hai già.',
  ],
  'list' => ['Batterie al litio modulari', 'Inverter ibridi', 'Accumulo su impianti esistenti', 'Quadro di protezione e cablaggi ordinati', 'Monitoraggio dall\'app'],
  'pics' => ['inverter-ibrido-con-batterie-di-accumulo-ets', 'inverter-e-batteria-accumulo-fotovoltaico-ets', 'batteria-di-accumulo-fotovoltaico-ets'],
  'faq' => [
    ['Quanto deve essere grande la batteria?', 'Dipende da quanta energia usi la sera e la notte. La calcoliamo sulle tue bollette, così non paghi capacità che non useresti.'],
    ['Posso aggiungere le batterie dopo?', 'Spesso sì. Se l\'inverter non è adatto, valutiamo un inverter ibrido o un sistema di accumulo dedicato.'],
    ['Le batterie rientrano nelle detrazioni?', 'In genere sì, se sono installate insieme all\'impianto o integrate in esso. Ti spieghiamo le regole in vigore al momento del preventivo.'],
  ],
],
'manutenzione-pulizia-pannelli-fotovoltaici' => [
  'kind' => 'servizio', 'menu' => 'Manutenzione e pulizia pannelli',
  'title' => 'Manutenzione e pulizia pannelli fotovoltaici – assistenza guasti | ETS Srls',
  'desc' => 'Manutenzione impianti fotovoltaici: pulizia pannelli solari, controllo efficienza, monitoraggio, gestione guasti e garanzie. Anche su impianti installati da altri. Preventivo gratuito.',
  'h1' => 'Manutenzione e pulizia dei pannelli fotovoltaici',
  'lead' => 'Un impianto sporco o con un guasto produce meno senza che tu te ne accorga. Lo controlliamo, lo puliamo e lo rimettiamo in forma.',
  'photo' => F . 'pulizia-pannelli-fotovoltaici-ets.webp',
  'p' => [
    'Polvere, pollini, foglie e uccelli lasciano sui pannelli uno strato che blocca parte della luce. La pulizia va fatta con acqua e strumenti adatti, senza detergenti aggressivi e senza graffiare il vetro.',
    'Con il monitoraggio teniamo d\'occhio la produzione: se cala in modo anomalo cerchiamo la causa, che sia sporco, un connettore, una stringa o l\'inverter.',
    'In caso di componenti difettosi ci occupiamo noi delle pratiche di garanzia con i produttori. Interveniamo anche su impianti installati da altre aziende.',
  ],
  'list' => ['Pulizia dei pannelli', 'Controllo dell\'efficienza', 'Monitoraggio della produzione', 'Ricerca e riparazione guasti', 'Pratiche di garanzia'],
  'pics' => ['pulizia-pannelli-fotovoltaici-ets', 'montaggio-modulo-fotovoltaico-cablaggio-ets', 'impianto-fotovoltaico-tetto-in-lamiera-ets'],
  'faq' => [
    ['Ogni quanto vanno puliti i pannelli?', 'Non c\'è una regola fissa: dipende dalla zona e dall\'inclinazione. Il monitoraggio ci dice quando la produzione cala e conviene intervenire.'],
    ['Il mio impianto produce meno: cosa può essere?', 'Sporco, ombre nuove, un connettore, una stringa o l\'inverter. Facciamo un controllo e ti diciamo la causa prima di intervenire.'],
    ['Seguite impianti di altri installatori?', 'Sì, facciamo manutenzione e riparazioni anche su impianti che non abbiamo installato noi.'],
  ],
],
'fotovoltaico-aziende' => [
  'kind' => 'servizio', 'menu' => 'Fotovoltaico per aziende',
  'title' => 'Fotovoltaico per aziende e capannoni – impianti su misura | ETS Srls',
  'desc' => 'Impianti fotovoltaici per aziende, negozi e capannoni: riduci i costi dell\'energia nelle ore di lavoro. Progetto su misura, installazione su lamiera, pratiche e assistenza. Preventivo gratuito.',
  'h1' => 'Fotovoltaico per aziende e capannoni',
  'lead' => 'Le aziende consumano soprattutto di giorno, quando i pannelli producono: per questo il fotovoltaico è uno degli investimenti più convenienti per un\'impresa.',
  'photo' => F . 'impianto-fotovoltaico-tetto-in-lamiera-ets.webp',
  'p' => [
    'In un\'azienda, negozio o ufficio i consumi sono concentrati nelle ore di luce: gran parte dell\'energia prodotta viene usata subito, senza bisogno di batterie.',
    'Installiamo impianti su capannoni in lamiera grecata, tetti piani e coperture a falda, con staffe adatte al tipo di copertura e lavorando sempre con ponteggi, reti e linee vita.',
    'Partiamo dai consumi orari dell\'azienda per dimensionare l\'impianto, poi seguiamo pratiche, allaccio, monitoraggio e manutenzione. Un solo referente per tutto.',
  ],
  'list' => ['Studio dei consumi aziendali', 'Impianti su lamiera e tetti piani', 'Installazione in sicurezza', 'Pratiche e allaccio', 'Monitoraggio e manutenzione'],
  'pics' => ['impianto-fotovoltaico-tetto-in-lamiera-ets', 'installazione-fotovoltaico-in-sicurezza-ponteggio-ets', 'impianto-fotovoltaico-tetto-a-falda-ets'],
  'faq' => [
    ['Il fotovoltaico conviene a un\'azienda?', 'Di solito molto, perché si consuma di giorno. Con i tuoi consumi orari ti mostriamo quanta energia useresti direttamente.'],
    ['Installate su capannoni in lamiera?', 'Sì, con staffe specifiche per lamiera grecata che non compromettono la tenuta della copertura.'],
    ['Lavorate solo in Emilia-Romagna?', 'Abbiamo sede a Imola, ma per le aziende lavoriamo in tutta Italia.'],
  ],
],
'quanto-costa-impianto-fotovoltaico' => [
  'kind' => 'servizio', 'menu' => 'Quanto costa il fotovoltaico',
  'title' => 'Impianto fotovoltaico: prezzi 2026 da 5.500 € (3 kW) – Preventivo gratuito | ETS Srls',
  'desc' => 'Quanto costa il fotovoltaico nel 2026: prezzi medi di mercato da 5.500 € per 3 kW, da 9.000 € per 6 kW, batterie da 3.000 €. Preventivo gratuito e prezzo bloccato con ETS Srls.',
  'h1' => 'Quanto costa un impianto fotovoltaico nel 2026',
  'h2' => 'Prezzi medi e cosa incide sul costo',
  'lead' => 'Prezzi medi di mercato da 5.500 € per un 3 kW. Qui trovi i costi per potenza, le batterie e quanto si risparmia. Il tuo preventivo è gratuito e a prezzo bloccato.',
  'photo' => F . 'impianto-fotovoltaico-tetto-a-falda-ets.webp',
  'p' => [
    'Il prezzo di un impianto fotovoltaico dipende soprattutto da tre cose: la potenza in kW, la presenza delle batterie di accumulo e il tipo di tetto. Qui sotto trovi i prezzi medi chiavi in mano pubblicati dai comparatori di settore nel 2026, per farti un\'idea prima del preventivo.',
    'Per una famiglia di 2-3 persone di solito basta un impianto da 3 kW, per 4-6 persone si sale verso i 6 kW. Le batterie si aggiungono quando si consuma molto la sera: secondo le stime di mercato, un accumulo da 3-5 kWh costa tra 3.000 e 5.500 euro, uno da 6-8 kWh tra 5.000 e 8.000 euro.',
    'Il risparmio cambia con i consumi: secondo le stime di settore un impianto da 3 kW può far risparmiare 600-800 euro l\'anno, uno da 6 kW fino a circa 1.800 euro. Sulla prima casa, per le spese del 2026, metà della spesa torna indietro con la detrazione del 50% in dieci anni.',
    'I prezzi medi servono per orientarsi, ma il costo vero dipende dalla tua casa. Per questo il nostro preventivo è gratuito, parte da un sopralluogo e ha un prezzo bloccato: quello che firmi è quello che paghi.',
  ],
  'table' => ['Potenza (senza accumulo)', 'Per chi', 'Prezzo medio chiavi in mano', [
    ['3 kW', 'Famiglia di 2-3 persone', 'da 5.500 a 8.500 €'],
    ['4 kW', 'Famiglia di 3-4 persone', 'da 7.000 a 11.000 €'],
    ['6 kW', 'Famiglia di 4-6 persone, villetta', 'da 9.000 a 14.000 €'],
  ]],
  'note' => 'Prezzi medi di mercato 2026, IVA inclusa, rilevati da comparatori di settore (Selectra, giugno 2026; Enpal, febbraio 2026; Money.it, settembre 2026). Non sono il listino di ETS Srls: il prezzo del tuo impianto lo trovi nel preventivo.',
  'list' => ['Preventivo gratuito', 'Sopralluogo e lettura delle bollette', 'Prezzo bloccato, senza costi nascosti', 'Pratiche per la detrazione', 'Assistenza dopo l\'installazione'],
  'pics' => ['impianto-fotovoltaico-tetto-a-falda-ets', 'inverter-ibrido-con-batterie-di-accumulo-ets', 'impianto-fotovoltaico-full-black-due-falde-ets'],
  'faq' => [
    ['Quanto costa un impianto da 3 kW?', 'In media tra 5.500 e 8.500 euro chiavi in mano senza batterie, secondo i comparatori di settore. Il prezzo preciso lo diamo dopo il sopralluogo.'],
    ['Quanto costano le batterie di accumulo?', 'Secondo le stime di mercato 2026, da 3.000 a 5.500 euro per 3-5 kWh e da 5.000 a 8.000 euro per 6-8 kWh.'],
    ['In quanti anni si ripaga?', 'Dipende da consumi, potenza e detrazione. Con la detrazione del 50% sulla prima casa i tempi si accorciano molto: te lo calcoliamo sulle tue bollette.'],
  ],
],
'bonus-fotovoltaico' => [
  'kind' => 'servizio', 'menu' => 'Bonus fotovoltaico',
  'title' => 'Bonus fotovoltaico 2026: detrazione 50% per pannelli e batterie | ETS Srls',
  'desc' => 'Bonus fotovoltaico 2026: detrazione del 50% sulla prima casa e del 36% sugli altri immobili, anche per le batterie di accumulo. Cosa sapere prima di installare. Preventivo gratuito.',
  'h1' => 'Bonus fotovoltaico: le detrazioni per pannelli e batterie',
  'lead' => 'Per chi installa nel 2026 la detrazione resta del 50% sulla prima casa. Ecco le regole principali, in parole semplici.',
  'photo' => F . 'fotovoltaico-tetto-nuovo-tegole-ets.webp',
  'p' => [
    'Per le abitazioni il bonus fotovoltaico passa dal bonus ristrutturazioni. Per le spese sostenute nel 2026 la detrazione è del 50% sull\'abitazione principale e del 36% su seconde case e altri immobili, con un tetto di spesa di 96.000 euro per unità immobiliare.',
    'La detrazione si recupera in dieci rate annuali uguali nella dichiarazione dei redditi. Per esempio, su 10.000 euro di spesa per la prima casa recuperi 5.000 euro in dieci anni, cioè 500 euro all\'anno.',
    'Anche le batterie di accumulo rientrano nella detrazione quando sono installate insieme all\'impianto fotovoltaico o integrate in esso. Per non perdere il beneficio servono il bonifico parlante e la comunicazione all\'ENEA quando richiesta. Dal 2027 è previsto un calo delle percentuali: per questo chi sta valutando l\'impianto fa bene a informarsi subito.',
  ],
  'list' => ['50% sulla prima casa (spese 2026)', '36% su seconde case e altri immobili', 'Tetto di spesa 96.000 € per immobile', 'Recupero in 10 rate annuali', 'Batterie incluse se installate con l\'impianto'],
  'pics' => ['fotovoltaico-tetto-nuovo-tegole-ets', 'inverter-ibrido-con-batterie-di-accumulo-ets', 'impianto-fotovoltaico-full-black-due-falde-ets'],
  'note' => 'Informazioni generali aggiornate a dicembre 2026, non sono una consulenza fiscale. Le regole possono cambiare: verifica sempre con il tuo commercialista o CAF prima di firmare.',
  'faq' => [
    ['Chi può avere la detrazione del 50%?', 'Chi installa l\'impianto sull\'abitazione principale e ha un\'imposta IRPEF su cui detrarre. Sugli altri immobili la detrazione è del 36%.'],
    ['Come si paga per non perdere il bonus?', 'Con bonifico parlante, che riporta la causale della detrazione, il codice fiscale di chi detrae e la partita IVA dell\'installatore.'],
    ['Cosa cambia dal 2027?', 'È previsto un calo delle percentuali. Al momento del preventivo ti diciamo quali regole valgono in quel momento.'],
  ],
],
];

/* provincia delle città scritte a mano */
foreach (['fotovoltaico-imola' => 'Bologna', 'fotovoltaico-bologna' => 'Bologna', 'fotovoltaico-castel-san-pietro-terme' => 'Bologna', 'fotovoltaico-ravenna' => 'Ravenna', 'fotovoltaico-faenza' => 'Ravenna', 'fotovoltaico-lugo' => 'Ravenna', 'fotovoltaico-forli' => 'Forlì-Cesena'] as $k => $v) { $P[$k]['prov'] = $v; $P[$k]['main'] = true; }
$P += require __DIR__ . '/zone.php';
$P['zone-servite'] = ['kind' => 'hub', 'menu' => 'Zone servite',
  'title' => 'Zone servite: impianti fotovoltaici in Emilia-Romagna e in tutta Italia | ETS Srls',
  'desc' => 'Tutti i comuni dove installiamo impianti fotovoltaici e batterie di accumulo: province di Bologna, Ravenna, Forlì-Cesena, Rimini, Ferrara e Modena. Per le aziende, tutta Italia. Preventivo gratuito.',
  'h1' => 'Dove installiamo impianti fotovoltaici',
  'lead' => 'Abbiamo sede a Imola e lavoriamo in tutta l\'Emilia-Romagna. Per le aziende, anche nel resto d\'Italia. Scegli il tuo comune.',
  'photo' => F . 'impianto-fotovoltaico-tetto-a-falda-ets.webp'];
return $P;
