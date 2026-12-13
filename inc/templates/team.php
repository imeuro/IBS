<?php
/**
 * Pagina Meet Our Team: introduzione e carosello delle persone.
 * Variabili attese: $lang. Testi in inc/content/{lang}/team.php, persone in inc/content/team-people.php
 */
$pageKey = 'team';
$c = require INCLUDES_PATH . '/content/' . $lang . '/team.php';
$team = require INCLUDES_PATH . '/content/team-people.php';
include INCLUDES_PATH . '/page-start.php';

// Iniziali per la foto segnaposto: "Alessandro Di Ielsi" -> "AD"
$initials = function ($name) {
    $parts = preg_split('/\s+/', trim($name));
    return mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
};
?>
  <main>
    <section id="team" class="section section--light" aria-labelledby="team-heading">

      <h1 id="team-heading" class="section__title"><?php echo e($c['title']); ?></h1>

      <hr class="ibs__divider" />

      <p class="section__lead"><?php echo e($c['intro']); ?></p>

      <div class="team-carousel" role="region" aria-roledescription="carousel" aria-labelledby="team-carousel-title">
        <div class="team-carousel__head">
          <h2 id="team-carousel-title" class="team-carousel__title"><?php echo e($c['carousel_title']); ?></h2>
          <div class="team-carousel__nav">
            <button type="button" class="team-carousel__btn" data-dir="-1" aria-controls="team-track" aria-label="<?php echo e($c['prev']); ?>" disabled>
              <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <button type="button" class="team-carousel__btn" data-dir="1" aria-controls="team-track" aria-label="<?php echo e($c['next']); ?>">
              <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
          </div>
        </div>

        <ul id="team-track" class="team-carousel__track" tabindex="0" aria-label="<?php echo e($c['carousel_title']); ?>">
<?php foreach ($team['people'] as $key => $p):
    $bio = $c['bios'][$key] ?? '';
    $photoFile = 'people/' . $key . '.webp';
    $hasPhoto = is_file(ROOT_PATH . '/assets/img/' . $photoFile);
?>
          <li class="team-card">
            <div class="team-card__photo<?php echo $hasPhoto ? ' has-photo' : ''; ?>">
<?php if ($hasPhoto): ?>
              <img class="team-card__img" src="<?php echo IMAGES_PATH . '/' . $photoFile; ?>" alt="<?php echo e($p['name']); ?>" width="640" height="480" loading="lazy" decoding="async">
<?php else: ?>
              <span class="team-card__initials" aria-hidden="true"><?php echo e($initials($p['name'])); ?></span>
<?php endif; ?>
            </div>
            <div class="team-card__body">
              <div class="team-card__head">
<?php if ($hasPhoto): ?>
                <span class="team-card__initials team-card__badge" aria-hidden="true"><?php echo e($initials($p['name'])); ?></span>
<?php endif; ?>
                <div class="team-card__id">
                  <p class="team-card__role"><?php echo e($p['role']); ?></p>
                  <h3 class="team-card__name"><?php echo e($p['name']); ?></h3>
                  <p class="team-card__role-full"><?php echo e($p['role_full']); ?></p>
                </div>
              </div>
<?php if ($bio !== ''): ?>
              <p class="team-card__bio" id="bio-<?php echo e($key); ?>"><?php echo e($bio); ?></p>
              <button type="button" class="team-card__more" aria-expanded="false" aria-controls="bio-<?php echo e($key); ?>"
                      data-more="<?php echo e($c['more']); ?>" data-less="<?php echo e($c['less']); ?>" hidden><?php echo e($c['more']); ?></button>
<?php endif; ?>
<?php if ($team['show_linkedin'] && $p['linkedin'] !== ''): ?>
              <a class="team-card__linkedin" href="<?php echo e($p['linkedin']); ?>" target="_blank" rel="noopener" aria-label="<?php echo e($c['linkedin'] . ' ' . $p['name']); ?>">
                <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>
              </a>
<?php endif; ?>
            </div>
          </li>
<?php endforeach; ?>
        </ul>
      </div>

      <hr class="ibs__divider" />

      <div class="section__twocolumns">
        <div class="twocolumns-icon left">
          <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 640 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M48 48l88 0c13.3 0 24-10.7 24-24s-10.7-24-24-24L32 0C14.3 0 0 14.3 0 32L0 136c0 13.3 10.7 24 24 24s24-10.7 24-24l0-88zM175.8 224a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm-26.5 32C119.9 256 96 279.9 96 309.3c0 14.7 11.9 26.7 26.7 26.7l56.1 0c8-34.1 32.8-61.7 65.2-73.6c-7.5-4.1-16.2-6.4-25.3-6.4l-69.3 0zm368 80c14.7 0 26.7-11.9 26.7-26.7c0-29.5-23.9-53.3-53.3-53.3l-69.3 0c-9.2 0-17.8 2.3-25.3 6.4c32.4 11.9 57.2 39.5 65.2 73.6l56.1 0zm-89.4 0c-8.6-24.3-29.9-42.6-55.9-47c-3.9-.7-7.9-1-12-1l-80 0c-4.1 0-8.1 .3-12 1c-26 4.4-47.3 22.7-55.9 47c-2.7 7.5-4.1 15.6-4.1 24c0 13.3 10.7 24 24 24l176 0c13.3 0 24-10.7 24-24c0-8.4-1.4-16.5-4.1-24zM464 224a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm-80-32a64 64 0 1 0 -128 0 64 64 0 1 0 128 0zM504 48l88 0 0 88c0 13.3 10.7 24 24 24s24-10.7 24-24l0-104c0-17.7-14.3-32-32-32L504 0c-13.3 0-24 10.7-24 24s10.7 24 24 24zM48 464l0-88c0-13.3-10.7-24-24-24s-24 10.7-24 24L0 480c0 17.7 14.3 32 32 32l104 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-88 0zm456 0c-13.3 0-24 10.7-24 24s10.7 24 24 24l104 0c17.7 0 32-14.3 32-32l0-104c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 88-88 0z"/></svg>
        </div>
        <div class="twocolumns-text right">
          <p><?php echo $c['about_html']; ?></p>
        </div>
      </div>

    </section>
    <?php include INCLUDES_PATH . '/cta-band.php'; ?>
  </main>
<?php include INCLUDES_PATH . '/page-end.php'; ?>
