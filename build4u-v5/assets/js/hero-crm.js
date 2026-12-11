/**
 * Homepage CRM dashboard.
 *
 * Renders in the page itself (no image, no mockup, no iframe). Values update on
 * a 4s cadence, pause on hover/focus or via the pause button, and reduce to a
 * static final state under prefers-reduced-motion.
 */

const reduceMotion = () => window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

const FEED = [
	{ title: 'Website enquiry', meta: 'Pricing page · Google / cpc', tone: 'blue' },
	{ title: 'WhatsApp reply', meta: 'Manufacturer · Kanpur', tone: 'green' },
	{ title: 'Call click', meta: 'Mobile · services/website4u', tone: 'cyan' },
	{ title: 'Quote request', meta: 'Referral · LinkedIn', tone: 'blue' },
	{ title: 'Brochure download', meta: 'Blog · plugin security', tone: 'cyan' },
	{ title: 'Consultation booked', meta: 'Direct · returning visitor', tone: 'green' },
];

const SPARKS = [
	'M0 34 L14 30 L28 33 L42 24 L56 26 L70 18 L84 20 L98 12 L112 15 L126 7',
	'M0 30 L14 32 L28 26 L42 28 L56 21 L70 24 L84 16 L98 18 L112 11 L126 9',
	'M0 36 L14 27 L28 29 L42 22 L56 25 L70 20 L84 14 L98 16 L112 10 L126 6',
];

export function initHeroCRM() {
	const root = document.querySelector( '[data-crm-dashboard]' );
	if ( ! root ) return;

	const kpis = Array.from( root.querySelectorAll( '[data-kpi]' ) );
	const spark = root.querySelector( '[data-spark]' );
	const feed = root.querySelector( '[data-feed]' );
	const pauseBtn = root.querySelector( '[data-crm-pause]' );
	const bars = Array.from( root.querySelectorAll( '[data-bar]' ) );

	if ( reduceMotion() ) {
		root.classList.add( 'is-static' );
		if ( pauseBtn ) pauseBtn.hidden = true;
		return;
	}

	let paused = false;
	let tick = 0;
	let timer = null;

	const setPaused = ( value ) => {
		paused = value;
		if ( pauseBtn ) {
			const label = pauseBtn.dataset.labelPause || 'Pause live updates';
			const resume = pauseBtn.dataset.labelResume || 'Resume live updates';
			pauseBtn.setAttribute( 'aria-pressed', String( paused ) );
			pauseBtn.setAttribute( 'aria-label', paused ? resume : label );
			pauseBtn.classList.toggle( 'is-paused', paused );
		}
	};

	const step = () => {
		if ( paused || document.hidden ) return;
		tick += 1;

		// KPI drift: small, plausible, never a claimed result.
		kpis.forEach( ( node, index ) => {
			const base = parseInt( node.dataset.kpi, 10 ) || 0;
			const drift = ( tick + index ) % 3 === 0 ? 1 : 0;
			node.textContent = String( base + drift + Math.floor( tick / 6 ) );
		} );

		if ( spark ) {
			spark.setAttribute( 'd', SPARKS[ tick % SPARKS.length ] );
		}

		bars.forEach( ( bar, index ) => {
			const base = parseInt( bar.dataset.bar, 10 ) || 40;
			const wobble = ( ( tick + index ) % 4 ) * 3;
			bar.style.height = `${ Math.min( 96, base + wobble ) }%`;
		} );

		if ( feed ) {
			const item = FEED[ tick % FEED.length ];
			const li = document.createElement( 'li' );
			li.className = `live-feed__item live-feed__item--${ item.tone }`;
			li.innerHTML = `<span class="live-feed__dot" aria-hidden="true"></span><span class="live-feed__text"><strong>${ item.title }</strong><small>${ item.meta }</small></span><span class="live-feed__time">just now</span>`;
			feed.prepend( li );
			feed.querySelectorAll( 'li' ).forEach( ( node, i ) => {
				if ( i > 3 ) node.remove();
				else if ( i > 0 ) node.querySelector( '.live-feed__time' ).textContent = `${ i * 3 }m ago`;
			} );
		}
	};

	timer = window.setInterval( step, 4000 );

	root.addEventListener( 'pointerenter', () => setPaused( true ) );
	root.addEventListener( 'pointerleave', () => {
		if ( pauseBtn && pauseBtn.dataset.userPaused === 'true' ) return;
		setPaused( false );
	} );
	root.addEventListener( 'focusin', () => setPaused( true ) );

	pauseBtn?.addEventListener( 'click', () => {
		const next = ! paused;
		pauseBtn.dataset.userPaused = String( next );
		setPaused( next );
	} );

	document.addEventListener( 'visibilitychange', () => {
		if ( document.hidden ) {
			setPaused( true );
		} else if ( pauseBtn?.dataset.userPaused !== 'true' ) {
			setPaused( false );
		}
	} );

	window.addEventListener( 'pagehide', () => window.clearInterval( timer ) );
}
