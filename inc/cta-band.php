<?php
/**
 * Blocco di chiusura delle pagine principali: invito alla demo e link alla pagina prodotto.
 * Variabile facoltativa: $ctaPosition (per il tracciamento).
 */
$ctaTexts = [
    'it' => ['text' => 'Scopri come Quality Reporting Hub 360 può proteggerti da ispezioni e potenziali sanzioni. Risolvi ogni tuo dubbio con noi!', 'more' => 'Scopri QRH360'],
    'en' => ['text' => 'Find out how Quality Reporting Hub 360 can protect you from inspections and potential penalties. Let us answer all your questions!', 'more' => 'Discover QRH360'],
    'es' => ['text' => 'Descubre cómo Quality Reporting Hub 360 puede protegerte de inspecciones y posibles sanciones. ¡Resuelve todas tus dudas con nosotros!', 'more' => 'Descubre QRH360'],
];
$ctaT = $ctaTexts[$GLOBALS['CURRENT_LANG']];
$ctaPosition = $ctaPosition ?? ('fine-' . $GLOBALS['CURRENT_PAGE']);
?>
    <section class="section cta-band" aria-label="Quality Reporting Hub 360">
      <p class="cta-band__text"><?php echo e($ctaT['text']); ?></p>
      <div class="btn-group">
        <?php echo demo_button($ctaPosition); ?>
        <a href="<?php echo e(page_url('compliance')); ?>" class="btn btn--secondary"><?php echo e($ctaT['more']); ?></a>
      </div>
    </section>
