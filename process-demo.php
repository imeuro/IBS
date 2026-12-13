<?php
/**
 * Riceve le richieste di demo di Quality Reporting Hub 360 e le inoltra al referente commerciale.
 * Risponde sempre in JSON: success true solo se la mail è stata consegnata al server di posta.
 */
require_once __DIR__ . '/config.php';

// Destinatari delle richieste di demo
// PRIMA DELLA MESSA ONLINE: destinatario definitivo solo antonio.attanasio@ibslab.eu, senza copia.
// Per ora l'indirizzo di test, così le prove non arrivano al cliente.
define('DEMO_EMAIL_TO', 'hello@meuro.dev');
define('DEMO_EMAIL_CC', ''); // vuoto = nessuna copia
define('DEMO_EMAIL_FROM', 'noreply@ibslab.eu');
define('DEMO_EMAIL_SUBJECT', 'ibslab.eu - Nuova richiesta di demo Quality Reporting Hub 360');

header('Content-Type: application/json; charset=UTF-8');

$lang = isset($_POST['lang']) && in_array($_POST['lang'], SITE_LANGS, true) ? $_POST['lang'] : 'it';

$messages = [
    'success' => [
        'it' => 'Richiesta ricevuta. Ti contatteremo per concordare la demo di Quality Reporting Hub 360.',
        'en' => 'Request received. We will contact you to arrange your Quality Reporting Hub 360 demo.',
        'es' => 'Solicitud recibida. Nos pondremos en contacto contigo para concertar la demo de Quality Reporting Hub 360.',
    ],
    'local_success' => [
        'it' => 'Richiesta ricevuta (ambiente locale: mail salvata in logs/demo-requests.log).',
        'en' => 'Request received (local environment: mail saved in logs/demo-requests.log).',
        'es' => 'Solicitud recibida (entorno local: correo guardado en logs/demo-requests.log).',
    ],
    'required_fields' => [
        'it' => 'Compila i campi obbligatori: nome e cognome, azienda ed email di lavoro.',
        'en' => 'Please fill in the required fields: full name, company and work email.',
        'es' => 'Completa los campos obligatorios: nombre y apellidos, empresa y correo de trabajo.',
    ],
    'email_invalid' => [
        'it' => 'Inserisci un indirizzo email valido.',
        'en' => 'Please enter a valid email address.',
        'es' => 'Introduce una dirección de correo válida.',
    ],
    'phone_required' => [
        'it' => 'Indica un numero di telefono per essere richiamato.',
        'en' => 'Please enter a phone number so we can call you back.',
        'es' => 'Indica un número de teléfono para que te llamemos.',
    ],
    'privacy_required' => [
        'it' => 'Per inviare la richiesta è necessario accettare l’informativa sul trattamento dei dati personali.',
        'en' => 'To send the request you must accept the personal data processing notice.',
        'es' => 'Para enviar la solicitud es necesario aceptar la información sobre el tratamiento de datos personales.',
    ],
    'error' => [
        'it' => 'Non siamo riusciti a inviare la richiesta. Riprova oppure scrivici a info@ibslab.eu.',
        'en' => 'We could not send your request. Please try again or write to us at info@ibslab.eu.',
        'es' => 'No hemos podido enviar la solicitud. Inténtalo de nuevo o escríbenos a info@ibslab.eu.',
    ],
];

function respond($success, $message, $code = 200) {
    http_response_code($code);
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

/** Testo su una riga, senza tag né a capo (evita injection negli header e nel corpo). */
function clean_line($value, $max = 200) {
    $value = trim(strip_tags((string) $value));
    $value = preg_replace('/[\r\n\t]+/', ' ', $value);
    return mb_substr($value, 0, $max);
}

function clean_text($value, $max = 3000) {
    $value = trim(strip_tags((string) $value));
    return mb_substr($value, 0, $max);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    respond(false, $messages['error'][$lang], 405);
}

// Campo nascosto compilato solo dai bot
if (!empty($_POST['company_url'])) {
    error_log('Demo form: automated request blocked from ' . ($_SERVER['REMOTE_ADDR'] ?? '?'));
    respond(false, $messages['error'][$lang]);
}

$nome     = clean_line($_POST['nome'] ?? '');
$azienda  = clean_line($_POST['azienda'] ?? '');
$email    = clean_line($_POST['email'] ?? '');
$ruolo    = clean_line($_POST['ruolo'] ?? '');
$flusso   = clean_text($_POST['flusso'] ?? '');
$richiamata = !empty($_POST['richiamata']);
$telefono = clean_line($_POST['telefono'] ?? '', 40);
$origine  = clean_line($_POST['origine'] ?? '', 300);
$privacy  = !empty($_POST['privacy']);

if ($nome === '' || $azienda === '' || $email === '') {
    respond(false, $messages['required_fields'][$lang]);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, $messages['email_invalid'][$lang]);
}
if ($richiamata) {
    $digits = preg_replace('/[^\d+]/', '', $telefono);
    if (strlen($digits) < 6) {
        respond(false, $messages['phone_required'][$lang]);
    }
}
if (!$privacy) {
    respond(false, $messages['privacy_required'][$lang]);
}

$langNames = ['it' => 'italiano', 'en' => 'inglese', 'es' => 'spagnolo'];

$body  = "NUOVA RICHIESTA DI DEMO - QUALITY REPORTING HUB 360\n";
$body .= "========================================\n\n";
$body .= "Nome e cognome: $nome\n";
$body .= "Azienda: $azienda\n";
$body .= "Email di lavoro: $email\n";
$body .= 'Ruolo: ' . ($ruolo !== '' ? $ruolo : '-') . "\n";
$body .= 'Richiamata: ' . ($richiamata ? "sì, al numero $telefono" : 'no') . "\n";
$body .= "\nFlusso da approfondire:\n" . ($flusso !== '' ? $flusso : '-') . "\n\n";
$body .= "----------------------------------------\n";
$body .= 'Versione del sito: ' . $langNames[$lang] . "\n";
if ($origine !== '') {
    $body .= "Pagina di provenienza: $origine\n";
}
$body .= 'Inviata il: ' . date('d/m/Y H:i:s') . "\n";

$headers  = 'From: IBS Lab <' . DEMO_EMAIL_FROM . ">\r\n";
if (DEMO_EMAIL_CC !== '') {
    $headers .= 'Cc: ' . DEMO_EMAIL_CC . "\r\n";
}
$headers .= 'Reply-To: ' . $email . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "Content-Transfer-Encoding: 8bit\r\n";

$subject = '=?UTF-8?B?' . base64_encode(DEMO_EMAIL_SUBJECT) . '?=';

if (IS_LOCAL) {
    // In locale la posta non è configurata: la richiesta viene salvata per verificarne il contenuto
    $log = date('Y-m-d H:i:s') . "\nTo: " . DEMO_EMAIL_TO . "\n" . $headers . "\n" . $body . str_repeat('-', 50) . "\n\n";
    file_put_contents(__DIR__ . '/logs/demo-requests.log', $log, FILE_APPEND | LOCK_EX);
    respond(true, $messages['local_success'][$lang]);
}

$sent = mail(DEMO_EMAIL_TO, $subject, $body, $headers);

if (!$sent) {
    error_log('Demo form: mail() failed');
    respond(false, $messages['error'][$lang], 500);
}

respond(true, $messages['success'][$lang]);
