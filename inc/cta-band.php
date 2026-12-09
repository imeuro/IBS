<?php
/**
 * Blocco di chiusura delle pagine principali: invito alla demo e link alla pagina prodotto.
 * Variabile facoltativa: $ctaPosition (per il tracciamento).
 */
$ctaTexts = [
    'it' => ['text' => 'Scopri come Compliance HUB può proteggerti da ispezioni e potenziali sanzioni. Risolvi ogni tuo dubbio con noi!', 'more' => 'Scopri Compliance HUB'],
    'en' => ['text' => 'Find out how Compliance HUB can protect you from inspections and potential penalties. Let us answer all your questions!', 'more' => 'Discover Compliance HUB'],
    'es' => ['text' => 'Descubre cómo Compliance HUB puede protegerte de inspecciones y posibles sanciones. ¡Resuelve todas tus dudas con nosotros!', 'more' => 'Descubre Compliance HUB'],
];
$ctaT = $ctaTexts[$GLOBALS['CURRENT_LANG']];
$ctaPosition = $ctaPosition ?? ('fine-' . $GLOBALS['CURRENT_PAGE']);
?>
    <section class="section cta-band" aria-label="Compliance HUB">
      <p class="cta-band__text"><?php echo e($ctaT['text']); ?></p>
      <div class="btn-group">
        <?php echo demo_button($ctaPosition); ?>
        <a href="<?php echo e(page_url('compliance')); ?>" class="btn btn--secondary"><?php echo e($ctaT['more']); ?></a>
      </div>
    </section>
