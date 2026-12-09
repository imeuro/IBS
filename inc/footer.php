<?php
/**
 * Footer condiviso dalle tre lingue.
 */
$lang = $GLOBALS['CURRENT_LANG'];
$footerLabels = [
    'it' => ['contacts' => 'Contatti', 'mail_title' => 'Scrivi a IBS Lab', 'linkedin_title' => 'Seguici su LinkedIn',
             'vat' => 'P. IVA', 'rea' => 'C.C.I.A.A. Milano, REA', 'office' => 'Sede legale', 'city' => 'Milano',
             'privacy' => 'Privacy Policy', 'cookie' => 'Cookie Policy', 'rights' => 'Tutti i diritti riservati.'],
    'en' => ['contacts' => 'Contacts', 'mail_title' => 'Write to IBS Lab', 'linkedin_title' => 'Follow us on LinkedIn',
             'vat' => 'VAT No.', 'rea' => 'Milan Chamber of Commerce, REA', 'office' => 'Registered office', 'city' => 'Milan',
             'privacy' => 'Privacy Policy', 'cookie' => 'Cookie Policy', 'rights' => 'All rights reserved.'],
    'es' => ['contacts' => 'Contacto', 'mail_title' => 'Escribe a IBS Lab', 'linkedin_title' => 'Síguenos en LinkedIn',
             'vat' => 'NIF IVA', 'rea' => 'C.C.I.A.A. Milán, REA', 'office' => 'Sede social', 'city' => 'Milán',
             'privacy' => 'Política de privacidad', 'cookie' => 'Política de cookies', 'rights' => 'Todos los derechos reservados.'],
];
$f = $footerLabels[$lang];
?>
<footer id="contatti" class="footer" aria-labelledby="contatti-heading" role="contentinfo">
    <div class="footer__columns">
        <div class="footer__col">
            <h2 id="contatti-heading"><?php echo e($f['contacts']); ?></h2>
            <address>
            <p class="footer__social-item"><a href="mailto:info@ibslab.eu" title="<?php echo e($f['mail_title']); ?>"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" aria-hidden="true"
                viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                <path
                d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48L48 64zM0 176L0 384c0 35.3 28.7 64 64 64l384 0c35.3 0 64-28.7 64-64l0-208L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z" />
            </svg> info@ibslab.eu</a></p>
            <p class="footer__social-item"><a href="https://www.linkedin.com/company/ibslab" target="_blank" rel="noopener noreferrer" title="<?php echo e($f['linkedin_title']); ?>"><svg
                xmlns="http://www.w3.org/2000/svg" width="20" height="20" aria-hidden="true"
                viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                <path
                    d="M100.3 448H7.4V148.9h92.9zM53.8 108.1C24.1 108.1 0 83.5 0 53.8a53.8 53.8 0 0 1 107.6 0c0 29.7-24.1 54.3-53.8 54.3zM447.9 448h-92.7V302.4c0-34.7-.7-79.2-48.3-79.2-48.3 0-55.7 37.7-55.7 76.7V448h-92.8V148.9h89.1v40.8h1.3c12.4-23.5 42.7-48.3 87.9-48.3 94 0 111.3 61.9 111.3 142.3V448z" />
                </svg> @ibslab</a></p>
            </address>
        </div>
        <div class="footer__divider" aria-hidden="true"></div>
        <div class="footer__col">
            <h2>IBS Lab S.r.l.</h2>
            <p><strong><?php echo e($f['office']); ?>:</strong> Via Paolo Da Cannobio 9 - 20122 <?php echo e($f['city']); ?><br>
            <strong><?php echo e($f['vat']); ?>:</strong> 13957350963<br>
            <strong><?php echo e($f['rea']); ?>:</strong> MI 2752937<br>
            <strong>PEC:</strong> <a href="mailto:IBSLab@legalmail.it">IBSLab@legalmail.it</a></p>
        </div>
        <div class="footer__divider" aria-hidden="true"></div>
        <div class="footer__col">
            <h3>&nbsp;</h3>
            <p>
                <a href="<?php echo e(page_url('privacy')); ?>"><?php echo e($f['privacy']); ?></a><br><br>
                <a href="<?php echo e(page_url('cookie')); ?>"><?php echo e($f['cookie']); ?></a>
            </p>
        </div>
    </div>
</footer>

<div class="copyright-bar" aria-label="Copyright">© <?php echo date('Y'); ?> IBS Lab S.r.l. <?php echo e($f['rights']); ?></div>
