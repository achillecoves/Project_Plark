const navbar = document.getElementById('navbar');
const hamburger = document.getElementById('hamburger');
const navLinks = document.getElementById('navLinks');
const navActions = document.getElementById('navActions');

window.addEventListener('scroll', () => {
navbar.classList.toggle('scrolled', window.scrollY > 20);
});

hamburger.addEventListener('click', () => {
navLinks.classList.toggle('open');
navActions.classList.toggle('open');
});

document.querySelectorAll('a[href^="#"]').forEach(a => {
a.addEventListener('click', e => {
    const target = document.querySelector(a.getAttribute('href'));
    if (target) {
    e.preventDefault();
    navLinks.classList.remove('open');
    navActions.classList.remove('open');
    target.scrollIntoView({ behavior: 'smooth' });
    }
});
});
