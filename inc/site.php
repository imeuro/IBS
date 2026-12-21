<?php
/**
 * Mappa delle pagine del sito e helper SEO / navigazione.
 *
 * Ogni pagina ha una chiave comune alle tre lingue: da qui si ricavano
 * URL, canonical, hreflang, selettore lingua e sitemap.
 */

// Dominio principale usato per canonical, hreflang, Open Graph e sitemap
define('SITE_URL', 'https://www.ibslab.eu');
define('SITE_LANGS', ['it', 'en', 'es']);
define('DEMO_PAGE_KEY', 'demo');

/**
 * slug per lingua ('' = home della lingua), titolo e descrizione per Google,
 * sitemap = false per le pagine da non indicizzare.
 */
$GLOBALS['SITE_PAGES'] = [
    'home' => [
        'slug' => ['it' => '', 'en' => '', 'es' => ''],
        'title' => [
            'it' => 'Software per la compliance finanziaria | IBS Lab',
            'en' => 'Financial compliance software | IBS Lab',
            'es' => 'Software para el cumplimiento financiero | IBS Lab',
        ],
        'description' => [
            'it' => 'Scopri Quality Reporting Hub 360, la piattaforma per controllare i dati, monitorare le segnalazioni e gestire le anomalie del reporting regolamentare.',
            'en' => 'Discover Quality Reporting Hub 360, the platform to check data, monitor reports and manage regulatory reporting anomalies.',
            'es' => 'Descubre Quality Reporting Hub 360, la plataforma para controlar los datos, supervisar las notificaciones y gestionar las anomalías del reporting regulatorio.',
        ],
        'priority' => '1.0',
    ],
    'compliance' => [
        'slug' => ['it' => 'quality-reporting-hub-360', 'en' => 'quality-reporting-hub-360', 'es' => 'quality-reporting-hub-360'],
        'title' => [
            'it' => 'Quality Reporting Hub 360 per la compliance finanziaria | IBS Lab',
            'en' => 'Quality Reporting Hub 360 for financial compliance | IBS Lab',
            'es' => 'Quality Reporting Hub 360 para el cumplimiento financiero | IBS Lab',
        ],
        'description' => [
            'it' => 'Monitora le segnalazioni EMIR, SFTR e MiFIR, controlla i dati e gestisci le anomalie in un unico ambiente. Richiedi una demo.',
            'en' => 'Monitor EMIR, SFTR and MiFIR reporting, check data and manage anomalies in a single environment. Request a demo.',
            'es' => 'Supervisa las notificaciones EMIR, SFTR y MiFIR, controla los datos y gestiona las anomalías en un único entorno. Solicita una demo.',
        ],
        'priority' => '0.9',
    ],
    'demo' => [
        'slug' => ['it' => 'richiedi-demo', 'en' => 'request-demo', 'es' => 'solicitar-demo'],
        'title' => [
            'it' => 'Richiedi una demo di Quality Reporting Hub 360 | IBS Lab',
            'en' => 'Request a Quality Reporting Hub 360 demo | IBS Lab',
            'es' => 'Solicita una demo de Quality Reporting Hub 360 | IBS Lab',
        ],
        'description' => [
            'it' => 'Scopri come seguire una segnalazione dalla validazione agli esiti e approfondisci il flusso che interessa al tuo istituto.',
            'en' => 'See how to follow a report from validation to outcome and explore the flow that matters to your institution.',
            'es' => 'Descubre cómo seguir una notificación desde la validación hasta el resultado y profundiza en el flujo que interesa a tu entidad.',
        ],
        'priority' => '0.9',
    ],
    'plm-pog' => [
        'slug' => ['it' => 'plm-pog', 'en' => 'plm-pog', 'es' => 'plm-pog'],
        'title' => [
            'it' => 'PLM e Product Oversight Governance | IBS Lab',
            'en' => 'PLM and Product Oversight Governance | IBS Lab',
            'es' => 'PLM y Product Oversight Governance | IBS Lab',
        ],
        'description' => [
            'it' => 'Scopri i servizi IBS Lab per la gestione del ciclo di vita dei prodotti finanziari, la governance e l’adozione di KorePRM®.',
            'en' => 'Discover IBS Lab services for financial product lifecycle management, governance and KorePRM® adoption.',
            'es' => 'Descubre los servicios de IBS Lab para la gestión del ciclo de vida de los productos financieros, la gobernanza y la adopción de KorePRM®.',
        ],
        'priority' => '0.7',
    ],
    'value-proposition' => [
        'slug' => ['it' => 'value-proposition', 'en' => 'value-proposition', 'es' => 'value-proposition'],
        'title' => [
            'it' => 'Soluzioni e servizi per il settore finanziario | IBS Lab',
            'en' => 'Solutions and services for the financial sector | IBS Lab',
            'es' => 'Soluciones y servicios para el sector financiero | IBS Lab',
        ],
        'description' => [
            'it' => 'Scopri come IBS Lab affianca gli istituti finanziari nel reporting regolamentare, nell’integrazione dei sistemi e nella gestione dei prodotti.',
            'en' => 'Discover how IBS Lab supports financial institutions in regulatory reporting, systems integration and product management.',
            'es' => 'Descubre cómo IBS Lab acompaña a las entidades financieras en el reporting regulatorio, la integración de sistemas y la gestión de productos.',
        ],
        'priority' => '0.6',
    ],
    'team' => [
        'slug' => ['it' => 'team', 'en' => 'team', 'es' => 'team'],
        'title' => [
            'it' => 'Meet Our Team | IBS Lab',
            'en' => 'Meet Our Team | IBS Lab',
            'es' => 'Meet Our Team | IBS Lab',
        ],
        'description' => [
            'it' => 'Conosci il team IBS Lab e le sue competenze in reporting regolamentare, integrazione dei sistemi bancari e supporto operativo.',
            'en' => 'Meet the IBS Lab team and its expertise in regulatory reporting, banking systems integration and operational support.',
            'es' => 'Conoce al equipo de IBS Lab y sus competencias en reporting regulatorio, integración de sistemas bancarios y soporte operativo.',
        ],
        'priority' => '0.6',
    ],
    'partners' => [
        'slug' => ['it' => 'partners', 'en' => 'partners', 'es' => 'partners'],
        'title' => [
            'it' => 'I nostri partner | IBS Lab',
            'en' => 'Our partners | IBS Lab',
            'es' => 'Nuestros partners | IBS Lab',
        ],
        'description' => [
            'it' => 'Scopri le collaborazioni di IBS Lab per la tecnologia e i servizi dedicati agli istituti finanziari.',
            'en' => 'Discover IBS Lab’s partnerships for technology and services dedicated to financial institutions.',
            'es' => 'Descubre las colaboraciones de IBS Lab en tecnología y servicios para entidades financieras.',
        ],
        'priority' => '0.6',
    ],
    'contacts' => [
        'slug' => ['it' => 'contacts', 'en' => 'contacts', 'es' => 'contacts'],
        'title' => [
            'it' => 'Contatti | IBS Lab',
            'en' => 'Contact us | IBS Lab',
            'es' => 'Contacto | IBS Lab',
        ],
        'description' => [
            'it' => 'Contatta IBS Lab per informazioni su Quality Reporting Hub 360, reporting regolamentare e servizi PLM e POG.',
            'en' => 'Contact IBS Lab for information on Quality Reporting Hub 360, regulatory reporting and PLM and POG services.',
            'es' => 'Contacta con IBS Lab para obtener información sobre Quality Reporting Hub 360, reporting regulatorio y servicios PLM y POG.',
        ],
        'priority' => '0.6',
    ],
    'careers' => [
        'slug' => ['it' => 'lavora-con-noi', 'en' => 'work-with-us', 'es' => 'trabaja-con-nosotros'],
        'title' => [
            'it' => 'Lavora con noi | IBS Lab',
            'en' => 'Work with us | IBS Lab',
            'es' => 'Trabaja con nosotros | IBS Lab',
        ],
        'description' => [
            'it' => 'Scopri come candidarti per lavorare con il team IBS Lab, tra tecnologia e servizi finanziari.',
            'en' => 'Find out how to apply to join the IBS Lab team, between technology and financial services.',
            'es' => 'Descubre cómo presentar tu candidatura para trabajar con el equipo de IBS Lab, entre tecnología y servicios financieros.',
        ],
        'priority' => '0.4',
    ],
    'privacy' => [
        'slug' => ['it' => 'privacy-policy', 'en' => 'privacy-policy', 'es' => 'privacy-policy'],
        'title' => [
            'it' => 'Privacy Policy - IBS Lab S.r.l.',
            'en' => 'Privacy Policy - IBS Lab S.r.l.',
            'es' => 'Política de Privacidad - IBS Lab S.r.l.',
        ],
        'description' => [
            'it' => 'Informativa sulla privacy di IBS Lab S.r.l. Scopri come trattiamo i tuoi dati personali in conformità al GDPR.',
            'en' => 'Privacy policy of IBS Lab S.r.l. Discover how we process your personal data in compliance with GDPR.',
            'es' => 'Política de privacidad de IBS Lab S.r.l. Descubre cómo tratamos tus datos personales en conformidad con el GDPR.',
        ],
        'priority' => '0.2',
    ],
    'cookie' => [
        'slug' => ['it' => 'cookie-policy', 'en' => 'cookie-policy', 'es' => 'cookie-policy'],
        'title' => [
            'it' => 'Cookie Policy - IBS Lab S.r.l.',
            'en' => 'Cookie Policy - IBS Lab S.r.l.',
            'es' => 'Política de Cookies - IBS Lab S.r.l.',
        ],
        'description' => [
            'it' => 'Cookie policy di IBS Lab S.r.l. Scopri quali cookie utilizziamo e come gestirli.',
            'en' => 'Cookie policy of IBS Lab S.r.l. Discover which cookies we use and how to manage them.',
            'es' => 'Política de cookies de IBS Lab S.r.l. Descubre qué cookies utilizamos y cómo gestionarlas.',
        ],
        'priority' => '0.2',
    ],
    // Pagina in allestimento, non collegata dal menu: esclusa dall'indice
    'mercati' => [
        'slug' => ['it' => 'mercati', 'en' => 'mercati', 'es' => 'mercati'],
        'title' => [
            'it' => 'Mercati | IBS Lab',
            'en' => 'Markets | IBS Lab',
            'es' => 'Mercados | IBS Lab',
        ],
        'description' => [
            'it' => 'Pagina in allestimento.',
            'en' => 'Page under construction.',
            'es' => 'Página en preparación.',
        ],
        'sitemap' => false,
    ],
];

$GLOBALS['CURRENT_PAGE'] = null;
$GLOBALS['CURRENT_LANG'] = 'it';

/** Percorso della pagina relativo alla root del sito, es. "it/contacts" o "" per la home italiana. */
function page_path($key, $lang) {
    $slug = $GLOBALS['SITE_PAGES'][$key]['slug'][$lang] ?? null;
    if ($slug === null) {
        return '';
    }
    if ($slug === '') {
        // La home italiana è servita dalla root del dominio
        return $lang === 'it' ? '' : $lang . '/';
    }
    return $lang . '/' . $slug;
}

/** URL relativo all'installazione corrente (funziona anche in locale sotto /IBS). */
function page_url($key, $lang = null) {
    $lang = $lang ?? $GLOBALS['CURRENT_LANG'];
    $path = page_path($key, $lang);
    return $path === '' ? rtrim(url('/'), '/') . '/' : url($path);
}

/** URL assoluto sul dominio principale, per canonical, hreflang e sitemap. */
function page_canonical($key, $lang) {
    return SITE_URL . '/' . page_path($key, $lang);
}

/** Escape per attributi e testo HTML. */
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/**
 * Stampa title, description, robots, canonical, hreflang, Open Graph e Twitter Card
 * e registra pagina e lingua correnti per header (selettore lingua) e footer.
 */
function render_seo($key, $lang) {
    $GLOBALS['CURRENT_PAGE'] = $key;
    $GLOBALS['CURRENT_LANG'] = $lang;

    $page = $GLOBALS['SITE_PAGES'][$key];
    $title = $page['title'][$lang];
    $description = $page['description'][$lang];
    $canonical = page_canonical($key, $lang);
    $indexable = $page['sitemap'] ?? true;
    $locales = ['it' => 'it_IT', 'en' => 'en_GB', 'es' => 'es_ES'];
    $image = SITE_URL . '/assets/img/IBS_logo.png';

    $out = [];
    $out[] = '<title>' . e($title) . '</title>';
    $out[] = '<meta name="description" content="' . e($description) . '">';
    $out[] = '<meta name="author" content="IBS Lab S.r.l.">';
    $out[] = $indexable
        ? '<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">'
        : '<meta name="robots" content="noindex, follow">';
    $out[] = '<link rel="canonical" href="' . e($canonical) . '">';

    if ($indexable) {
        foreach (SITE_LANGS as $alt) {
            $out[] = '<link rel="alternate" hreflang="' . $alt . '" href="' . e(page_canonical($key, $alt)) . '">';
        }
        $out[] = '<link rel="alternate" hreflang="x-default" href="' . e(page_canonical($key, 'it')) . '">';
    }

    $out[] = '<meta property="og:type" content="website">';
    $out[] = '<meta property="og:url" content="' . e($canonical) . '">';
    $out[] = '<meta property="og:title" content="' . e($title) . '">';
    $out[] = '<meta property="og:description" content="' . e($description) . '">';
    $out[] = '<meta property="og:image" content="' . e($image) . '">';
    $out[] = '<meta property="og:site_name" content="IBS Lab">';
    $out[] = '<meta property="og:locale" content="' . $locales[$lang] . '">';
    $out[] = '<meta name="twitter:card" content="summary_large_image">';
    $out[] = '<meta name="twitter:title" content="' . e($title) . '">';
    $out[] = '<meta name="twitter:description" content="' . e($description) . '">';
    $out[] = '<meta name="twitter:image" content="' . e($image) . '">';

    echo '  ' . implode("\n  ", $out) . "\n";
}

/** URL della stessa pagina in un'altra lingua, per il selettore lingua. */
function lang_switch_url($lang) {
    $key = $GLOBALS['CURRENT_PAGE'] ?? 'home';
    return page_url($key, $lang);
}

/** Pulsante "Richiedi una demo" con tracciamento della posizione. */
function demo_button($position, $label = null, $extraClass = '') {
    $labels = ['it' => 'Richiedi una demo', 'en' => 'Request a demo', 'es' => 'Solicita una demo'];
    $label = $label ?? $labels[$GLOBALS['CURRENT_LANG']];
    $class = trim('btn btn--primary ' . $extraClass);
    return '<a href="' . e(page_url(DEMO_PAGE_KEY)) . '" class="' . e($class) . '" data-cta="demo" data-cta-position="' . e($position) . '">' . e($label) . '</a>';
}
