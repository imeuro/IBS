<?php
/**
 * Pagina prodotto Quality Reporting Hub 360.
 * Variabili attese: $lang. Testi in inc/content/{lang}/compliance.php
 */
$pageKey = 'compliance';
$c = require INCLUDES_PATH . '/content/' . $lang . '/compliance.php';

// Dati strutturati FAQ per Google
$faqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(function ($item) {
        return [
            '@type' => 'Question',
            'name' => $item['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
        ];
    }, $c['faq']),
];
$extraHead = '  <script type="application/ld+json">' . json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";

// Le schermate compaiono solo quando i file sono stati caricati
$screensDir = '/img/compliance-hub/';
$screens = array_values(array_filter($c['screens'], function ($s) use ($screensDir) {
    return file_exists(ROOT_PATH . '/assets' . $screensDir . $s['file'] . '.webp');
}));

include INCLUDES_PATH . '/page-start.php';
?>
  <main>
    <section id="compliance-hub" class="section section--light" aria-labelledby="compliance-heading">
      <h1 id="compliance-heading" class="section__title"><?php echo e($c['title']); ?></h1>
      <p class="section__subtitle"><?php echo e($c['subtitle']); ?></p>

      <hr class="ibs__divider" />

<?php foreach ($c['intro'] as $i => $paragraph): ?>
      <p<?php echo $i === 0 ? ' class="section__lead"' : ''; ?>><?php echo e($paragraph); ?></p>
<?php endforeach; ?>
      <div class="btn-group">
        <?php echo demo_button('product-top', $c['cta']); ?>
      </div>
    </section>

    <section class="section section--light" aria-labelledby="doubt-heading">
      <h2 id="doubt-heading" class="section__heading"><?php echo e($c['doubt_title']); ?></h2>
      <p><?php echo e($c['doubt_intro']); ?></p>
      <ol class="card-grid card-grid--2">
<?php foreach ($c['doubts'] as $i => $item): ?>
        <li class="card">
          <span class="card__number" aria-hidden="true"><?php echo $i + 1; ?></span>
          <h3><?php echo e($item['title']); ?></h3>
          <p><?php echo e($item['text']); ?></p>
        </li>
<?php endforeach; ?>
      </ol>
    </section>

    <section class="section section--light" aria-labelledby="benefits-heading">
      <p class="eyebrow"><?php echo e($c['benefits_eyebrow']); ?></p>
      <h2 id="benefits-heading" class="section__heading"><?php echo e($c['benefits_title']); ?></h2>
      <ul class="card-grid card-grid--3">
<?php foreach ($c['benefits'] as $item): ?>
        <li class="card">
          <h3><?php echo e($item['title']); ?></h3>
          <p><?php echo e($item['text']); ?></p>
        </li>
<?php endforeach; ?>
      </ul>
    </section>

    <section class="section section--light" aria-labelledby="health-heading">
      <h2 id="health-heading" class="section__heading"><?php echo e($c['health_title']); ?></h2>
      <p><?php echo e($c['health_text']); ?></p>

      <h3><?php echo e($c['steps_title']); ?></h3>
      <ol class="steps">
<?php foreach ($c['steps'] as $step): ?>
        <li><strong><?php echo e($step['title']); ?></strong> <?php echo e($step['text']); ?></li>
<?php endforeach; ?>
      </ol>

<?php if ($screens): ?>
      <div class="screens">
<?php foreach ($screens as $i => $s): ?>
        <figure class="screen">
          <picture>
            <img src="<?php echo ASSETS_PATH . $screensDir . e($s['file']); ?>.webp" alt="<?php echo e($c['screen_note'] . ': ' . $s['title']); ?>" loading="lazy" decoding="async">
          </picture>
          <figcaption>
            <strong><?php echo e($c['screen_label'] . ' ' . ($i + 1) . ' — ' . $s['title']); ?></strong>
            <?php echo e($s['text']); ?>
            <small><?php echo e($c['screen_note']); ?></small>
          </figcaption>
        </figure>
<?php endforeach; ?>
      </div>
<?php endif; ?>
    </section>

    <section class="section section--light" aria-labelledby="offer-heading">
      <h2 id="offer-heading" class="section__heading"><?php echo e($c['offer_title']); ?></h2>
      <ul class="card-grid card-grid--3">
<?php foreach ($c['offer'] as $item): ?>
        <li class="card card--highlight">
          <h3><?php echo e($item['title']); ?></h3>
          <p><?php echo e($item['text']); ?></p>
        </li>
<?php endforeach; ?>
      </ul>

      <h3 class="subsection-title"><?php echo e($c['regimes_title']); ?></h3>
      <ul class="card-grid card-grid--3">
<?php foreach ($c['regimes'] as $item): ?>
        <li class="card">
          <h3><?php echo e($item['title']); ?></h3>
          <p><?php echo e($item['text']); ?></p>
        </li>
<?php endforeach; ?>
      </ul>

      <h3 class="subsection-title"><?php echo e($c['features_title']); ?></h3>
      <ul class="card-grid card-grid--2">
<?php foreach ($c['features'] as $item): ?>
        <li class="card">
          <h3><?php echo e($item['title']); ?></h3>
          <p><?php echo e($item['text']); ?></p>
        </li>
<?php endforeach; ?>
      </ul>
    </section>

    <section class="section section--light" aria-labelledby="faq-heading">
      <h2 id="faq-heading" class="section__heading"><?php echo e($c['faq_title']); ?></h2>
      <div class="faq">
<?php foreach ($c['faq'] as $item): ?>
        <details>
          <summary><?php echo e($item['q']); ?></summary>
          <p><?php echo e($item['a']); ?></p>
        </details>
<?php endforeach; ?>
      </div>
    </section>

    <section class="section cta-band" aria-label="<?php echo e($c['cta']); ?>">
      <p class="cta-band__text"><?php echo e($c['closing']); ?></p>
      <div class="btn-group">
        <?php echo demo_button('product-bottom', $c['cta']); ?>
      </div>
      <p class="small-print"><?php echo e($c['closing_info']); ?> <a href="mailto:info@ibslab.eu">info@ibslab.eu</a></p>
    </section>
  </main>

<?php include INCLUDES_PATH . '/page-end.php'; ?>
