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

  // Apertura e chiusura graduali: anima l'altezza tra la bio accorciata e quella intera
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const DURATION = 450;
  let animating = false;
  const animateBios = (bios, open, done) => {
    if (reduceMotion.matches) {
      bios.forEach((bio) => bio.classList.toggle('is-clamped', !open));
      done();
      return;
    }
    const from = bios.map((bio) => bio.getBoundingClientRect().height);
    // misura l'altezza d'arrivo
    bios.forEach((bio) => bio.classList.toggle('is-clamped', !open));
    const to = bios.map((bio) => bio.getBoundingClientRect().height);
    // durante la chiusura il testo resta intero e viene tagliato dall'altezza;
    // i puntini di sospensione tornano solo alla fine
    if (!open) bios.forEach((bio) => bio.classList.remove('is-clamped'));
    animating = true;
    bios.forEach((bio, i) => {
      bio.style.overflow = 'hidden';
      bio.style.height = from[i] + 'px';
    });
    void carousel.offsetHeight;
    bios.forEach((bio, i) => {
      bio.style.transition = `height ${DURATION}ms ease`;
      bio.style.height = to[i] + 'px';
    });
    setTimeout(() => {
      bios.forEach((bio) => {
        bio.style.transition = bio.style.height = bio.style.overflow = '';
        bio.classList.toggle('is-clamped', !open);
      });
      animating = false;
      done();
    }, DURATION + 30);
  };

  // "Leggi tutto" apre (e chiude) le bio di tutte le schede insieme,
  // così le schede restano alla stessa altezza senza vuoti
  const moreButtons = [...carousel.querySelectorAll('.team-card__more')];
  moreButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      if (animating) return;
      const open = btn.getAttribute('aria-expanded') !== 'true';
      moreButtons.forEach((b) => {
        b.setAttribute('aria-expanded', String(open));
        b.textContent = open ? b.dataset.less : b.dataset.more;
      });
      const bios = moreButtons.map((b) => document.getElementById(b.getAttribute('aria-controls')));
      animateBios(bios, open, () => {
        if (open) return;
        // dopo la chiusura riporta in vista la scheda se è finita sopra lo schermo
        const card = btn.closest('.team-card');
        if (card.getBoundingClientRect().top < 0) card.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
      });
    });
  });

  setupBios();
  update();
  window.addEventListener('resize', () => { setupBios(); update(); });
}
