/**
 * Build4U — entry module.
 * Loads only on user interaction or when a component exists on the page.
 */

import { initHeader, initMegaMenu, initDrawer } from './nav.js';
import { initReveals, initParallax } from './motion.js';
import { initLeadForms } from './forms.js';
import { initStickySplit } from './sticky-split.js';

const ready = ( fn ) => {
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', fn, { once: true } );
	} else {
		fn();
	}
};

/**
 * Per-template module: loaded only when that template is on screen, so the
 * homepage never pays for the ecosystem map and the pricing page never pays for
 * the hero parallax.
 */
const loadTemplateModule = () => {
	const key = ( document.body.className.match( /b4u-template-([a-z0-9-]+)/ ) || [] )[ 1 ];
	const modules = {
		home: () => import( './pages/home.js' ).then( ( m ) => m.initHome() ),
		ecosystem: () => import( './pages/ecosystem.js' ).then( ( m ) => m.initEcosystem() ),
		'custom-development': () => import( './pages/custom-development.js' ).then( ( m ) => m.initFeatureToggle() ),
	};
	if ( key && modules[ key ] ) modules[ key ]();
};

ready( () => {
	initHeader();
	initMegaMenu();
	initDrawer();
	initReveals();
	initParallax();
	initLeadForms();
	initStickySplit();
	loadTemplateModule();
} );
