/**
 * Build4U — homepage only.
 *
 * Two touches, both cheap:
 *   1. The hero artwork drifts a few pixels with the pointer (pointer:fine and
 *      motion allowed only).
 *   2. Bento cards fade up in sequence the first time they enter the viewport.
 *
 * Nothing here runs under prefers-reduced-motion, and nothing reads layout on
 * every scroll frame.
 */

const REDUCED = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

export function initHome() {
	const art = document.querySelector( '.hero__art' );
	const frame = art ? art.querySelector( '.art-frame' ) : null;
	const cards = art ? art.querySelectorAll( '.art-card, .art-pill' ) : [];

	if ( art && frame && ! REDUCED && window.matchMedia( '(pointer: fine)' ).matches ) {
		let raf = 0;
		let targetX = 0;
		let targetY = 0;
		let currentX = 0;
		let currentY = 0;

		const render = () => {
			currentX += ( targetX - currentX ) * 0.12;
			currentY += ( targetY - currentY ) * 0.12;

			frame.style.transform = `translate3d(${ currentX.toFixed( 2 ) }px, ${ currentY.toFixed( 2 ) }px, 0) scale(1.005)`;
			cards.forEach( ( card, index ) => {
				const depth = index === 0 ? 1.6 : 2.4;
				card.style.transform = `translate3d(${ ( currentX * depth ).toFixed( 2 ) }px, ${ ( currentY * depth ).toFixed( 2 ) }px, 0)`;
			} );

			const settled = Math.abs( targetX - currentX ) < 0.05 && Math.abs( targetY - currentY ) < 0.05;
			raf = settled ? 0 : window.requestAnimationFrame( render );
		};

		art.addEventListener( 'pointermove', ( event ) => {
			const rect = art.getBoundingClientRect();
			targetX = ( ( event.clientX - rect.left ) / rect.width - 0.5 ) * -12;
			targetY = ( ( event.clientY - rect.top ) / rect.height - 0.5 ) * -10;

			if ( ! raf ) raf = window.requestAnimationFrame( render );
		} );

		art.addEventListener( 'pointerleave', () => {
			targetX = 0;
			targetY = 0;
			if ( ! raf ) raf = window.requestAnimationFrame( render );
		} );
	}

	const items = document.querySelectorAll( '.bento__card' );
	if ( ! items.length ) return;

	if ( REDUCED || ! ( 'IntersectionObserver' in window ) ) {
		items.forEach( ( item ) => item.classList.add( 'is-inview' ) );
		return;
	}

	const observer = new IntersectionObserver(
		( entries ) => {
			entries.forEach( ( entry ) => {
				if ( ! entry.isIntersecting ) return;
				const item = entry.target;
				const order = Array.from( items ).indexOf( item );
				window.setTimeout( () => item.classList.add( 'is-inview' ), Math.min( order, 5 ) * 70 );
				observer.unobserve( item );
			} );
		},
		{ rootMargin: '0px 0px -12% 0px', threshold: 0.12 }
	);

	items.forEach( ( item ) => observer.observe( item ) );
}
