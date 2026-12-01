// Morzsa Bakery: the mobile menu and one-off reveals. (The pre-order is a Lapis form: forms/preorder.php.)
// Runs as a module (deferred) and binds only the parts that are on the page.
import { initMenu } from './menu.js';
// htmx: the journal's "More posts" button and the live product search.
import 'htmx.org';

initMenu();

const io = new IntersectionObserver((entries) => entries.forEach((e) => {
  if (e.isIntersecting) { e.target.classList.add('seen'); io.unobserve(e.target); }
}), { threshold: 0.3 });

document.querySelectorAll('.rv').forEach((el) => io.observe(el));
