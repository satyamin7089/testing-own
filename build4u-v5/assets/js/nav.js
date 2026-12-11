/**
 * Build4U — navigation.
 *
 * Three independent pieces:
 *   1. initHeader  — transparent → frosted, hide-on-scroll-down.
 *   2. initMegaMenu — half-width panel: hover intent, click/Enter/Space,
 *      Esc, outside click and focus-out close. No tab panes, no focus trap,
 *      so every link is a single click and Tab leaves the panel naturally.
 *   3. initDrawer — full-screen mobile drawer with focus trap and back-button
 *      close.
 */

const HOVER_INTENT = 110;
const HOVER_CLOSE = 240;
const STUCK_AT = 24;

/* -------------------------------------------------------------------------
 * Header
 * ---------------------------------------------------------------------- */
export function initHeader() {
	const header = document.querySelector( '[data-header]' );
	if ( ! header ) return;

	let lastY = window.scrollY;
	let ticking = false;

	const update = () => {
		const y = window.scrollY;
		header.classList.toggle( 'is-stuck', y > STUCK_AT );

		const goingDown = y > lastY + 4;
		const goingUp = y < lastY - 4;
		const menuOpen = header.classList.contains( 'is-menu-open' );

		if ( menuOpen || y < 120 ) {
			header.classList.remove( 'is-hidden' );
		} else if ( goingDown ) {
			header.classList.add( 'is-hidden' );
		} else if ( goingUp ) {
			header.classList.remove( 'is-hidden' );
		}

		lastY = y;
		ticking = false;
	};

	window.addEventListener(
		'scroll',
		() => {
			if ( ticking ) return;
			ticking = true;
			window.requestAnimationFrame( update );
		},
		{ passive: true }
	);

	update();
}

/* -------------------------------------------------------------------------
 * Mega menu
 * ---------------------------------------------------------------------- */
export function initMegaMenu() {
	const header = document.querySelector( '[data-header]' );
	const panel = document.querySelector( '[data-mega]' );
	const trigger = document.querySelector( '[data-mega-trigger]' );
	if ( ! header || ! panel || ! trigger ) return;

	let open = false;
	let openTimer = 0;
	let closeTimer = 0;

	const setState = ( next ) => {
		if ( open === next ) return;
		open = next;
		panel.classList.toggle( 'is-open', open );
		panel.setAttribute( 'aria-hidden', open ? 'false' : 'true' );
		trigger.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		header.classList.toggle( 'is-menu-open', open );
	};

	const openNow = () => {
		window.clearTimeout( closeTimer );
		openTimer = window.setTimeout( () => setState( true ), HOVER_INTENT );
	};

	const closeSoon = () => {
		window.clearTimeout( openTimer );
		closeTimer = window.setTimeout( () => setState( false ), HOVER_CLOSE );
	};

	const closeNow = ( returnFocus = false ) => {
		window.clearTimeout( openTimer );
		window.clearTimeout( closeTimer );
		setState( false );
		if ( returnFocus ) trigger.focus();
	};

	// Pointer: open on intent, stay open while the pointer is inside the panel.
	trigger.addEventListener( 'pointerenter', ( event ) => {
		if ( event.pointerType === 'mouse' ) openNow();
	} );
	trigger.addEventListener( 'pointerleave', ( event ) => {
		if ( event.pointerType === 'mouse' ) closeSoon();
	} );
	panel.addEventListener( 'pointerenter', () => window.clearTimeout( closeTimer ) );
	panel.addEventListener( 'pointerleave', ( event ) => {
		if ( event.pointerType === 'mouse' ) closeSoon();
	} );

	// Click / keyboard toggle. Space and Enter both open and move focus in.
	trigger.addEventListener( 'click', ( event ) => {
		event.preventDefault();
		if ( open ) {
			closeNow( true );
			return;
		}
		window.clearTimeout( openTimer );
		setState( true );
		const first = panel.querySelector( 'a, button' );
		if ( first ) first.focus();
	} );

	trigger.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'ArrowDown' ) {
			event.preventDefault();
			setState( true );
			const first = panel.querySelector( 'a, button' );
			if ( first ) first.focus();
		}
	} );

	// Esc anywhere closes; focus returns to the trigger when focus was inside.
	document.addEventListener( 'keydown', ( event ) => {
		if ( event.key !== 'Escape' || ! open ) return;
		const inside = panel.contains( document.activeElement );
		closeNow( inside || trigger === document.activeElement );
	} );

	// Outside click.
	document.addEventListener( 'pointerdown', ( event ) => {
		if ( ! open ) return;
		if ( panel.contains( event.target ) || trigger.contains( event.target ) ) return;
		closeNow();
	} );

	// Focus leaving the whole header closes the panel (Tab past the last link).
	header.addEventListener( 'focusout', ( event ) => {
		if ( ! open ) return;
		const next = event.relatedTarget;
		if ( ! next ) return;
		if ( panel.contains( next ) || trigger.contains( next ) ) return;
		closeNow();
	} );

	// Clicking a link inside the panel closes it immediately.
	panel.addEventListener( 'click', ( event ) => {
		if ( event.target.closest( 'a' ) ) closeNow();
	} );

	// Anything else that opens the drawer closes this panel first.
	document.addEventListener( 'b4u:drawer-open', () => closeNow() );
}

/* -------------------------------------------------------------------------
 * Mobile drawer
 * ---------------------------------------------------------------------- */
export function initDrawer() {
	const drawer = document.querySelector( '[data-drawer]' );
	const toggle = document.querySelector( '[data-drawer-toggle]' );
	const closeBtn = document.querySelector( '[data-drawer-close]' );
	if ( ! drawer || ! toggle ) return;

	const root = document.documentElement;
	let lastFocus = null;
	let pushed = false;
	let isOpen = false;

	const focusables = () =>
		Array.from(
			drawer.querySelectorAll(
				'a[href], button:not([disabled]), summary, input, select, textarea, [tabindex]:not([tabindex="-1"])'
			)
		).filter( ( el ) => el.offsetParent !== null );

	const open = () => {
		lastFocus = document.activeElement;
		isOpen = true;
		pushed = true;
		drawer.classList.add( 'is-open' );
		drawer.setAttribute( 'aria-hidden', 'false' );
		toggle.setAttribute( 'aria-expanded', 'true' );
		root.classList.add( 'is-locked' );
		document.dispatchEvent( new CustomEvent( 'b4u:drawer-open' ) );
		try {
			window.history.pushState( { b4uDrawer: true }, '' );
		} catch ( error ) {
			pushed = false;
		}
		const first = focusables()[ 0 ];
		if ( first ) first.focus();
	};

	const close = ( restoreFocus = true ) => {
		isOpen = false;
		drawer.classList.remove( 'is-open' );
		drawer.setAttribute( 'aria-hidden', 'true' );
		toggle.setAttribute( 'aria-expanded', 'false' );
		root.classList.remove( 'is-locked' );
		if ( pushed ) {
			pushed = false;
			if ( window.history.state && window.history.state.b4uDrawer ) {
				window.history.back();
			}
		}
		if ( restoreFocus && lastFocus ) lastFocus.focus();
	};

	toggle.addEventListener( 'click', () => {
		if ( isOpen ) close();
		else open();
	} );

	if ( closeBtn ) closeBtn.addEventListener( 'click', () => close() );

	document.addEventListener( 'keydown', ( event ) => {
		if ( ! isOpen ) return;

		if ( event.key === 'Escape' ) {
			event.preventDefault();
			close();
			return;
		}

		if ( event.key !== 'Tab' ) return;

		const items = focusables();
		if ( ! items.length ) return;
		const first = items[ 0 ];
		const last = items[ items.length - 1 ];

		if ( event.shiftKey && document.activeElement === first ) {
			event.preventDefault();
			last.focus();
		} else if ( ! event.shiftKey && document.activeElement === last ) {
			event.preventDefault();
			first.focus();
		}
	} );

	window.addEventListener( 'popstate', () => {
		if ( isOpen ) close( false );
	} );

	// A resize to desktop should never leave the page locked.
	const media = window.matchMedia( '(min-width: 1025px)' );
	const onChange = ( event ) => {
		if ( event.matches && isOpen ) close( false );
	};
	if ( media.addEventListener ) media.addEventListener( 'change', onChange );

	drawer.querySelectorAll( 'a[href]' ).forEach( ( link ) => {
		link.addEventListener( 'click', () => {
			root.classList.remove( 'is-locked' );
		} );
	} );
}
