<?php
/**
 * Rigenera sitemap.xml dalla mappa delle pagine (inc/site.php).
 * Uso: php tools/build-sitemap.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../config.php';

$xml = new XMLWriter();
$xml->openMemory();
$xml->setIndent(true);
$xml->startDocument('1.0', 'UTF-8');
$xml->startElement('urlset');
$xml->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
$xml->writeAttribute('xmlns:xhtml', 'http://www.w3.org/1999/xhtml');

foreach ($GLOBALS['SITE_PAGES'] as $key => $page) {
    if (($page['sitemap'] ?? true) === false) {
        continue;
    }
    foreach (SITE_LANGS as $lang) {
        $xml->startElement('url');
        $xml->writeElement('loc', page_canonical($key, $lang));
        $xml->writeElement('lastmod', date('Y-m-d'));
        $xml->writeElement('priority', $page['priority'] ?? '0.5');
        foreach (SITE_LANGS as $alt) {
            $xml->startElement('xhtml:link');
            $xml->writeAttribute('rel', 'alternate');
            $xml->writeAttribute('hreflang', $alt);
            $xml->writeAttribute('href', page_canonical($key, $alt));
            $xml->endElement();
        }
        $xml->startElement('xhtml:link');
        $xml->writeAttribute('rel', 'alternate');
        $xml->writeAttribute('hreflang', 'x-default');
        $xml->writeAttribute('href', page_canonical($key, 'it'));
        $xml->endElement();
        $xml->endElement();
    }
}

$xml->endElement();
file_put_contents(__DIR__ . '/../sitemap.xml', $xml->outputMemory());
echo "sitemap.xml aggiornata\n";
