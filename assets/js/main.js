// Modern WP Starter — main JS entry.

import '../scss/main.scss';

// Smooth-scroll for in-page anchor links (progressive enhancement).
document.addEventListener('click', (e) => {
	const link = e.target.closest('a[href^="#"]');
	if (!link) return;

	const id = link.getAttribute('href');
	if (id.length < 2) return;

	const target = document.querySelector(id);
	if (!target) return;

	e.preventDefault();
	target.scrollIntoView({ behavior: 'smooth', block: 'start' });
	history.pushState(null, '', id);
});

// Mobile nav toggle (looks for [data-nav-toggle] and toggles .is-open on .site-nav).
const navToggle = document.querySelector('[data-nav-toggle]');
const siteNav = document.querySelector('.site-nav');
if (navToggle && siteNav) {
	navToggle.addEventListener('click', () => {
		siteNav.classList.toggle('is-open');
		navToggle.setAttribute(
			'aria-expanded',
			siteNav.classList.contains('is-open') ? 'true' : 'false'
		);
	});
}

console.log('Modern WP Starter theme loaded.');
