<!DOCTYPE html>
<?php require_once __DIR__ . '/../config.php'; ?>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <?php render_seo('partners', 'en'); ?>
  
  <link rel="preload" as="image" href="<?php echo IMAGES_PATH; ?>/IBS_logo.png" fetchpriority="high">
  <?php include INCLUDES_PATH . '/en/head.php'; ?>
</head>
<body class="page" data-page="partners">
  
  <?php include INCLUDES_PATH . '/en/header.php'; ?>

  <main>
    <!-- Soluzioni -->
    <section id="partners" class="section section--light" aria-labelledby="partners-heading">

        <h1 id="partners-heading" class="section__title">Partners</h1>

        <hr class="ibs__divider" />

        <div class="section__partner">
          <a href="https://korelabs.co/" target="_blank" rel="noopener noreferrer" title="Visita il sito di Kore Labs"><img src="<?php echo IMAGES_PATH; ?>/kore_logo.svg" alt="Logo Kore Labs - Partner tecnologico" class="section__partner-logo" width="150" height="60" loading="lazy" decoding="async"></a>
          <div class="section__partner-content">

            <p>We are an exclusive partner of  <a href="https://korelabs.co/" target="_blank" rel="noopener noreferrer" title="Kore Labs - Product Lifecycle Management">KORE Labs</a>, a London-based Fintech offering the first dedicated Product Management-as-a-Service platform for the financial services industry. We support Kore Labs across all activities related to configuration, migration, and integration.</p>
            <p>Kore Labs offers a digital, turn-key solution for product governance and product intelligence, designed specifically for banks, insurance companies, and investment managers. Its cloud-based, modular platform — <a href="https://korelabs.co/kore-prm/" target="_blank" rel="noopener noreferrer" title="KorePRM - Product Lifecycle Management">KorePRM®</a> — enables organisations to centralise product data, digitise end-to-end processes, strengthen governance, and maintain a comprehensive audit trail to meet regulatory requirements. By enhancing collaboration and transparency, KorePRM® supports better decision-making by unlocking actionable insights that were previously inaccessible.</p>

          </div>
        </div>
        
    </section>
    <section id="partners-content" class="section section--light" aria-labelledby="partners-list-content">

            <div class="vp-col vp-col--stacked">
              <div class="vp-cell vp-cell-partners">
                <div class="vp-text">
                  <strong>We centralise the data created during the life cycle of financial products and services.</strong>
                  <span class="vp-desc"><br>We are to the Product what CRM is to the Customer.</span>

                  <ul class="vp-desc vp-award-list">
                    <li class="vp-award-list-item">
                      <img src="<?php echo IMAGES_PATH; ?>/awards/Innovate_UK_grant_winner-women_2025.png" alt="Innovate UK Grant Winner 2025" />
                    </li>
                    <li class="vp-award-list-item">
                      <img src="<?php echo IMAGES_PATH; ?>/awards/Innovate_UK_grant_winner_2024.png" alt="Innovate UK Grant Winner 2024" />
                    </li>
                    <li class="vp-award-list-item">
                      <img src="<?php echo IMAGES_PATH; ?>/awards/Innovate_UK_grant_winner_2023.png" alt="Innovate UK Grant Winner 2023" />
                    </li>
                    <li class="vp-award-list-item">
                      <img src="<?php echo IMAGES_PATH; ?>/awards/Innovate_UK_grant_winner_2021.png" alt="Innovate UK Grant Winner 2021" />
                    </li>
                    <li class="vp-award-list-item">
                      <img src="<?php echo IMAGES_PATH; ?>/awards/Innovate_UK_grant_winner_2019.png" alt="Innovate UK Grant Winner 2019" />
                    </li>
                  </ul>

                  <ul class="vp-desc vp-award-logos">
                    <li class="vp-award-logos-item">
                      <img src="<?php echo IMAGES_PATH; ?>/awards/rise-barclays.png" alt="RISE by Barclays" />
                    </li>
                    <li class="vp-award-logos-item">
                      <img src="<?php echo IMAGES_PATH; ?>/awards/money20-20w.png" alt="Money 20/20" />
                    </li>
                    <li class="vp-award-logos-item">
                      <img src="<?php echo IMAGES_PATH; ?>/awards/sifted.png" alt="Sifted" />
                    </li>
                    <li class="vp-award-logos-item">
                      <img src="<?php echo IMAGES_PATH; ?>/awards/PwC-raise.png" alt="PwC Raise | ventures" />
                    </li>
                  </ul>

                </div>
              </div>
              
              <div class="vp-cell vp-cell-partners vp-cell-partners-right">
                <div class="vp-cell-partners-right-item">
                  <h4>Kore Catalogue</h4>
                  <span>360 degree view</span>
                </div>
                <div class="vp-cell-partners-right-item">
                  <h4>Kore Insight</h4>
                  <span>Business Intelligence</span>
                </div>
                <div class="vp-cell-partners-right-item">
                  <h4>Kore Lifecycle</h4>
                  <span>End-to-end digitalised process</span>
                </div>
                <div class="vp-cell-partners-right-item">
                  <h4>Kore Audit</h4>
                  <span>Controls and cooperation</span>
                </div>

                <img class="vp-cell-kore-logo" src="<?php echo IMAGES_PATH; ?>/kore_logo.svg" alt="Kore" width="150" height="60" loading="lazy" decoding="async" />
                <img class="vp-cell-ISO-stamp" src="<?php echo IMAGES_PATH; ?>/ISO27001-stamp.png" alt="ISO 27001 certified" width="125" height="120" loading="lazy" decoding="async" />
              </div>

            </div>
      
    </section>
    <?php include INCLUDES_PATH . '/cta-band.php'; ?>
  </main>
  
  <!-- Footer -->
  <?php include INCLUDES_PATH . '/en/footer.php'; ?>

  <!-- Scripts - Optimized for LCP -->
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