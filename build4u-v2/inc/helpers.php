<?php

defined( 'ABSPATH' ) || exit;

function b4v2_services() {
	return array(
		'website4u' => array(
			'name'        => 'Website4U',
			'category'    => 'Website development',
			'slug'        => 'services/website4u',
			'tagline'     => 'A better digital foundation.',
			'description' => 'Custom WordPress website development with brand-first design, purposeful features and forms that can pass leads to your CRM.',
			'icon'        => 'browser',
		),
		'whatsapp4u' => array(
			'name'        => 'WhatsApp4U',
			'category'    => 'WhatsApp Business Platform',
			'slug'        => 'services/whatsapp4u',
			'tagline'     => 'Turn conversations into business.',
			'description' => 'Plan compliant WhatsApp Business Platform workflows for enquiries, updates and support, with a clear hand-off to your team.',
			'icon'        => 'message',
		),
		'seo4u' => array(
			'name'        => 'SEO4U',
			'category'    => 'Organic search strategy',
			'slug'        => 'services/seo4u',
			'tagline'     => 'Get found when customers search.',
			'description' => 'Research-led SEO for relevant searches: site structure, useful content and ongoing measurement without ranking guarantees.',
			'icon'        => 'search',
		),
		'smo4u' => array(
			'name'        => 'SMO4U',
			'category'    => 'Social media optimisation',
			'slug'        => 'services/smo4u',
			'tagline'     => 'Build a consistent social presence.',
			'description' => 'A practical content rhythm with planning, approval, scheduling and platform-aware posting automation where available.',
			'icon'        => 'spark',
		),
		'marketing4u' => array(
			'name'        => 'Marketing4U',
			'category'    => 'Email and marketing automation',
			'slug'        => 'services/marketing4u',
			'tagline'     => 'Keep useful follow-up moving.',
			'description' => 'Permission-led email journeys and CRM-connected marketing workflows that help teams follow up with context.',
			'icon'        => 'workflow',
		),
	);
}

function b4v2_page_url( $slug ) {
	if ( 'home' === $slug || '' === $slug ) {
		return home_url( '/' );
	}

	$page = get_page_by_path( trim( $slug, '/' ), OBJECT, 'page' );

	return $page ? get_permalink( $page ) : home_url( '/' . trim( $slug, '/' ) . '/' );
}

function b4v2_icon( $name ) {
	$icons = array(
		'arrow'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 5l7 7-7 7"/></svg>',
		'arrow-up'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>',
		'check'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>',
		'plus'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>',
		'chevron'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m7 10 5 5 5-5"/></svg>',
		'browser'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M3 9h18M7 6.5h.01M10 6.5h.01"/></svg>',
		'message'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11.5a7.5 7.5 0 0 1-8 7.5 8.4 8.4 0 0 1-3.5-.8L4 20l1.2-3.8A7.2 7.2 0 0 1 4 12a7.5 7.5 0 0 1 8-7.5 7.5 7.5 0 0 1 8 7Z"/><path d="M8 12h8M8 9h5"/></svg>',
		'search'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>',
		'spark'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 1.6 6.4L20 11l-6.4 1.6L12 19l-1.6-6.4L4 11l6.4-1.6L12 3Z"/><path d="m19 16 .8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8L19 16Z"/></svg>',
		'workflow'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="7" height="6" rx="2"/><rect x="14" y="14" width="7" height="6" rx="2"/><path d="M10 7h4a3 3 0 0 1 3 3v4M7 10v4a3 3 0 0 0 3 3h4"/></svg>',
		'shield'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 20 6v5c0 5.2-3.3 8.4-8 10-4.7-1.6-8-4.8-8-10V6l8-3Z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg>',
		'bolt'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.2 2 5 13h6l-.2 9L19 10h-6l.2-8Z"/></svg>',
		'globe'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/></svg>',
		'phone'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3h3l1.2 4-2 1.5a15 15 0 0 0 6.3 6.3l1.5-2 4 1.2v3c0 1.1-.9 2-2 2C10 19 5 14 5 5c0-1.1.9-2 2-2Z"/></svg>',
		'mail'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>',
		'lock'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['spark'];
}

function b4v2_section_heading( $eyebrow, $title, $description = '', $align = '' ) {
	?>
	<div class="section-heading<?php echo 'left' === $align ? ' section-heading--left' : ''; ?>" data-reveal>
		<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php echo esc_html( $eyebrow ); ?></p>
		<h2><?php echo esc_html( $title ); ?></h2>
		<?php if ( $description ) : ?><p class="section-heading__copy"><?php echo esc_html( $description ); ?></p><?php endif; ?>
	</div>
	<?php
}

function b4v2_page_hero( $eyebrow, $title, $accent, $description, $panel ) {
	$panel = wp_parse_args(
		$panel,
		array(
			'label' => 'BUILD4U APPROACH',
			'title' => 'Built around your business.',
			'copy'  => 'Choose the right pieces, connect them carefully and keep the experience yours.',
			'steps' => array( 'Understand the requirement', 'Build the right experience', 'Connect the workflow' ),
		)
	);
	?>
	<section class="page-hero">
		<div class="page-hero__grid" aria-hidden="true"></div>
		<div class="page-hero__glow" aria-hidden="true"></div>
		<div class="container page-hero__inner">
			<div class="page-hero__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php echo esc_html( $eyebrow ); ?></p>
				<h1 class="page-hero__title"><?php echo esc_html( $title ); ?> <span><?php echo esc_html( $accent ); ?></span></h1>
				<p class="page-hero__description"><?php echo esc_html( $description ); ?></p>
				<div class="page-hero__actions">
					<a class="button button--primary" href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">Talk through your goals <span class="button__icon"><?php echo b4v2_icon( 'arrow' ); ?></span></a>
					<a class="button button--quiet" href="<?php echo esc_url( b4v2_page_url( 'services' ) ); ?>">Explore services</a>
				</div>
				<div class="page-hero__trust"><span><?php echo b4v2_icon( 'check' ); ?> Built around your process</span><span><?php echo b4v2_icon( 'check' ); ?> Scope before software</span></div>
			</div>
			<div class="page-hero__visual" role="group" aria-label="Build4U project workflow">
				<div class="signal-card" data-reveal>
					<div class="signal-card__top"><span class="signal-card__mark" aria-hidden="true">B</span><span><?php echo esc_html( $panel['label'] ); ?></span><span class="signal-card__status"><i></i> BUILT TO FIT</span></div>
					<div class="signal-card__body">
						<p class="signal-card__overline">A CONNECTED DIGITAL SYSTEM</p>
						<h2><?php echo esc_html( $panel['title'] ); ?></h2>
						<p class="signal-card__copy"><?php echo esc_html( $panel['copy'] ); ?></p>
						<ol class="signal-card__steps">
							<?php foreach ( array_slice( (array) $panel['steps'], 0, 3 ) as $index => $step ) : ?>
							<li><span class="signal-card__step-number">0<?php echo esc_html( (string) ( $index + 1 ) ); ?></span><span><?php echo esc_html( $step ); ?></span><span class="signal-card__step-dot" aria-hidden="true"></span></li>
							<?php endforeach; ?>
						</ol>
					</div>
					<div class="signal-card__bottom"><span>DESIGN</span><i></i><span>DEVELOPMENT</span><i></i><span>INTEGRATION</span></div>
				</div>
				<span class="page-hero__orbit page-hero__orbit--one" aria-hidden="true"></span><span class="page-hero__orbit page-hero__orbit--two" aria-hidden="true"></span>
			</div>
		</div>
	</section>
	<?php
}

function b4v2_cta_section( $eyebrow, $title, $description, $button_text = 'Plan your next step' ) {
	?>
	<section class="closing-cta">
		<div class="container closing-cta__inner" data-reveal>
			<div class="closing-cta__signal" aria-hidden="true"><span></span><span></span><span></span></div>
			<div class="closing-cta__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php echo esc_html( $eyebrow ); ?></p>
				<h2><?php echo esc_html( $title ); ?></h2>
				<p><?php echo esc_html( $description ); ?></p>
			</div>
			<a class="button button--primary" href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>"><?php echo esc_html( $button_text ); ?><span class="button__icon"><?php echo b4v2_icon( 'arrow' ); ?></span></a>
		</div>
	</section>
	<?php
}

function b4v2_nav_fallback() {
	$links = array(
		'Home'         => 'home',
		'Services'     => 'services',
		'Solutions'    => 'solutions',
		'Case Studies' => 'case-studies',
		'Pricing'      => 'pricing',
		'Resources'    => 'resources',
		'About'        => 'about',
		'Contact'      => 'contact',
	);
	echo '<ul class="primary-menu">';
	foreach ( $links as $label => $slug ) {
		$active = ( is_page() && get_page_template_slug() === 'templates/' . sanitize_title( $slug ) . '.php' ) || ( 'home' === $slug && is_front_page() );
		echo '<li class="menu-item' . ( $active ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( b4v2_page_url( $slug ) ) . '"' . ( $active ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

function b4v2_lead_form( $context = 'Website enquiry' ) {
	$form_id      = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'b4v2-lead-' ) : 'b4v2-lead-form';
	$redirect_url = is_singular() ? get_permalink() : home_url( '/' );
	$status       = isset( $_GET['lead_status'] ) && is_string( $_GET['lead_status'] ) ? sanitize_key( wp_unslash( $_GET['lead_status'] ) ) : '';
	$services     = b4v2_services();
	?>
	<div class="lead-form-shell">
		<?php if ( 'success' === $status ) : ?><div class="form-notice form-notice--success" role="status">Thanks — your enquiry is in. We’ll reply using your preferred contact channel.</div><?php elseif ( 'error' === $status ) : ?><div class="form-notice form-notice--error" role="alert">We couldn’t send that just now. Please try again or contact us directly.</div><?php endif; ?>
		<form id="<?php echo esc_attr( $form_id ); ?>" class="lead-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" data-lead-form>
			<?php wp_nonce_field( 'b4v2_submit_lead', 'b4v2_nonce' ); ?>
			<input type="hidden" name="action" value="b4v2_submit_lead">
			<input type="hidden" name="redirect_to" value="<?php echo esc_url( $redirect_url ); ?>">
			<input type="hidden" name="source" value="<?php echo esc_attr( $context ); ?>">
			<input type="hidden" name="form_started_at" value="<?php echo esc_attr( (string) time() ); ?>">
			<div class="form-trap" aria-hidden="true"><label for="<?php echo esc_attr( $form_id ); ?>-company-url">Leave this field empty</label><input id="<?php echo esc_attr( $form_id ); ?>-company-url" type="text" name="company_url" tabindex="-1" autocomplete="off"></div>
			<div class="lead-form__grid">
				<div class="form-field"><label for="<?php echo esc_attr( $form_id ); ?>-name">Your name <span>*</span></label><input id="<?php echo esc_attr( $form_id ); ?>-name" name="name" type="text" autocomplete="name" maxlength="120" required></div>
				<div class="form-field"><label for="<?php echo esc_attr( $form_id ); ?>-business">Business name</label><input id="<?php echo esc_attr( $form_id ); ?>-business" name="business" type="text" autocomplete="organization" maxlength="160"></div>
				<div class="form-field"><label for="<?php echo esc_attr( $form_id ); ?>-email">Work email <span>*</span></label><input id="<?php echo esc_attr( $form_id ); ?>-email" name="email" type="email" autocomplete="email" maxlength="190" required></div>
				<div class="form-field"><label for="<?php echo esc_attr( $form_id ); ?>-phone">Phone / WhatsApp</label><input id="<?php echo esc_attr( $form_id ); ?>-phone" name="phone" type="tel" autocomplete="tel" maxlength="40" placeholder="+91"></div>
				<div class="form-field"><label for="<?php echo esc_attr( $form_id ); ?>-service">What would you like to improve?</label><select id="<?php echo esc_attr( $form_id ); ?>-service" name="service"><option value="Not sure yet">Not sure yet</option><?php foreach ( $services as $service ) : ?><option value="<?php echo esc_attr( $service['name'] ); ?>"<?php selected( $context, $service['name'] ); ?>><?php echo esc_html( $service['name'] . ' — ' . $service['category'] ); ?></option><?php endforeach; ?><option value="CRM and website integration">CRM and website integration</option><option value="Payment gateway integration">Payment gateway integration</option></select></div>
				<div class="form-field"><label for="<?php echo esc_attr( $form_id ); ?>-preference">Preferred reply</label><select id="<?php echo esc_attr( $form_id ); ?>-preference" name="preference"><option value="Email">Email</option><option value="Phone call">Phone call</option><option value="WhatsApp">WhatsApp</option></select></div>
				<div class="form-field form-field--full"><label for="<?php echo esc_attr( $form_id ); ?>-message">A little about your requirement</label><textarea id="<?php echo esc_attr( $form_id ); ?>-message" name="message" rows="4" maxlength="2000" placeholder="What is getting in the way today?"></textarea></div>
				<div class="form-field form-field--full form-field--consent"><label class="consent-check"><input type="checkbox" name="consent" value="1" required><span>I agree that Build4U may use these details to respond to this enquiry. Read our <a href="<?php echo esc_url( b4v2_page_url( 'privacy-policy' ) ); ?>">Privacy Policy</a>.</span></label></div>
				<div class="form-field form-field--full"><button class="button button--primary button--wide" type="submit">Send enquiry <span class="button__icon"><?php echo b4v2_icon( 'arrow' ); ?></span></button><p class="form-privacy-note"><?php echo b4v2_icon( 'lock' ); ?> Your details are sent to our team and, when configured, routed to your CRM over a server-side connection.</p></div>
			</div>
		</form>
	</div>
	<?php
}
