document.addEventListener('DOMContentLoaded', function () {
  const animateItems = document.querySelectorAll('.animate');
  const observer = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.1,
  });
  animateItems.forEach(function(el) {
    observer.observe(el);
  });

  const form = document.querySelector('.contact-form');
  if (!form) {
    return;
  }
  const fields = {
    contact_name: { required: true, message: 'Enter your name.' },
    contact_email: { required: true, email: true, message: 'Enter a valid email.' },
    contact_message: { required: true, message: 'Tell us a little about your project.' }
  };

  function showError(input, message) {
    input.setAttribute('aria-invalid', 'true');
    let error = input.parentElement.querySelector('.field-error');
    if (!error) {
      error = document.createElement('span');
      error.className = 'field-error';
      input.parentElement.appendChild(error);
    }
    error.textContent = message;
  }

  function clearError(input) {
    input.removeAttribute('aria-invalid');
    const error = input.parentElement.querySelector('.field-error');
    if (error) {
      error.textContent = '';
    }
  }

  function validateInput(input) {
    const name = input.name;
    if (!fields[name]) {
      return true;
    }
    const value = input.value.trim();
    if (fields[name].required && !value) {
      showError(input, fields[name].message);
      return false;
    }
    if (fields[name].email) {
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailPattern.test(value)) {
        showError(input, fields[name].message);
        return false;
      }
    }
    clearError(input);
    return true;
  }

  Object.keys(fields).forEach(function(name) {
    const input = form.querySelector('[name="' + name + '"]');
    if (input) {
      input.addEventListener('blur', function() {
        validateInput(input);
      });
    }
  });

  form.addEventListener('submit', function(event) {
    let valid = true;
    Object.keys(fields).forEach(function(name) {
      const input = form.querySelector('[name="' + name + '"]');
      if (input) {
        valid = validateInput(input) && valid;
      }
    });
    if (!valid) {
      event.preventDefault();
    }
  });
});
