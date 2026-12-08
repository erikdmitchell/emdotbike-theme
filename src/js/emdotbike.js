/**
 * Front-end behavior for the theme. Dependency-free (no jQuery).
 *
 * The header menu is core's navigation block, which handles its own mobile
 * overlay, so the only thing left here is the back-to-top button.
 */

/**
 * Back-to-top button: shown after scrolling down, scrolls (smoothly unless
 * the visitor prefers reduced motion) back to the top.
 */
document.addEventListener('DOMContentLoaded', function () {
	// Scroll distance (px) after which the button is shown.
	const offset = 600;
	const backToTop = document.querySelector('.emdotbike-back-to-top');

	if (!backToTop) {
		return;
	}

	const reduceMotion = window.matchMedia(
		'(prefers-reduced-motion: reduce)'
	).matches;

	window.addEventListener(
		'scroll',
		function () {
			backToTop.classList.toggle(
				'btt-is-visible',
				window.scrollY > offset
			);
		},
		{ passive: true }
	);

	backToTop.addEventListener('click', function (event) {
		event.preventDefault();
		window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
	});
});
