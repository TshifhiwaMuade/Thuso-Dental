/* The menu button on small screens. Without this script the links stay on show. */
document.documentElement.classList.add('js');

document.addEventListener('DOMContentLoaded', () => {
  const button = document.querySelector('.menu-button');
  const nav = document.getElementById('site-nav');
  const set = open => {
    button.setAttribute('aria-expanded', String(open));
    nav.classList.toggle('open', open);
  };
  button.addEventListener('click', () => set(button.getAttribute('aria-expanded') !== 'true'));
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
      set(false);
      button.focus();
    }
  });
  // An open menu is tall enough to hide whatever is focused below it.
  const header = document.querySelector('.site-header');
  document.addEventListener('keyup', event => {
    if (event.key === 'Tab' && !header.contains(document.activeElement)) set(false);
  });
  document.addEventListener('click', event => {
    if (event.target.closest('a')) set(false);
  });
});
