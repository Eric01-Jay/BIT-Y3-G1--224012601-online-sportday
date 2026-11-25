// Shared behaviour: confirm dialogs + client-side form validation (the server re-validates everything).
document.addEventListener('submit', (event) => {
  const form = event.target;
  if (!(form instanceof HTMLFormElement)) return;

  const message = form.dataset.confirm;
  if (message && !window.confirm(message)) { event.preventDefault(); return; }

  if ('validate' in form.dataset && !validateForm(form)) event.preventDefault();
});

document.addEventListener('blur', (event) => {
  const el = event.target;
  if (el instanceof HTMLElement && el.form && 'validate' in el.form.dataset && el.matches('input,select,textarea')) validateField(el);
}, true);

function validateField(el) {
  let msg = '';
  const match = el.dataset.match && el.form.elements[el.dataset.match];
  if (!el.checkValidity()) {
    if (el.validity.valueMissing) msg = 'This field is required.';
    else if (el.validity.typeMismatch && el.type === 'email') msg = 'Enter a valid email address.';
    else msg = el.dataset.msg || el.validationMessage;
  } else if (match && el.value !== match.value) {
    msg = 'Passwords do not match.';
  }
  const slot = el.closest('label')?.querySelector('.field-error');
  if (slot) slot.textContent = msg;
  el.classList.toggle('invalid', msg !== '');
  el.setAttribute('aria-invalid', msg ? 'true' : 'false');
  return msg === '';
}

function validateForm(form) {
  let ok = true;
  form.querySelectorAll('input:not([type=hidden]),select,textarea').forEach((el) => { if (!validateField(el)) ok = false; });
  if (!ok) form.querySelector('.invalid')?.focus();
  return ok;
}
