<?php
// Testi della pagina prodotto Quality Reporting Hub 360 (fonte: documento IBS Lab "Testi completi")
return [
    'title' => 'Quality Reporting Hub 360 per il reporting regolamentare',
    'subtitle' => 'Conosci lo stato di salute delle vostre segnalazioni?',
    'intro' => [
        'Quality Reporting Hub 360 (QRH360) è la piattaforma di compliance finanziaria di IBS Lab per banche e intermediari finanziari che gestiscono segnalazioni EMIR, SFTR e MiFIR. Offre ai team di Compliance e Operations un unico ambiente per controllare i dati prima dell’invio, monitorare i flussi, analizzare gli scarti e consultare lo storico delle verifiche.',
        'Quando i dati provengono da più sistemi, ricostruire l’origine di un errore può richiedere verifiche su fonti diverse. Quality Reporting Hub 360 collega i controlli, le segnalazioni e i relativi esiti, così il team può capire quali flussi richiedono attenzione e dove intervenire.',
    ],
    'cta' => 'Richiedi una demo',

    'doubt_title' => 'Il costo del dubbio nel reporting regolamentare',
    'doubt_intro' => 'Con requisiti come quelli di EMIR Refit, anche un processo di invio funzionante può lasciare aree senza visibilità. Quattro domande aiutano Compliance e Operations a capire dove intervenire.',
    'doubts' => [
        ['title' => 'Controlli tardivi o parziali', 'text' => 'Le verifiche si limitano a campioni di segnalazioni già inviate o partono soltanto dopo una contestazione? Se il controllo arriva tardi, gli errori ricorrenti possono emergere durante richieste di chiarimento o verifiche ispettive.'],
        ['title' => 'Qualità del dato alla fonte', 'text' => 'Riesci a individuare dati incoerenti e campi obbligatori mancanti prima dell’invio? Gli errori possono generare scarti dai Trade Repository, oltre a correzioni e nuovi invii.'],
        ['title' => 'Sistemi legacy e aggiornamenti normativi', 'text' => 'Quanto tempo passa tra una nuova specifica tecnica o Q&A ESMA e l’aggiornamento dei controlli? Le dipendenze dai rilasci software possono ritardare l’adeguamento e aumentare il rischio di invii non conformi o di interruzioni.'],
        ['title' => 'Sistemi e informazioni frammentati', 'text' => 'Hai una vista unica su segnalazioni, scarti e anomalie aperte? Se le informazioni sono distribuite tra più applicazioni, ricostruire il quadro richiede più tempo e rende più difficile coordinare gli interventi.'],
    ],

    'benefits_eyebrow' => 'Gestione delle anomalie di compliance',
    'benefits_title' => 'Cosa cambia nel lavoro quotidiano',
    'benefits' => [
        ['title' => 'Un’unica vista sui flussi', 'text' => 'A inizio giornata, il team consulta gli esiti delle segnalazioni e individua le anomalie aperte dalla stessa dashboard. In demo si può misurare quanto tempo serve per ottenere il quadro dei flussi da verificare.'],
        ['title' => 'Controlli prima dell’invio', 'text' => 'Se manca un campo obbligatorio, il controllo evidenzia il dato da correggere prima della trasmissione. Si possono contare le anomalie intercettate in questa fase e monitorare gli scarti riconducibili allo stesso errore.'],
        ['title' => 'Gestione degli scarti', 'text' => 'Quando un Trade Repository respinge una segnalazione, il team consulta il motivo dello scarto insieme ai dati interessati. Si può misurare il tempo necessario per risalire alla causa.'],
        ['title' => 'Evidenze per le verifiche', 'text' => 'Durante un audit interno, il team recupera la segnalazione, i controlli svolti e il riscontro ricevuto. Si può verificare quali evidenze sono disponibili e quanto tempo serve per ricostruire il caso.'],
        ['title' => 'Riconciliazione automatica', 'text' => 'La piattaforma confronta i dati delle transazioni e delle garanzie con i riscontri disponibili, secondo le regole configurate. Il team può concentrarsi sugli scostamenti residui. In demo si può verificare quante posizioni vengono abbinate e quante richiedono un’analisi manuale.'],
        ['title' => 'Aggiornamenti dei controlli', 'text' => 'Quando cambia una regola, IBS Lab affianca il team nell’analisi delle specifiche e nell’aggiornamento dei controlli applicabili. Un indicatore utile è il tempo tra l’identificazione della modifica e la disponibilità del controllo aggiornato.'],
        ['title' => 'Tracciabilità ed esportazione per gli audit', 'text' => 'Lo storico dei report inviati e ricevuti aiuta a ricostruire il percorso di una segnalazione e a preparare le evidenze richieste. In demo si può verificare quali dati sono esportabili e quanto tempo serve per recuperarli.'],
    ],

    'health_title' => 'Una vista sullo stato di salute del reporting',
    'health_text' => 'Quali flussi sono stati elaborati? Quali anomalie sono ancora aperte? Su quali segnalazioni occorre intervenire? Quality Reporting Hub 360 rende queste informazioni consultabili nello stesso ambiente. IBS Lab affianca la banca nella lettura dei risultati per distinguere gli episodi isolati dai problemi ricorrenti e decidere dove intervenire.',
    'steps_title' => 'Il flusso di controllo in quattro fasi',
    'steps' => [
        ['title' => 'Pre-matching e validazione', 'text' => 'Individuazione di dati incompleti o incoerenti prima dell’invio.'],
        ['title' => 'Controllo continuo', 'text' => 'Monitoraggio di posizioni, flussi, esiti e indicatori di qualità dalla dashboard.'],
        ['title' => 'Riconciliazione automatica', 'text' => 'Abbinamento dei dati con i riscontri dei Trade Repository e delle controparti, dove applicabile.'],
        ['title' => 'Tracciabilità e reporting', 'text' => 'Consultazione dello storico e predisposizione di evidenze per audit e verifiche.'],
    ],
    // Le immagini vanno in assets/img/compliance-hub/ con questi nomi: la sezione compare solo quando ci sono
    'screens' => [
        ['file' => 'schermata-1-dashboard', 'title' => 'Dashboard', 'text' => 'La vista riepilogativa mostra lo stato dei flussi e le anomalie aperte. Da qui il team individua la segnalazione da verificare.'],
        ['file' => 'schermata-2-dettaglio', 'title' => 'Dettaglio del controllo', 'text' => 'Il controllo evidenzia il campo obbligatorio mancante e indica la regola che ha generato l’anomalia.'],
        ['file' => 'schermata-3-esito', 'title' => 'Esito e storico', 'text' => 'Dopo la correzione e l’invio, il team consulta l’esito ricevuto e ritrova nello storico il controllo che aveva evidenziato il problema.'],
    ],
    'screen_label' => 'Schermata',
    'screen_note' => 'Schermata di Quality Reporting Hub 360 con dati dimostrativi',

    'offer_title' => 'Piattaforma, supporto operativo e controllo qualità',
    'offer' => [
        ['title' => 'Quality Reporting Hub 360', 'text' => 'La piattaforma riunisce i flussi e gli esiti del reporting, applica le regole di validazione configurate e rende consultabile lo storico dei controlli.'],
        ['title' => 'Supporto operativo', 'text' => 'Affianchiamo Compliance e Operations nell’analisi dei flussi, nella gestione delle anomalie e nella traduzione degli aggiornamenti normativi in controlli operativi.'],
        ['title' => 'Controllo qualità del dato', 'text' => 'Analizziamo le segnalazioni trasmesse e gli esiti ricevuti per individuare errori ricorrenti, verificare l’efficacia dei controlli e definire le priorità di intervento.'],
    ],
    'regimes_title' => 'Le funzioni per ambito normativo',
    'regimes' => [
        ['title' => 'EMIR', 'text' => 'Gestione del reporting dei derivati ETD e OTC in ambito EMIR Refit, abbinamento degli identificativi UTI, monitoraggio degli eventi del ciclo di vita, analisi degli esiti e riconciliazione automatica con i Trade Repository.'],
        ['title' => 'SFTR', 'text' => 'Validazione e controllo dei dati per operazioni pronti contro termine (repo), prestito titoli e collateral swap. Analisi degli scarti e verifiche sui dati delle garanzie.'],
        ['title' => 'MiFID II / MiFIR', 'text' => 'Controlli di accuratezza e completezza e monitoraggio degli esiti del transaction reporting verso l’autorità nazionale competente (NCA), direttamente o tramite ARM secondo il flusso. Verifiche sulla trasparenza post-negoziazione tramite APA, dove previste dal perimetro del servizio.'],
    ],
    'features_title' => 'Integrazione, analisi e aggiornamenti',
    'features' => [
        ['title' => 'Integrazione con i sistemi bancari', 'text' => 'La piattaforma si integra via API con sistemi di front e back office e supporta la normalizzazione dei tracciati, inclusi quelli ISO 20022 secondo il perimetro di integrazione.'],
        ['title' => 'Analisi delle anomalie con AI', 'text' => 'Gli algoritmi di intelligenza artificiale supportano l’analisi delle anomalie e le attività di controllo e monitoraggio.'],
        ['title' => 'Quality Check end-to-end', 'text' => 'Il controllo qualità riguarda completezza, coerenza e tracciabilità dei dati prima, durante e dopo la trasmissione. L’analisi degli scarti e delle anomalie ricorrenti aiuta a preparare le evidenze e a rispondere alle richieste di chiarimento.'],
        ['title' => 'Aggiornamenti normativi', 'text' => 'IBS Lab segue l’evoluzione delle specifiche e delle Q&A ESMA e valuta come recepire le modifiche nei controlli e nei flussi interessati.'],
    ],

    'faq_title' => 'Domande frequenti',
    'faq' => [
        ['q' => 'Come funziona Quality Reporting Hub 360?', 'a' => 'Riunisce controlli, anomalie ed esiti e consente di seguire il percorso di una segnalazione.'],
        ['q' => 'Come si integra con i nostri sistemi?', 'a' => 'Partiamo dai sistemi sorgente e dai flussi in uso per definire interfacce, dati da acquisire e controlli da configurare.'],
        ['q' => 'Possiamo iniziare da un solo flusso?', 'a' => 'In fase di analisi definiamo insieme il perimetro di avvio, partendo dal flusso prioritario.'],
        ['q' => 'Che supporto offre IBS Lab dopo l’avvio?', 'a' => 'L’affiancamento può comprendere l’analisi delle anomalie, le verifiche periodiche e l’aggiornamento dei controlli, secondo il servizio concordato.'],
        ['q' => 'Che cosa vedremo nella demo?', 'a' => 'Seguiremo una segnalazione dalla validazione dei dati agli esiti, mostrando dove trovare le anomalie e lo storico delle verifiche.'],
    ],

    'closing' => 'Richiedi una demo personalizzata di 30 minuti con gli specialisti IBS Lab. Seguiremo un flusso a tua scelta, dalla validazione dei dati all’esito dell’invio.',
    'closing_info' => 'Per informazioni, scrivi a',
];
