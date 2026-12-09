<!DOCTYPE html>
<?php require_once __DIR__ . '/../config.php'; ?>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <?php render_seo('partners', 'es'); ?>
  
  <link rel="preload" as="image" href="<?php echo IMAGES_PATH; ?>/IBS_logo.png" fetchpriority="high">
  <?php include INCLUDES_PATH . '/es/head.php'; ?>
</head>
<body class="page" data-page="partners">
  
  <?php include INCLUDES_PATH . '/es/header.php'; ?>

  <main>
    <!-- Soluzioni -->
    <section id="partners" class="section section--light" aria-labelledby="partners-heading">

        <h1 id="partners-heading" class="section__title">Partners</h1>

        <hr class="ibs__divider" />

        <div class="section__partner">
          <a href="https://korelabs.co/" target="_blank" rel="noopener noreferrer" title="Visita el sitio de Kore Labs"><img src="<?php echo IMAGES_PATH; ?>/kore_logo.svg" alt="Logo Kore Labs - Partner tecnológico" class="section__partner-logo" width="150" height="60" loading="lazy" decoding="async"></a>
          <div class="section__partner-content">
            <p>Somos el socio esclusivo de <a href="https://korelabs.co/" target="_blank" rel="noopener noreferrer" title="Kore Labs - Product Lifecycle Management">KORE Labs</a>, una empresa de tecnología financiera con sede en Londres que ofrece la primera plataforma dedicada de gestión de productos como servicio para el sector de los servicios financieros. Apoyamos a Kore Labs en todas las actividades de configuración, migración e integración.</p>
            <p>Kore Labs ofrece una solución digital llave en mano para el gobierno y la inteligencia de productos, diseñada específicamente para bancos, aseguradoras y gestores de inversiones.<br>
            Su plataforma modular basada en la nube - <a href="https://korelabs.co/kore-prm/" target="_blank" rel="noopener noreferrer" title="KorePRM - Product Lifecycle Management">KorePRM®</a> -  permite a las organizaciones centralizar los datos de los productos, digitalizar los procesos de principio a fin, reforzar la gobernanza y mantener un proceso de auditoría exhaustivo para cumplir los requisitos normativos. Al mejorar la colaboración y la transparencia, KorePRM® fomenta una mejor toma de decisiones, desbloqueando perspectivas que antes eran inaccesibles.</p>
          </div>
        </div>
        
    </section>
    <section id="partners-content" class="section section--light" aria-labelledby="partner-list-content">

            <div class="vp-col vp-col--stacked">
              <div class="vp-cell vp-cell-partners">
                <div class="vp-text">
                  <strong>Centralizamos los datos creados durante el ciclo de vida de los productos y servicios financieros.</strong>
                  <span class="vp-desc"><br>Somos al producto lo que CRM es al cliente.</span>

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
                  <span>Vista de 360°</span>
                </div>
                <div class="vp-cell-partners-right-item">
                  <h4>Kore Insight</h4>
                  <span>Business Intelligence</span>
                </div>
                <div class="vp-cell-partners-right-item">
                  <h4>Kore Lifecycle</h4>
                  <span>Proceso digitalizado de principio a fin</span>
                </div>
                <div class="vp-cell-partners-right-item">
                  <h4>Kore Audit</h4>
                  <span>Controles y cooperación</span>
                </div>

                <img class="vp-cell-kore-logo" src="<?php echo IMAGES_PATH; ?>/kore_logo.svg" alt="Kore" width="150" height="60" loading="lazy" decoding="async" />
                <img class="vp-cell-ISO-stamp" src="<?php echo IMAGES_PATH; ?>/ISO27001-stamp.png" alt="ISO 27001 certified" width="125" height="120" loading="lazy" decoding="async" />
              </div>

            </div>
      
    </section>

    <?php include INCLUDES_PATH . '/cta-band.php'; ?>
  </main>
  
  <!-- Footer -->
  <?php include INCLUDES_PATH . '/es/footer.php'; ?>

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