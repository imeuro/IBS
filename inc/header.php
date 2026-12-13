<?php
/**
 * Header condiviso dalle tre lingue: selettore lingua, logo, menu e pulsante demo.
 * Lingua e pagina correnti arrivano da render_seo().
 */
$lang = $GLOBALS['CURRENT_LANG'];

$headerLabels = [
    'it' => [
        'lang_bar' => 'Selezione lingua',
        'nav' => 'Navigazione principale',
        'menu_open' => 'Apri menu di navigazione',
        'menu' => 'Menu',
        'close' => 'Chiudi',
        'compliance' => 'QRH360',
        'plm' => 'PLM / POG',
        'about' => 'Chi siamo',
        'team' => 'Meet Our Team',
        'partners' => 'Partner',
        'contacts_group' => 'Contatti',
        'contacts' => 'Contattaci',
        'careers' => 'Lavora con noi',
    ],
    'en' => [
        'lang_bar' => 'Language selection',
        'nav' => 'Main navigation',
        'menu_open' => 'Open navigation menu',
        'menu' => 'Menu',
        'close' => 'Close',
        'compliance' => 'QRH360',
        'plm' => 'PLM / POG',
        'about' => 'About us',
        'team' => 'Meet Our Team',
        'partners' => 'Partners',
        'contacts_group' => 'Contacts',
        'contacts' => 'Contact us',
        'careers' => 'Work with us',
    ],
    'es' => [
        'lang_bar' => 'Selección de idioma',
        'nav' => 'Navegación principal',
        'menu_open' => 'Abrir menú de navegación',
        'menu' => 'Menú',
        'close' => 'Cerrar',
        'compliance' => 'QRH360',
        'plm' => 'PLM / POG',
        'about' => 'Quiénes somos',
        'team' => 'Meet Our Team',
        'partners' => 'Partners',
        'contacts_group' => 'Contacto',
        'contacts' => 'Contacta con nosotros',
        'careers' => 'Trabaja con nosotros',
    ],
];
$t = $headerLabels[$lang];

$languages = [
    'en' => ['flag' => 'uk.svg', 'name' => 'English', 'title' => 'Switch to English version', 'alt' => 'English flag'],
    'it' => ['flag' => 'it.svg', 'name' => 'Italiano', 'title' => 'Cambia a versione italiana', 'alt' => 'Bandiera italiana'],
    'es' => ['flag' => 'es.svg', 'name' => 'Español', 'title' => 'Cambiar a versión en español', 'alt' => 'Bandera española'],
];

$current = $GLOBALS['CURRENT_PAGE'];
$navLink = function ($key, $label, $title = '') use ($current) {
    $attr = $key === $current ? ' aria-current="page"' : '';
    if ($title !== '') $attr .= ' title="' . e($title) . '" aria-label="' . e($title) . '"';
    return '<a href="' . e(page_url($key)) . '"' . $attr . '>' . e($label) . '</a>';
};
?>
  <div class="topbar" aria-label="<?php echo e($t['lang_bar']); ?>">
    <div class="topbar__lang">
<?php foreach ($languages as $code => $info): ?>
        <a<?php echo $code === $lang ? ' class="current" aria-current="true"' : ''; ?> href="<?php echo e(lang_switch_url($code)); ?>" title="<?php echo e($info['title']); ?>" hreflang="<?php echo $code; ?>" lang="<?php echo $code; ?>"><img src="<?php echo IMAGES_PATH; ?>/<?php echo $info['flag']; ?>" alt="<?php echo e($info['alt']); ?>" title="<?php echo e($info['name']); ?>" width="24" height="24" loading="lazy" decoding="async"></a>
<?php endforeach; ?>
    </div>
  </div>

  <header class="header" role="banner">
    <div class="header__container">
      <div class="header__title"><a href="<?php echo e(page_url('home')); ?>"><img src="<?php echo IMAGES_PATH; ?>/IBS_logo.png" alt="Logo IBS Lab - Innovative Banking Solutions" class="header__logo" width="200" height="80" fetchpriority="high" decoding="sync"></a></div>

      <!-- Hamburger Button per Mobile -->
      <button class="header__hamburger" aria-label="<?php echo e($t['menu_open']); ?>" aria-expanded="false">
        <img src="<?php echo IMAGES_PATH; ?>/hamb.svg" alt="<?php echo e($t['menu']); ?>" class="header__hamburger-icon" width="24" height="24">
        <img src="<?php echo IMAGES_PATH; ?>/close.svg" alt="<?php echo e($t['close']); ?>" class="header__close-icon" width="24" height="24">
      </button>

      <nav class="header__nav" aria-label="<?php echo e($t['nav']); ?>">
        <ul class="nav__list">
          <li class="nav__item"><?php echo $navLink('compliance', $t['compliance'], 'Quality Reporting Hub 360'); ?></li>
          <li class="nav__item"><?php echo $navLink('plm-pog', $t['plm']); ?></li>
          <li class="nav__item has-submenu">
            <a href="#chi-siamo"><?php echo e($t['about']); ?></a>
            <ul class="nav__submenu">
              <li><?php echo $navLink('team', $t['team']); ?></li>
              <li><?php echo $navLink('partners', $t['partners']); ?></li>
            </ul>
          </li>
          <li class="nav__item has-submenu">
            <a href="#contatti"><?php echo e($t['contacts_group']); ?></a>
            <ul class="nav__submenu">
              <li><?php echo $navLink('contacts', $t['contacts']); ?></li>
              <li><?php echo $navLink('careers', $t['careers']); ?></li>
            </ul>
          </li>
          <li class="nav__item nav__item--cta"><?php echo demo_button('menu', null, 'nav__cta'); ?></li>
        </ul>
      </nav>
    </div>

    <!-- Overlay per chiudere il menu -->
    <div class="header__overlay" aria-hidden="true"></div>
  </header>
