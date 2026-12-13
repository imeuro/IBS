<?php
/**
 * Persone del team: dati comuni alle tre lingue.
 * Le bio tradotte sono in inc/content/{lang}/team.php, con la stessa chiave.
 *
 * Foto: basta caricare assets/img/people/{chiave}.webp in formato 4:3 (640x480), testa e spalle.
 * Fa da sfondo alla scheda con il tondo delle iniziali sopra; senza foto resta solo il tondo.
 */
return [
    // I profili LinkedIn sono ancora in aggiornamento: si accendono quando IBS Lab conferma
    'show_linkedin' => false,

    'people' => [
        'antonio-attanasio' => [
            'name' => 'Antonio Attanasio',
            'role' => 'CEO & CRO',
            'role_full' => 'Chief Executive Officer & Chief Revenue Officer',
            'linkedin' => 'https://www.linkedin.com/in/attanasio-antonio-0938a318/',
        ],
        'daniela-connizzoli' => [
            'name' => 'Daniela Connizzoli',
            'role' => 'CFO & HR Manager',
            'role_full' => 'Chief Financial Officer & HR Manager',
            'linkedin' => 'https://www.linkedin.com/in/daniela-c-abb20268/',
        ],
        'emanuele-bonalumi' => [
            'name' => 'Emanuele Bonalumi',
            'role' => 'COO',
            'role_full' => 'Chief Operating Officer',
            'linkedin' => 'https://www.linkedin.com/in/emanuele-bonalumi-05203579/',
        ],
        'alessandro-di-ielsi' => [
            'name' => 'Alessandro Di Ielsi',
            'role' => 'CTO',
            'role_full' => 'Chief Technology Officer',
            'linkedin' => 'https://www.linkedin.com/in/alessandro-di-ielsi-6778651/',
        ],
        'claudio-appio' => [
            'name' => 'Claudio Appio',
            'role' => 'CPO',
            'role_full' => 'Chief Product Officer',
            'linkedin' => 'https://www.linkedin.com/in/claudio-appio-15130442b/',
        ],
        'valentina-attanasio' => [
            'name' => 'Valentina Attanasio',
            'role' => 'CMO',
            'role_full' => 'Chief Marketing Officer',
            'linkedin' => 'https://www.linkedin.com/in/valentina-attanasio/',
        ],
    ],
];
