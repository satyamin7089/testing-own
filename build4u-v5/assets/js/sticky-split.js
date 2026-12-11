/**
 * Sticky split sections.
 *
 * The shorter column stays while the taller one scrolls, and the side is
 * decided from measured heights (not a hardcoded guess). Disabled below 961px.
 */

const QUERY = '(min-width: 961px)';

export function initStickySplit() {
	const sections = document.querySelectorAll( '[data-sticky-split]' );
	if ( ! sections.length ) return;

	const mq = window.matchMedia( QUERY );

	const apply = () => {
		sections.forEach( ( section ) => {
			const cols = Array.from( section.querySelectorAll( '.split__col' ) );
			if ( cols.length !== 2 ) return;

			cols.forEach( ( col ) => col.classList.remove( 'is-sticky' ) );

			if ( ! mq.matches ) return;

			const [ left, right ] = cols;
			const leftH = left.getBoundingClientRect().height;
			const rightH = right.getBoundingClientRect().height;

			// Only make a column sticky when there is a meaningful difference.
			if ( Math.abs( leftH - rightH ) < 160 ) return;

			const shorter = leftH < rightH ? left : right;
			shorter.classList.add( 'is-sticky' );
			section.dataset.stickySide = shorter === left ? 'left' : 'right';
		} );
	};

	apply();

	if ( 'ResizeObserver' in window ) {
		const observer = new ResizeObserver( () => {
			window.clearTimeout( window.__b4uSplitTimer );
			window.__b4uSplitTimer = window.setTimeout( apply, 150 );
		} );
		sections.forEach( ( section ) => observer.observe( section ) );
	}

	mq.addEventListener( 'change', apply );
}
