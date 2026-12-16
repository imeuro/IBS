/**
 * Meet Our Team: le bio lunghe si accorciano con "Leggi tutto",
 * che apre e chiude insieme le bio di tutte le schede.
 */
const grid = document.querySelector('.team-grid');

if (grid) {
  // Bio: si accorcia solo se è davvero più lunga dello spazio previsto
  const setupBios = () => {
    grid.querySelectorAll('.team-card__more').forEach((btn) => {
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
    void grid.offsetHeight;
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
  const moreButtons = [...grid.querySelectorAll('.team-card__more')];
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
  window.addEventListener('resize', setupBios);
}
