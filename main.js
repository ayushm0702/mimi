/* Shared script: mobile menu, counters, form validation, confirm dialogs. */
const menuBtn = document.querySelector('.menu-btn');
menuBtn?.addEventListener('click', () => {
  const open = document.getElementById('menu').classList.toggle('open');
  menuBtn.setAttribute('aria-expanded', open);
});

// Count up the statistics when they scroll into view.
const counters = document.querySelectorAll('[data-count]');
if (counters.length) {
  const observer = new IntersectionObserver(entries => entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    observer.unobserve(entry.target);
    const end = Number(entry.target.dataset.count);
    let step = 0;
    const timer = setInterval(() => {
      step++;
      entry.target.textContent = Math.round(end * step / 40).toLocaleString('en-IN') + '+';
      if (step === 40) clearInterval(timer);
    }, 30);
  }));
  counters.forEach(c => observer.observe(c));
}

// JavaScript form validation for any <form data-validate>.
function fieldMessage(field) {
  const v = field.validity;
  if (field.dataset.match && field.value !== field.form.elements[field.dataset.match].value) return 'Passwords do not match.';
  if (field.name === 'destination' && field.value && field.value === field.form.elements.origin?.value) return 'Choose a different port from the origin.';
  if (field.type === 'file' && field.files[0] && field.files[0].size > 2 * 1024 * 1024) return 'File must be 2 MB or smaller.';
  if (v.valueMissing) return 'This field is required.';
  if (v.typeMismatch) return 'Enter a valid ' + field.type + '.';
  if (v.patternMismatch) return field.title || 'Invalid format.';
  if (v.tooShort) return 'Use at least ' + field.minLength + ' characters.';
  if (v.rangeUnderflow || v.rangeOverflow || v.badInput) return 'Enter a number in the allowed range.';
  return '';
}

function validateForm(form) {
  let valid = true;
  form.querySelectorAll('input, select, textarea').forEach(field => {
    if (field.type === 'hidden' || field.type === 'checkbox') return;
    field.parentElement.querySelector('.field-error')?.remove();
    const message = fieldMessage(field);
    field.setAttribute('aria-invalid', Boolean(message));
    if (message) {
      const note = document.createElement('span');
      note.className = 'field-error';
      note.textContent = message;
      field.after(note);
      valid = false;
    }
  });
  return valid;
}

document.querySelectorAll('form[data-validate]').forEach(form => {
  form.noValidate = true; // show our own messages; HTML5 rules still supply the checks
  form.addEventListener('submit', event => {
    if (!validateForm(form)) {
      event.preventDefault();
      form.querySelector('[aria-invalid="true"]')?.focus();
    }
  });
});

document.querySelectorAll('[data-confirm]').forEach(button =>
  button.addEventListener('click', event => {
    if (!confirm(button.dataset.confirm)) event.preventDefault();
  }));
