<?php
/**
 * Pagina "Richiedi una demo": modulo semplificato.
 * Variabili attese: $lang. Testi in inc/content/{lang}/demo.php
 */
$pageKey = 'demo';
$c = require INCLUDES_PATH . '/content/' . $lang . '/demo.php';
include INCLUDES_PATH . '/page-start.php';

// Messaggi usati dallo script del modulo
$jsMessages = [
    'required' => $c['msg_required'],
    'email' => $c['msg_email'],
    'phone' => $c['msg_phone'],
    'privacy' => $c['msg_privacy'],
    'error' => $c['msg_error'],
    'success' => $c['msg_success'],
];
?>
  <main>
    <section id="demo" class="section section--light section--narrow" aria-labelledby="demo-heading">
      <h1 id="demo-heading" class="section__title"><?php echo e($c['title']); ?></h1>

      <hr class="ibs__divider" />

      <p class="section__lead"><?php echo e($c['intro']); ?></p>
      <p><?php echo e($c['demo_note']); ?></p>

      <form id="demo-form" class="contact-form demo-form" action="<?php echo e(url('process-demo.php')); ?>" method="POST" novalidate
            data-messages="<?php echo e(json_encode($jsMessages, JSON_UNESCAPED_UNICODE)); ?>">
        <input type="hidden" name="lang" value="<?php echo $lang; ?>">
        <input type="hidden" name="origine" value="">

        <!-- Campo di controllo automatico -->
        <div class="form-field-extra" aria-hidden="true">
          <label for="company_url">URL</label>
          <input type="url" id="company_url" name="company_url" tabindex="-1" autocomplete="off">
        </div>

        <p class="form-note"><span class="required">*</span> <?php echo e($c['required_note']); ?></p>

        <div class="form-row">
          <div class="form-group">
            <label for="demo-nome"><?php echo e($c['name']); ?> <span class="required">*</span></label>
            <input type="text" id="demo-nome" name="nome" class="form-input" required aria-required="true" autocomplete="name">
          </div>
          <div class="form-group">
            <label for="demo-azienda"><?php echo e($c['company']); ?> <span class="required">*</span></label>
            <input type="text" id="demo-azienda" name="azienda" class="form-input" required aria-required="true" autocomplete="organization">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="demo-email"><?php echo e($c['email']); ?> <span class="required">*</span></label>
            <input type="email" id="demo-email" name="email" class="form-input" required aria-required="true" autocomplete="email" inputmode="email">
          </div>
          <div class="form-group">
            <label for="demo-ruolo"><?php echo e($c['role']); ?> <span class="form-optional">(<?php echo e($c['optional']); ?>)</span></label>
            <input type="text" id="demo-ruolo" name="ruolo" class="form-input" autocomplete="organization-title">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group form-group--full">
            <label for="demo-flusso"><?php echo e($c['flow']); ?> <span class="form-optional">(<?php echo e($c['optional']); ?>)</span></label>
            <textarea id="demo-flusso" name="flusso" class="form-textarea" rows="4" placeholder="<?php echo e($c['flow_placeholder']); ?>"></textarea>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group form-group--full">
            <label class="checkbox-label">
              <input type="checkbox" id="demo-richiamata" name="richiamata" value="1" aria-controls="demo-telefono-group" aria-expanded="false">
              <span class="checkbox-custom"></span>
              <span class="checkbox-text"><?php echo e($c['callback']); ?></span>
            </label>
          </div>
        </div>

        <div class="form-row" id="demo-telefono-group" hidden>
          <div class="form-group">
            <label for="demo-telefono"><?php echo e($c['phone']); ?> <span class="required">*</span></label>
            <input type="tel" id="demo-telefono" name="telefono" class="form-input" autocomplete="tel" inputmode="tel">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group form-group--full">
            <label class="checkbox-label">
              <input type="checkbox" id="demo-privacy" name="privacy" value="1" required aria-required="true">
              <span class="checkbox-custom"></span>
              <span class="checkbox-text"><?php echo e($c['privacy_before']); ?><a href="<?php echo e(page_url('privacy')); ?>" target="_blank" rel="noopener"><?php echo e($c['privacy_link']); ?></a><?php echo e($c['privacy_after']); ?> <span class="required">*</span></span>
            </label>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group form-group--full">
            <button type="submit" class="form-submit">
              <span class="submit-text"><?php echo e($c['submit']); ?></span>
              <span class="submit-loading" hidden><?php echo e($c['sending']); ?></span>
            </button>
          </div>
        </div>

        <div class="form-message" role="alert" aria-live="assertive" hidden></div>
      </form>

      <div class="form-success" role="status" aria-live="polite" tabindex="-1" hidden></div>
    </section>
  </main>

<?php include INCLUDES_PATH . '/page-end.php'; ?>
