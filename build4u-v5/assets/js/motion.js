/**
 * Motion: IntersectionObserver reveals and a light hero parallax.
 * Transform/opacity only. Everything is disabled under prefers-reduced-motion.
 */

const reduceMotion = () => window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

export function initReveals() {
	const items = document.querySelectorAll( '[data-reveal]' );
	if ( ! items.length ) return;

	if ( reduceMotion() || ! ( 'IntersectionObserver' in window ) ) {
		items.forEach( ( el ) => el.classList.add( 'is-visible' ) );
		return;
	}

	const observer = new IntersectionObserver(
		( entries ) => {
			entries.forEach( ( entry ) => {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-visible' );
					observer.unobserve( entry.target );
				}
			} );
		},
		{ rootMargin: '0px 0px -8% 0px', threshold: 0.12 }
	);

	items.forEach( ( el ) => {
		// Anything already in view on load reveals immediately, so the LCP paint
		// is never delayed by the observer.
		const rect = el.getBoundingClientRect();
		if ( rect.top < window.innerHeight * 0.92 ) {
			el.classList.add( 'is-visible' );
		} else {
			observer.observe( el );
		}
	} );
}

export function initParallax() {
	const targets = document.querySelectorAll( '[data-parallax]' );
	if ( ! targets.length || reduceMotion() ) return;
	if ( window.matchMedia( '(max-width: 860px)' ).matches ) return;

	let frame = null;

	const update = () => {
		const y = window.scrollY;
		targets.forEach( ( el ) => {
			const speed = parseFloat( el.dataset.parallax ) || 0.08;
			const rect = el.getBoundingClientRect();
			if ( rect.bottom < -200 || rect.top > window.innerHeight + 200 ) return;
			el.style.transform = `translate3d(0, ${ ( y * speed ).toFixed( 2 ) }px, 0)`;
		} );
		frame = null;
	};

	window.addEventListener( 'scroll', () => {
		if ( frame ) return;
		frame = window.requestAnimationFrame( update );
	}, { passive: true } );

	update();
}
