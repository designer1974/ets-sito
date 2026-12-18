<?php
/* Contenuti iniziali, ripresi dal sito attuale di ETS Srls. Dopo la prima pubblicazione vale il file salvato dall'editor. */
$i = 'assets/img/';
return [
    'theme' => ['primary' => '#1f8a3b', 'accent' => '#3fb24a', 'dark' => '#13241b', 'soft' => '#f2f4ec', 'head' => 'montserrat', 'body' => 'figtree', 'size' => 100],
    'seo' => [
        'title' => 'Fotovoltaico e risparmio energetico a Imola | ETS Srls',
        'desc' => 'Impianti fotovoltaici su misura a Imola: studio di fattibilità, installazione, manutenzione e pratiche. Prezzo bloccato e trasparente. Parla con Mauro.',
        'image' => $i . 'condivisione.jpg', 'verify' => '', 'index' => false, 'ga' => '',
        'keywords' => 'fotovoltaico Imola, impianti fotovoltaici Imola, pannelli solari Imola, installazione impianto fotovoltaico, manutenzione impianto fotovoltaico, pulizia pannelli solari, monitoraggio impianto fotovoltaico, assistenza fotovoltaico, gestione guasti fotovoltaico, pratiche fotovoltaico, risparmio energetico, energia solare, fotovoltaico Bologna, fotovoltaico per aziende, fotovoltaico per casa',
        'areas' => 'Imola, Castel San Pietro Terme, Dozza, Mordano, Casalfiumanese, Medicina, Faenza, Lugo, Bologna e provincia',
    ],
    'header' => [
        'logo' => $i . 'logo.webp',
        'links' => [
            ['text' => 'Chi siamo', 'href' => '#chi-siamo'], ['text' => 'Servizi', 'href' => '#servizi'],
            ['text' => 'A chi ci rivolgiamo', 'href' => '#a-chi-ci-rivolgiamo'], ['text' => 'Domande', 'href' => '#domande'], ['text' => 'Contatti', 'href' => '#contatti'],
        ],
        'cta' => ['text' => 'Chiama', 'href' => 'tel:+393474209231'],
    ],
    'hero' => [
        'mode' => 'video', 'video' => $i . 'campo-solare.mp4', 'poster' => $i . 'campo-solare.webp', 'photo' => $i . 'tetto1.webp',
        'slides' => [$i . 'tetto1.webp', $i . 'inverter.webp', $i . 'campo-solare.webp', $i . 'tetto2.webp'], 'seconds' => 6, 'shade' => 48, 'hideText' => true, 'hideAfter' => 7,
        'title' => 'Soluzioni per il risparmio energetico',
        'text' => 'Impianti fotovoltaici studiati su misura, installati e seguiti nel tempo. Con un prezzo bloccato, chiaro e trasparente.',
        'cta' => ['text' => 'Richiedi uno studio di fattibilità', 'href' => '#contatti'],
        'cta2' => ['text' => 'Scrivi su WhatsApp', 'href' => 'https://wa.me/393474209231'],
    ],
    'sections' => [
        ['type' => 'stats', 'anchor' => 'numeri', 'on' => true, 'bg' => '#13241b', 'items' => [
            ['n' => '3.500', 'text' => 'clienti soddisfatti'], ['n' => '5.000+', 'text' => 'pannelli installati'], ['n' => '20+', 'text' => 'collaboratori esperti'],
        ]],
        ['type' => 'about', 'anchor' => 'chi-siamo', 'on' => true, 'bg' => '#ffffff', 'image' => $i . 'tetto3.webp', 'alt' => 'Pannelli fotovoltaici installati su un tetto in lamiera',
            'title' => 'Dai valore ai tuoi soldi',
            'text' => "Una realtà emergente con una solida base di tecnici e impiegati esperti e competenti, diretta da Mauro, professionista con oltre 20 anni di esperienza nel settore, che coordina e guida con successo ogni fase del processo, dalla progettazione alla realizzazione finale.",
            'items' => [
                ['title' => 'Offriamo servizi a 360 gradi', 'text' => "Per supportare i clienti nella realizzazione dell'autonomia energetica, con soluzioni personalizzate per riscaldamento, acqua calda, elettricità e climatizzazione."],
                ['title' => 'Mauro lavora a stretto contatto', 'text' => 'Con i clienti, per definire i bisogni, garantire la fattibilità e fornire soluzioni personalizzate, con risultati adeguati e compatibili con ogni budget.'],
            ]],
        ['type' => 'services', 'anchor' => 'servizi', 'on' => true, 'bg' => '#f2f4ec', 'title' => 'I nostri servizi', 'text' => 'Il lavoro non finisce con l\'installazione: ci occupiamo dell\'impianto anche dopo.', 'items' => [
            ['title' => 'Manutenzione ordinaria', 'text' => "Ci occupiamo della pulizia dei pannelli, quando necessaria, e del controllo periodico dell'efficienza dell'impianto.", 'image' => $i . 'tetto1.webp', 'alt' => 'Pannelli fotovoltaici su un tetto a Imola'],
            ['title' => 'Monitoraggio costante', 'text' => "Monitoriamo costantemente l'impianto per prevenire anomalie e garantire sempre le massime prestazioni.", 'image' => $i . 'inverter.webp', 'alt' => 'Inverter e quadro elettrico di un impianto fotovoltaico'],
            ['title' => 'Gestione garanzie', 'text' => 'Gestiamo per te tutte le pratiche di garanzia in caso di componenti difettosi o danneggiati.', 'image' => $i . 'tetto2.webp', 'alt' => 'File di pannelli solari con vista sulla campagna'],
            ['title' => 'Gestione guasti e malfunzionamenti', 'text' => "Se l'impianto si ferma o rende meno, cerchiamo la causa e seguiamo la riparazione.", 'image' => $i . 'tetto3.webp', 'alt' => 'Pannelli fotovoltaici visti da vicino'],
            ['title' => 'Assistenza burocratica', 'text' => "Seguiamo con te i documenti e le pratiche legate all'impianto.", 'image' => $i . 'tegole.webp', 'alt' => 'Pannelli installati su un tetto in tegole'],
        ]],
        ['type' => 'audience', 'anchor' => 'a-chi-ci-rivolgiamo', 'on' => true, 'bg' => '#1b7016', 'title' => 'A chi ci rivolgiamo',
            'text' => 'Offriamo soluzioni affidabili e personalizzate, sia in ambito residenziale che professionale, a chi desidera interventi efficienti, sicuri e duraturi.',
            'items' => [
                ['title' => 'Privati', 'text' => 'Famiglie che vogliono più autonomia energetica in casa.'],
                ['title' => 'Attività commerciali', 'text' => 'Negozi, uffici e studi professionali.'],
                ['title' => 'Piccole e medie imprese', 'text' => 'Aziende e realtà imprenditoriali.'],
            ],
            'note' => "Ogni studio di fattibilità viene elaborato su misura, partendo dalle reali esigenze del cliente e da un'analisi tecnica dettagliata degli interventi necessari. Garantiamo un prezzo bloccato, chiaro e trasparente, senza costi nascosti né sorprese, assicurando sempre la massima qualità e il rispetto delle tempistiche concordate."],
        ['type' => 'faq', 'anchor' => 'domande', 'on' => true, 'bg' => '#ffffff', 'title' => 'Domande e risposte', 'text' => "Sfrutta il sole, acquista l'energia solare oggi stesso.", 'items' => [
            ['title' => 'Offrite soluzioni personalizzate?', 'text' => 'Sì. Ogni progetto viene studiato su misura in base alle reali esigenze del cliente, al tipo di immobile e al budget disponibile.'],
            ['title' => "Chi segue il progetto dall'inizio alla fine?", 'text' => 'Mauro, con oltre 20 anni di esperienza nel settore, coordina ogni fase: dalla progettazione alla realizzazione finale.'],
            ['title' => 'Vi occupate anche delle pratiche burocratiche?', 'text' => "Sì. L'assistenza burocratica è uno dei nostri servizi."],
            ['title' => "È inclusa l'assistenza dopo l'installazione?", 'text' => "Sì. Seguiamo l'impianto con monitoraggio, manutenzione, gestione dei guasti e delle garanzie."],
        ]],
        ['type' => 'reviews', 'anchor' => 'testimonianze', 'on' => true, 'bg' => '#f2f4ec', 'title' => 'I nostri clienti soddisfatti', 'items' => [
            ['text' => "Dallo studio di fattibilità all'installazione finale, tutto è stato chiaro e trasparente. Prezzi bloccati, assistenza inclusa e grande attenzione al cliente. Consigliatissimi.", 'name' => ''],
            ['text' => "Dopo l'installazione ci sentiamo davvero tranquilli: monitoraggio costante, assistenza rapida e nessuna preoccupazione. Un servizio completo che fa davvero la differenza.", 'name' => ''],
        ]],
        ['type' => 'contact', 'anchor' => 'contatti', 'on' => true, 'bg' => '#13241b', 'title' => 'Parliamo della prossima sfida solare',
            'text' => 'Raccontaci che immobile hai e cosa vorresti ottenere. Ti richiamiamo noi.',
            'phone' => '347 420 9231', 'address' => 'Via Ugo La Malfa, 33, 40026 Imola BO, Italia',
            'items' => [
                ['title' => 'Informazioni', 'text' => 'info@etssrls.it'], ['title' => 'Tecnico', 'text' => 'tecnico@etssrls.it'],
                ['title' => 'Commerciale', 'text' => 'commerciale@etssrls.it'], ['title' => 'Amministrazione', 'text' => 'amministrazione@etssrls.it'],
                ['title' => 'Mauro', 'text' => 'mauro@etssrls.it'],
            ]],
    ],
    'footer' => ['bg' => '#ffffff', 'text' => "ETS Srls, Via Ugo La Malfa 33, 40026 Imola (BO)\nP. IVA 04253881207", 'copy' => 'Tutti i diritti riservati.', 'facebook' => '', 'instagram' => ''],
    'settings' => ['whatsapp' => '393474209231', 'notify' => ''],
];
