<?php
/**
 * Apertura comune delle pagine nuove: <head> con SEO e risorse, header con menu.
 * Variabili attese: $pageKey, $lang, $bodyClass (facoltativa).
 */
$bodyClass = $bodyClass ?? 'page';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

<?php render_seo($pageKey, $lang); ?>
<?php if (!empty($extraHead)) { echo $extraHead; } ?>
  <link rel="preload" as="image" href="<?php echo IMAGES_PATH; ?>/IBS_logo.png" fetchpriority="high">
  <?php include INCLUDES_PATH . '/' . $lang . '/head.php'; ?>
</head>
<body class="<?php echo e($bodyClass); ?>" data-page="<?php echo e($pageKey); ?>">

  <?php include INCLUDES_PATH . '/header.php'; ?>
