<?php
/**
 * Chiusura comune delle pagine: footer, script del sito e Google Analytics.
 */
include INCLUDES_PATH . '/footer.php';
?>

  <script src="<?php echo assetWithVersionSafe('js/script.js'); ?>" type="module" defer></script>

  <!-- Google Analytics - Non-blocking -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-3CC61R12ZY"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }
    gtag('js', new Date());
    gtag('config', 'G-3CC61R12ZY');
  </script>
</body>
</html>
