/**
 * Sticky header, mega menu and mobile drawer.
 *
 * Keyboard model:
 *  - Trigger: Enter/Space opens, Esc closes, ArrowDown opens and focuses the rail.
 *  - Rail (role=tablist, vertical): ArrowUp/ArrowDown/Home/End move, ArrowRight
 *    enters the preview pane, Esc closes the menu.
 *  - Focus leaving the header closes the panel. Focus is never trapped.
 */

const FOCUSABLE = 'a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])';

export function initHeader() {
	const header = document.querySelector( '[data-header]' );
	if ( ! header ) return;

	let lastY = window.scrollY;
	let ticking = false;
	const isMobile = () => window.matchMedia( '(max-width: 1024px)' ).matches;

	const onScroll = () => {
		const y = window.scrollY;
		header.classList.toggle( 'is-stuck', y > 24 );

		// Mobile only: hide on scroll down, reveal on scroll up.
		if ( isMobile() && ! document.body.classList.contains( 'is-locked' ) ) {
			if ( y > lastY + 8 && y > 160 ) {
				header.style.transform = 'translateY(-100%)';
			} else if ( y < lastY - 8 || y < 80 ) {
				header.style.transform = '';
			}
		} else {
			header.style.transform = '';
		}

		lastY = y;
		ticking = false;
	};

	window.addEventListener( 'scroll', () => {
		if ( ! ticking ) {
			window.requestAnimationFrame( onScroll );
			ticking = true;
		}
	}, { passive: true } );

	onScroll();
}

export function initMegaMenu() {
	const trigger = document.querySelector( '[data-mega-trigger]' );
	const panel = document.querySelector( '[data-mega]' );
	if ( ! trigger || ! panel ) return;

	const rail = panel.querySelector( '[data-mega-rail]' );
	const tabs = Array.from( panel.querySelectorAll( '[data-mega-tab]' ) );
	const panes = Array.from( panel.querySelectorAll( '[data-mega-pane]' ) );
	const header = document.querySelector( '[data-header]' );
	let openTimer = null;
	let closeTimer = null;
	let isOpen = false;

	const setTab = ( index, focus = false ) => {
		tabs.forEach( ( tab, i ) => {
			const active = i === index;
			tab.classList.toggle( 'is-active', active );
			tab.setAttribute( 'aria-selected', active ? 'true' : 'false' );
			tab.tabIndex = active ? 0 : -1;
		} );
		panes.forEach( ( pane, i ) => {
			const active = i === index;
			pane.classList.toggle( 'is-active', active );
			pane.hidden = ! active;
		} );
		if ( focus && tabs[ index ] ) tabs[ index ].focus();
	};

	const open = ( focusRail = false ) => {
		window.clearTimeout( closeTimer );
		isOpen = true;
		panel.classList.add( 'is-open' );
		panel.setAttribute( 'aria-hidden', 'false' );
		trigger.setAttribute( 'aria-expanded', 'true' );
		if ( focusRail && tabs[ 0 ] ) tabs[ 0 ].focus();
	};

	const close = ( returnFocus = false ) => {
		window.clearTimeout( openTimer );
		isOpen = false;
		panel.classList.remove( 'is-open' );
		panel.setAttribute( 'aria-hidden', 'true' );
		trigger.setAttribute( 'aria-expanded', 'false' );
		if ( returnFocus ) trigger.focus();
	};

	// Hover intent: 120ms open delay, 180ms close grace.
	trigger.addEventListener( 'pointerenter', ( event ) => {
		if ( event.pointerType !== 'mouse' ) return;
		window.clearTimeout( openTimer );
		openTimer = window.setTimeout( () => open(), 120 );
	} );

	trigger.addEventListener( 'pointerleave', () => {
		window.clearTimeout( openTimer );
	} );

	panel.addEventListener( 'pointerenter', ( event ) => {
		if ( event.pointerType !== 'mouse' ) return;
		window.clearTimeout( closeTimer );
	} );

	const scheduleClose = () => {
		window.clearTimeout( closeTimer );
		closeTimer = window.setTimeout( () => close(), 180 );
	};

	panel.addEventListener( 'pointerleave', ( event ) => {
		if ( event.pointerType !== 'mouse' ) return;
		scheduleClose();
	} );

	trigger.addEventListener( 'click', () => {
		if ( isOpen ) {
			close();
		} else {
			open();
		}
	} );

	trigger.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'ArrowDown' ) {
			event.preventDefault();
			open( true );
		}
		if ( event.key === 'Escape' ) close();
	} );

	// Rail navigation.
	rail?.addEventListener( 'keydown', ( event ) => {
		const current = tabs.indexOf( document.activeElement );
		if ( event.key === 'ArrowDown' ) {
			event.preventDefault();
			setTab( ( current + 1 ) % tabs.length, true );
		} else if ( event.key === 'ArrowUp' ) {
			event.preventDefault();
			setTab( ( current - 1 + tabs.length ) % tabs.length, true );
		} else if ( event.key === 'Home' ) {
			event.preventDefault();
			setTab( 0, true );
		} else if ( event.key === 'End' ) {
			event.preventDefault();
			setTab( tabs.length - 1, true );
		} else if ( event.key === 'ArrowRight' ) {
			event.preventDefault();
			const pane = panes[ current ];
			const target = pane?.querySelector( FOCUSABLE );
			if ( target ) target.focus();
		} else if ( event.key === 'Escape' ) {
			event.preventDefault();
			close( true );
		}
	} );

	tabs.forEach( ( tab, index ) => {
		tab.addEventListener( 'click', () => setTab( index ) );
		tab.addEventListener( 'focus', () => setTab( index ) );
		tab.addEventListener( 'pointerenter', ( event ) => {
			if ( event.pointerType === 'mouse' ) setTab( index );
		} );
	} );

	// ArrowLeft inside a pane returns to the rail.
	panel.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'ArrowLeft' && event.target.closest( '[data-mega-pane]' ) ) {
			const active = tabs.findIndex( ( tab ) => tab.classList.contains( 'is-active' ) );
			event.preventDefault();
			setTab( active, true );
		}
		if ( event.key === 'Escape' ) {
			event.preventDefault();
			close( true );
		}
	} );

	// Outside click + focus leaving the header closes the panel.
	const onDocumentClick = ( event ) => {
		if ( ! isOpen ) return;
		if ( ! panel.contains( event.target ) && ! trigger.contains( event.target ) ) close();
	};

	const onFocusOut = ( event ) => {
		if ( ! isOpen ) return;
		const next = event.relatedTarget;
		if ( next && ! header.contains( next ) ) close();
	};

	document.addEventListener( 'click', onDocumentClick );
	document.addEventListener( 'focusin', ( event ) => {
		if ( isOpen && ! header.contains( event.target ) ) close();
	} );
	panel.addEventListener( 'focusout', onFocusOut );

	// A route change (clicking a link) closes the panel.
	panel.addEventListener( 'click', ( event ) => {
		if ( event.target.closest( 'a' ) ) close();
	} );
}

export function initDrawer() {
	const toggle = document.querySelector( '[data-drawer-toggle]' );
	const drawer = document.querySelector( '[data-drawer]' );
	if ( ! toggle || ! drawer ) return;

	const panel = drawer.querySelector( '.drawer__panel' );
	const closers = drawer.querySelectorAll( '[data-drawer-close]' );
	let lastFocus = null;

	const open = () => {
		lastFocus = document.activeElement;
		drawer.classList.add( 'is-open' );
		drawer.setAttribute( 'aria-hidden', 'false' );
		toggle.setAttribute( 'aria-expanded', 'true' );
		document.body.classList.add( 'is-locked' );
		const first = drawer.querySelector( '.drawer__close' );
		window.setTimeout( () => first?.focus(), 60 );
	};

	const close = () => {
		drawer.classList.remove( 'is-open' );
		drawer.setAttribute( 'aria-hidden', 'true' );
		toggle.setAttribute( 'aria-expanded', 'false' );
		document.body.classList.remove( 'is-locked' );
		if ( lastFocus instanceof HTMLElement ) lastFocus.focus();
	};

	toggle.addEventListener( 'click', () => {
		if ( drawer.classList.contains( 'is-open' ) ) close();
		else open();
	} );

	closers.forEach( ( el ) => el.addEventListener( 'click', close ) );

	drawer.addEventListener( 'click', ( event ) => {
		if ( event.target.closest( '.drawer__nav a, .drawer__foot a' ) ) close();
	} );

	document.addEventListener( 'keydown', ( event ) => {
		if ( ! drawer.classList.contains( 'is-open' ) ) return;

		if ( event.key === 'Escape' ) {
			event.preventDefault();
			close();
			return;
		}

		if ( event.key !== 'Tab' ) return;

		const items = Array.from( panel.querySelectorAll( FOCUSABLE ) ).filter(
			( el ) => el.offsetParent !== null || el === document.activeElement
		);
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

	// Handle the Android back button while the drawer is open.
	window.addEventListener( 'popstate', () => {
		if ( drawer.classList.contains( 'is-open' ) ) close();
	} );

	window.matchMedia( '(min-width: 1025px)' ).addEventListener( 'change', ( event ) => {
		if ( event.matches && drawer.classList.contains( 'is-open' ) ) close();
	} );
}
