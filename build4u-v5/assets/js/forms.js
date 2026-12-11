/**
 * Build4U — lead forms.
 *
 * No REST endpoint, no external CRM, no third-party script. The form is plain
 * HTML that posts to WordPress (`admin-post.php`). This module only:
 *   · validates inline, before the round trip,
 *   · shows clear field-level errors,
 *   · blocks obvious bots (the honeypot is server-checked too),
 *   · keeps the native submit as the single source of truth.
 *
 * Because submission is native, it works with JavaScript disabled, behind any
 * cache, and needs no nonce refresh.
 */

const settings = () => window.b4uSettings || {};

const emailish = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

const setFieldError = ( form, field, message ) => {
	const input = form.elements[ field ];
	if ( ! input ) return;
	const holder = form.querySelector( `[data-error-for="${ field }"]` );
	input.setAttribute( 'aria-invalid', message ? 'true' : 'false' );

	if ( holder ) {
		holder.textContent = message || '';
		holder.hidden = ! message;
	}
};

const showStatus = ( form, state, message ) => {
	const node = form.querySelector( '[data-form-status]' );
	if ( ! node ) return;

	node.textContent = message || '';
	node.hidden = ! message;
	node.classList.remove( 'is-error', 'is-success', 'is-queued' );
	if ( state ) node.classList.add( `is-${ state }` );
};

const validate = ( form ) => {
	const errors = {};
	const value = ( name ) => ( form.elements[ name ]?.value || '' ).trim();

	if ( value( 'name' ).length < 2 ) errors.name = 'Please tell us your name.';
	if ( ! emailish.test( value( 'email' ) ) ) errors.email = 'Enter a valid email address.';

	const digits = value( 'phone' ).replace( /\D/g, '' );
	if ( digits.length < 8 ) errors.phone = 'Enter a phone number we can reach you on.';

	const consent = form.elements.consent;
	if ( consent && ! consent.checked ) errors.consent = 'Please accept the privacy terms so we can reply.';

	[ 'name', 'email', 'phone', 'consent' ].forEach( ( field ) => {
		setFieldError( form, field, errors[ field ] || '' );
	} );

	return errors;
};

export function initLeadForms() {
	const forms = document.querySelectorAll( '[data-lead-form]' );
	if ( ! forms.length ) return;

	forms.forEach( ( form ) => {
		const submits = form.querySelectorAll( '[type="submit"]' );

		// Clear an error as soon as the visitor fixes the field.
		form.addEventListener( 'input', ( event ) => {
			const name = event.target.name;
			if ( ! name ) return;
			if ( event.target.getAttribute( 'aria-invalid' ) === 'true' ) {
				setFieldError( form, name, '' );
			}
		} );

		form.addEventListener( 'submit', ( event ) => {
			// Honeypot: a real visitor never fills this.
			const trap = form.elements.company_url;
			if ( trap && trap.value ) {
				event.preventDefault();
				return;
			}

			const errors = validate( form );
			const keys = Object.keys( errors );

			if ( keys.length ) {
				event.preventDefault();
				const first = form.elements[ keys[ 0 ] ];
				if ( first ) first.focus();
				showStatus( form, 'error', errors[ keys[ 0 ] ] );

				const summary = form.querySelector( '[data-form-summary]' );
				if ( summary ) {
					summary.textContent = `${ keys.length } field${ keys.length > 1 ? 's need' : ' needs' } attention.`;
					summary.hidden = false;
				}
				return;
			}

			// Valid: let the browser submit natively. The button shows progress
			// and stays disabled so a double click cannot double-post.
			showStatus( form, '', '' );
			submits.forEach( ( button ) => {
				button.disabled = true;
				button.classList.add( 'is-loading' );
				const label = button.querySelector( '[data-submit-label]' );
				if ( label ) label.textContent = settings().i18n?.sending || 'Sending…';
			} );
		} );
	} );
}
