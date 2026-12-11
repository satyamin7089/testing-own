/**
 * Lead form: accessible inline validation, REST delivery, queue feedback and a
 * native fallback if the network or the REST route is unavailable.
 */

const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

const settings = () => window.b4uSettings || {};

const setError = ( form, field, message ) => {
	const input = form.elements[ field ];
	const node = form.querySelector( `[data-error-for="${ field }"]` );
	if ( input instanceof HTMLElement ) {
		if ( message ) {
			input.setAttribute( 'aria-invalid', 'true' );
		} else {
			input.removeAttribute( 'aria-invalid' );
		}
	}
	if ( node ) {
		node.textContent = message || '';
		node.hidden = ! message;
	}
};

const validate = ( form ) => {
	const i18n = settings().i18n || {};
	const errors = {};
	const data = new FormData( form );

	const name = String( data.get( 'name' ) || '' ).trim();
	const email = String( data.get( 'email' ) || '' ).trim();
	const phone = String( data.get( 'phone' ) || '' ).replace( /\D/g, '' );
	const consent = data.get( 'consent' );

	if ( name.length < 2 ) errors.name = i18n.required || 'Please complete this field.';
	if ( ! EMAIL.test( email ) ) errors.email = i18n.email || 'Enter a valid email address.';
	if ( phone.length < 8 ) errors.phone = i18n.phone || 'Enter a phone number we can reach you on.';
	if ( ! consent ) errors.consent = i18n.consent || 'Please accept the privacy terms so we can contact you.';

	[ 'name', 'email', 'phone', 'consent' ].forEach( ( field ) => setError( form, field, errors[ field ] || '' ) );

	return { errors, valid: Object.keys( errors ).length === 0 };
};

const collect = ( form ) => {
	const data = new FormData( form );
	const url = new URL( window.location.href );
	const payload = {
		name: data.get( 'name' ) || '',
		company: data.get( 'company' ) || '',
		email: data.get( 'email' ) || '',
		phone: data.get( 'phone' ) || '',
		website: data.get( 'website' ) || '',
		service: data.get( 'service' ) || '',
		message: data.get( 'message' ) || '',
		preference: data.get( 'preference' ) || 'Email',
		page_url: data.get( 'page_url' ) || window.location.href,
		context: data.get( 'form_context' ) || 'contact',
		consent: data.get( 'consent' ) ? true : false,
		consent_at: new Date().toISOString(),
		referrer: document.referrer || '',
		utm: {
			source: url.searchParams.get( 'utm_source' ) || '',
			medium: url.searchParams.get( 'utm_medium' ) || '',
			campaign: url.searchParams.get( 'utm_campaign' ) || '',
			term: url.searchParams.get( 'utm_term' ) || '',
			content: url.searchParams.get( 'utm_content' ) || '',
		},
		gclid: url.searchParams.get( 'gclid' ) || '',
		started_at: data.get( 'form_started_at' ) || '',
		honeypot: data.get( 'company_url' ) || '',
	};

	return payload;
};

const showStatus = ( form, state, message ) => {
	const node = form.querySelector( '[data-form-status]' );
	if ( ! node ) return;
	node.dataset.state = state;
	node.textContent = message;
};

export function initLeadForms() {
	const forms = document.querySelectorAll( '[data-lead-form]' );
	if ( ! forms.length ) return;

	forms.forEach( ( form ) => {
		const submit = form.querySelector( '[data-submit]' );
		const status = form.querySelector( '[data-form-status]' );

		// Clear an error as soon as the visitor fixes the field.
		[ 'name', 'email', 'phone', 'consent' ].forEach( ( field ) => {
			const input = form.elements[ field ];
			input?.addEventListener( 'input', () => setError( form, field, '' ) );
			input?.addEventListener( 'change', () => setError( form, field, '' ) );
		} );

		form.addEventListener( 'submit', async ( event ) => {
			event.preventDefault();

			const i18n = settings().i18n || {};
			const { valid, errors } = validate( form );

			if ( ! valid ) {
				const firstField = Object.keys( errors )[ 0 ];
				form.elements[ firstField ]?.focus();
				showStatus( form, 'error', Object.values( errors )[ 0 ] );
				return;
			}

			// Time trap.
			const started = parseInt( form.elements.form_started_at?.value || '0', 10 );
			if ( started && Math.floor( Date.now() / 1000 ) - started < 2 ) {
				showStatus( form, 'error', i18n.error || 'Please try again.' );
				return;
			}

			const payload = collect( form );
			if ( payload.honeypot ) return;

			submit?.classList.add( 'is-loading' );
			if ( submit ) submit.disabled = true;
			showStatus( form, '', '' );
			if ( status ) status.textContent = i18n.sending || 'Sending…';

			try {
				const response = await fetch( settings().restUrl || '/wp-json/b4u/v1/lead', {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'X-WP-Nonce': settings().nonce || '',
					},
					credentials: 'same-origin',
					body: JSON.stringify( payload ),
				} );

				const result = await response.json().catch( () => ( {} ) );

				// The plugin is not active (or the route is blocked): use the
				// native admin-post handler so the enquiry is never dropped.
				if ( 404 === response.status || 405 === response.status ) {
					HTMLFormElement.prototype.submit.call( form );
					return;
				}

				if ( ! response.ok ) {
					const message = result?.message || i18n.error || 'Something went wrong.';
					showStatus( form, 'error', message );
					return;
				}

				form.reset();
				setError( form, 'name', '' );
				showStatus(
					form,
					result.queued && ! result.delivered ? 'queued' : 'success',
					result.queued && ! result.delivered ? i18n.queued : i18n.sent
				);

				if ( result.redirect ) {
					window.setTimeout( () => {
						window.location.href = result.redirect;
					}, 1200 );
				}
			} catch ( error ) {
				// Network failure: hand the submission to the native, non-JS path
				// so the enquiry is still stored and emailed.
				showStatus( form, 'queued', i18n.queued || 'Saved. We will deliver it automatically.' );
				HTMLFormElement.prototype.submit.call( form );
			} finally {
				submit?.classList.remove( 'is-loading' );
				if ( submit ) submit.disabled = false;
			}
		} );
	} );
}
