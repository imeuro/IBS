/**
 * Meet Our Team: carosello a scorrimento orizzontale (swipe nativo su touch,
 * frecce su desktop) e bio lunghe accorciate con "Leggi tutto".
 */
const carousel = document.querySelector('.team-carousel');

if (carousel) {
  const track = carousel.querySelector('.team-carousel__track');
  const nav = carousel.querySelector('.team-carousel__nav');
  const [prev, next] = carousel.querySelectorAll('.team-carousel__btn');

  // Passo di scorrimento: una scheda più lo spazio tra le schede
  const step = () => {
    const card = track.querySelector('.team-card');
    const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
    return card ? card.getBoundingClientRect().width + gap : track.clientWidth;
  };

  const update = () => {
    const max = track.scrollWidth - track.clientWidth;
    nav.hidden = max <= 1;
    prev.disabled = track.scrollLeft <= 1;
    next.disabled = track.scrollLeft >= max - 1;
  };

  // Scorre di una scheda alla volta. Con clic ravvicinati parte dalla destinazione
  // già richiesta, non dalla posizione a metà animazione.
  let target = null;
  const go = (dir) => {
    const max = track.scrollWidth - track.clientWidth;
    const s = step();
    const from = target !== null && Math.abs(track.scrollLeft - target) > 2 ? target : track.scrollLeft;
    const index = Math.round(from / s) + dir;
    target = Math.max(0, Math.min(index * s, max));
    track.scrollTo({ left: target, behavior: 'smooth' });
  };

  carousel.querySelectorAll('.team-carousel__btn').forEach((btn) => {
    btn.addEventListener('click', () => go(Number(btn.dataset.dir)));
  });

  // Frecce della tastiera quando il carosello ha il focus
  track.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
      e.preventDefault();
      go(e.key === 'ArrowRight' ? 1 : -1);
    }
  });

  // Scorrimento a mano (swipe, trackpad): la destinazione precedente non vale più
  track.addEventListener('pointerdown', () => { target = null; }, { passive: true });
  track.addEventListener('wheel', () => { target = null; }, { passive: true });

  let ticking = false;
  track.addEventListener('scroll', () => {
    if (!ticking) {
      requestAnimationFrame(() => { update(); ticking = false; });
      ticking = true;
    }
  }, { passive: true });

  // Bio: si accorcia solo se è davvero più lunga dello spazio previsto
  const setupBios = () => {
    carousel.querySelectorAll('.team-card__more').forEach((btn) => {
      const bio = document.getElementById(btn.getAttribute('aria-controls'));
      if (btn.getAttribute('aria-expanded') === 'true') return;
      bio.classList.add('is-clamped');
      btn.hidden = bio.scrollHeight <= bio.clientHeight + 1;
      if (btn.hidden) bio.classList.remove('is-clamped');
    });
  };

  carousel.querySelectorAll('.team-card__more').forEach((btn) => {
    btn.addEventListener('click', () => {
      const bio = document.getElementById(btn.getAttribute('aria-controls'));
      const open = btn.getAttribute('aria-expanded') !== 'true';
      btn.setAttribute('aria-expanded', String(open));
      bio.classList.toggle('is-clamped', !open);
      btn.textContent = open ? btn.dataset.less : btn.dataset.more;
    });
  });

  setupBios();
  update();
  window.addEventListener('resize', () => { setupBios(); update(); });
}
