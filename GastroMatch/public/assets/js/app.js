document.addEventListener('DOMContentLoaded', () => {
  const menu = document.querySelector('.mobile-menu');
  const nav = document.querySelector('.nav-links');
  if (menu && nav) menu.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    menu.setAttribute('aria-expanded', open ? 'true' : 'false');
    menu.textContent = open ? '×' : '☰';
  });
  document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', () => {
      const button = form.querySelector('button[type="submit"],button:not([type])');
      if (button && !button.disabled) {
        button.dataset.originalText = button.textContent;
        button.disabled = true;
        button.textContent = 'Aguarde...';
        window.setTimeout(() => { button.disabled = false; button.textContent = button.dataset.originalText; }, 5000);
      }
    });
  });
});
