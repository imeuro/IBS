<?php
/**
 * Home: apre con il prodotto Quality Reporting Hub 360.
 * Variabili attese: $lang. Testi in inc/content/{lang}/home.php
 */
$pageKey = 'home';
$bodyClass = 'home page';
$c = require INCLUDES_PATH . '/content/' . $lang . '/home.php';
$extraHead = '  <link rel="preload" as="image" href="' . IMAGES_PATH . '/hero/hero1.webp" type="image/webp" fetchpriority="high">' . "\n";
include INCLUDES_PATH . '/page-start.php';

$heroImages = ['hero1', 'hero2', 'hero3'];
?>
  <main>
    <section class="hero hero--product" aria-labelledby="hero-heading">
      <div class="hero__carousel" aria-hidden="true">
<?php foreach ($heroImages as $i => $img): ?>
        <picture>
          <source srcset="<?php echo IMAGES_PATH; ?>/hero/<?php echo $img; ?>.webp" type="image/webp">
          <img src="<?php echo IMAGES_PATH; ?>/hero/<?php echo $img; ?>.jpg" class="hero__img<?php echo $i === 0 ? ' is-active' : ''; ?>" alt="" <?php echo $i === 0 ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"'; ?> decoding="async">
        </picture>
<?php endforeach; ?>
      </div>
      <div class="hero__overlay" aria-hidden="true"></div>
      <div class="hero__container">
        <div class="hero__content">
          <h1 id="hero-heading" class="hero__heading"><?php echo e($c['hero_title']); ?></h1>
          <p class="hero__text"><?php echo e($c['hero_text']); ?></p>
          <div class="btn-group">
            <?php echo demo_button('home-hero', $c['cta_primary']); ?>
            <a href="<?php echo e(page_url('compliance')); ?>" class="btn btn--secondary"><?php echo e($c['cta_secondary']); ?></a>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php include INCLUDES_PATH . '/page-end.php'; ?>
