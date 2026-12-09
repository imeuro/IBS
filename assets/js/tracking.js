/**
 * Misurazione del percorso verso la richiesta di demo (Google Analytics 4).
 *
 * Eventi inviati:
 * - demo_cta_click  { cta_position, page_path }  click su un pulsante "Richiedi una demo"
 * - generate_lead   { form_name: 'demo', ... }    invio riuscito del modulo demo (da demo-form.js)
 *
 * Le visite alla pagina prodotto sono già misurate dai page_view standard.
 */
export const trackEvent = (name, params = {}) => {
  if (typeof window.gtag === 'function') {
    window.gtag('event', name, params);
  }
};

export const initCtaTracking = () => {
  document.addEventListener('click', (event) => {
    const cta = event.target.closest('[data-cta="demo"]');
    if (!cta) return;
    trackEvent('demo_cta_click', {
      cta_position: cta.dataset.ctaPosition || 'non-indicata',
      page_path: window.location.pathname,
    });
  });
};
