/**
 * Build4U — entry module.
 * Loads only on user interaction or when a component exists on the page.
 */

import { initHeader, initMegaMenu, initDrawer } from './nav.js';
import { initReveals, initParallax } from './motion.js';
import { initHeroCRM } from './hero-crm.js';
import { initEcosystem } from './ecosystem.js';
import { initLeadForms } from './forms.js';
import { initFeatureToggle } from './feature-toggle.js';
import { initStickySplit } from './sticky-split.js';

const ready = ( fn ) => {
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', fn, { once: true } );
	} else {
		fn();
	}
};

ready( () => {
	initHeader();
	initMegaMenu();
	initDrawer();
	initReveals();
	initParallax();
	initHeroCRM();
	initEcosystem();
	initLeadForms();
	initFeatureToggle();
	initStickySplit();
} );
