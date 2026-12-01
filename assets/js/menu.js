// The mobile menu: the "Menu" button opens and closes the main navigation.
export function initMenu() {
  const button = document.querySelector('.top .menu');
  const nav = document.getElementById('menu');

  if (!button || !nav) return;

  button.addEventListener('click', () => {
    const open = button.getAttribute('aria-expanded') !== 'true';
    button.setAttribute('aria-expanded', String(open));
    nav.classList.toggle('open', open);
  });
}
