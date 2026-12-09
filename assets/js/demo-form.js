/**
 * Modulo "Richiedi una demo": telefono solo per chi chiede la richiamata,
 * validazione, invio e conferma mostrata solo a invio riuscito.
 */
import { trackEvent } from './tracking.js';

const form = document.getElementById('demo-form');

if (form) {
  const messages = JSON.parse(form.dataset.messages || '{}');
  const messageBox = form.querySelector('.form-message');
  const successBox = document.querySelector('.form-success');
  const submitButton = form.querySelector('.form-submit');
  const submitText = form.querySelector('.submit-text');
  const submitLoading = form.querySelector('.submit-loading');
  const callback = form.querySelector('#demo-richiamata');
  const phoneGroup = document.getElementById('demo-telefono-group');
  const phone = form.querySelector('#demo-telefono');
  const privacy = form.querySelector('#demo-privacy');

  // Pagina da cui arriva l'utente, utile al commerciale
  const origin = form.querySelector('input[name="origine"]');
  if (origin && document.referrer) {
    try {
      const ref = new URL(document.referrer);
      if (ref.host === window.location.host) origin.value = ref.pathname;
    } catch (e) { /* referrer non valido */ }
  }

  const togglePhone = () => {
    const show = callback.checked;
    phoneGroup.hidden = !show;
    callback.setAttribute('aria-expanded', String(show));
    phone.required = show;
    phone.setAttribute('aria-required', String(show));
    if (!show) {
      phone.value = '';
      phone.classList.remove('error');
    }
  };
  callback.addEventListener('change', togglePhone);
  togglePhone();

  const showError = (text) => {
    messageBox.textContent = text;
    messageBox.className = 'form-message error';
    messageBox.hidden = false;
  };

  const markInvalid = (field) => {
    field.classList.add('error');
    field.setAttribute('aria-invalid', 'true');
  };

  form.querySelectorAll('.form-input, .form-textarea').forEach((field) => {
    field.addEventListener('input', () => {
      field.classList.remove('error');
      field.removeAttribute('aria-invalid');
    });
  });

  const validate = () => {
    form.querySelectorAll('.error').forEach((el) => {
      el.classList.remove('error');
      el.removeAttribute('aria-invalid');
    });

    const required = ['#demo-nome', '#demo-azienda', '#demo-email'].map((s) => form.querySelector(s));
    const missing = required.filter((field) => !field.value.trim());
    if (missing.length) {
      missing.forEach(markInvalid);
      missing[0].focus();
      return messages.required;
    }

    const email = form.querySelector('#demo-email');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
      markInvalid(email);
      email.focus();
      return messages.email;
    }

    if (callback.checked && phone.value.replace(/[^\d+]/g, '').length < 6) {
      markInvalid(phone);
      phone.focus();
      return messages.phone;
    }

    if (!privacy.checked) {
      privacy.focus();
      return messages.privacy;
    }

    return null;
  };

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    messageBox.hidden = true;

    const problem = validate();
    if (problem) {
      showError(problem);
      return;
    }

    submitButton.disabled = true;
    submitText.hidden = true;
    submitLoading.hidden = false;

    try {
      const response = await fetch(form.action, { method: 'POST', body: new FormData(form) });
      const result = await response.json();

      if (!result.success) {
        showError(result.message || messages.error);
        return;
      }

      // Invio riuscito: il modulo lascia il posto alla conferma
      trackEvent('generate_lead', { form_name: 'demo', lead_source: origin ? origin.value || 'diretto' : 'diretto' });
      form.hidden = true;
      successBox.textContent = result.message || messages.success;
      successBox.hidden = false;
      successBox.focus();
    } catch (error) {
      showError(messages.error);
    } finally {
      submitButton.disabled = false;
      submitText.hidden = false;
      submitLoading.hidden = true;
    }
  });
}
