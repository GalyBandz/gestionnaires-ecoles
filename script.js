const formFields = document.querySelectorAll('.form-group input, .form-group textarea, .form-group select');

formFields.forEach((field) => {
  field.addEventListener('focus', () => {
    field.parentElement.classList.add('focused');
  });

  field.addEventListener('blur', () => {
    if (!field.value) {
      field.parentElement.classList.remove('focused');
    }
  });
});

const form = document.querySelector('.control-form');
if (form) {
  form.addEventListener('submit', (event) => {
    event.preventDefault();
    const submitButton = form.querySelector('button[type="submit"]');
    submitButton.disabled = true;
    submitButton.innerText = 'Envoi en cours...';

    setTimeout(() => {
      submitButton.innerText = 'Message envoyé ✓';
      submitButton.classList.add('btn-primary');
      submitButton.disabled = false;
      form.reset();
      formFields.forEach((field) => {
        field.parentElement.classList.remove('focused');
      });
    }, 1200);
  });
}
