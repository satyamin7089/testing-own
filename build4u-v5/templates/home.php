<?php
/**
 * Template Name: Build4U Home
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

$contact = b4u_contact();
$services = b4u_services();
$plans = b4u_plans();
?>

<section class="hero grid-texture noise" aria-labelledby="hero-title">
	<div class="hero__orb hero__orb--a" aria-hidden="true" data-parallax="0.05"></div>
	<div class="hero__orb hero__orb--b" aria-hidden="true" data-parallax="-0.03"></div>

	<div class="container hero__inner">
		<div class="hero__copy">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Website · WhatsApp · SEO · Social · Email · CRM', 'build4u' ); ?></p>

			<h1 id="hero-title" class="hero__title">
				Build. Connect.<br>
				<span class="hero__accent">Get Found.</span><br>
				Engage. Grow.
			</h1>

			<p class="hero__sub">
				<?php esc_html_e( 'Everything your business needs to build a stronger digital presence, connect with customers and accelerate growth — all under one roof.', 'build4u' ); ?>
			</p>

			<div class="btn-row hero__actions">
				<?php
				echo b4u_button( __( "Let's Build Something", 'build4u' ), b4u_page_url( 'contact' ), 'primary', array( 'class' => 'btn--lg', 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo b4u_button( __( 'Explore Our Services', 'build4u' ), b4u_page_url( 'services' ), 'secondary', array( 'class' => 'btn--lg' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</div>

			<ul class="hero__trust">
				<li><?php echo b4u_icon( 'pin', 'icon--xs' ); ?><?php esc_html_e( 'Kanpur, India — serving clients across India', 'build4u' ); ?></li>
				<li><?php echo b4u_icon( 'clock', 'icon--xs' ); ?><?php esc_html_e( 'Enquiries answered within one business day', 'build4u' ); ?></li>
				<li><?php echo b4u_icon( 'code', 'icon--xs' ); ?><?php esc_html_e( 'No page builder, no jQuery, no plugin bloat', 'build4u' ); ?></li>
				<li><?php echo b4u_icon( 'lock', 'icon--xs' ); ?><?php esc_html_e( 'You own your domain, accounts and data', 'build4u' ); ?></li>
			</ul>

			<p class="hero__direct">
				<?php esc_html_e( 'Prefer to talk now?', 'build4u' ); ?>
				<a href="tel:<?php echo esc_attr( $contact['phone_raw'] ); ?>"><?php echo esc_html( $contact['phone'] ); ?></a>
				<span aria-hidden="true">·</span>
				<a href="<?php echo esc_url( b4u_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'WhatsApp', 'build4u' ); ?></a>
			</p>
		</div>

		<div class="hero__visual">
			<div class="crm" data-crm-dashboard aria-label="<?php esc_attr_e( 'Illustrative CRM dashboard showing leads, conversations and campaign activity', 'build4u' ); ?>">
				<div class="crm__topbar">
					<span class="crm__brand">
						<span class="crm__brand-mark" aria-hidden="true"><?php echo b4u_icon( 'grid' ); ?></span>
						<span>
							<strong><?php esc_html_e( 'Your workspace', 'build4u' ); ?></strong>
							<small><?php esc_html_e( 'Website · WhatsApp · SEO · Email', 'build4u' ); ?></small>
						</span>
					</span>
					<span class="crm__tools">
						<button class="crm__pause" type="button" data-crm-pause aria-pressed="false" aria-label="<?php esc_attr_e( 'Pause live updates', 'build4u' ); ?>" data-label-pause="<?php esc_attr_e( 'Pause live updates', 'build4u' ); ?>" data-label-resume="<?php esc_attr_e( 'Resume live updates', 'build4u' ); ?>">
							<?php echo b4u_icon( 'clock', 'icon--xs' ); ?><span><?php esc_html_e( 'Live', 'build4u' ); ?></span>
						</button>
					</span>
				</div>

				<div class="crm__kpis">
					<div class="crm__kpi">
						<span class="crm__kpi-label"><?php esc_html_e( 'New enquiries', 'build4u' ); ?></span>
						<strong><span data-kpi="18">18</span></strong>
						<span class="crm__kpi-delta"><?php echo b4u_icon( 'arrow-up-right', 'icon--xs' ); ?><?php esc_html_e( '7 days', 'build4u' ); ?></span>
					</div>
					<div class="crm__kpi">
						<span class="crm__kpi-label"><?php esc_html_e( 'WhatsApp replies', 'build4u' ); ?></span>
						<strong><span data-kpi="12">12</span></strong>
						<span class="crm__kpi-delta"><?php echo b4u_icon( 'message', 'icon--xs' ); ?><?php esc_html_e( 'shared inbox', 'build4u' ); ?></span>
					</div>
					<div class="crm__kpi">
						<span class="crm__kpi-label"><?php esc_html_e( 'Search clicks', 'build4u' ); ?></span>
						<strong><span data-kpi="426">426</span></strong>
						<span class="crm__kpi-delta"><?php echo b4u_icon( 'search', 'icon--xs' ); ?><?php esc_html_e( '28 days', 'build4u' ); ?></span>
					</div>
				</div>

				<div class="crm__grid">
					<div class="crm-card crm-card--chart">
						<div class="crm-card__head">
							<h2 class="crm-card__title"><?php esc_html_e( 'Enquiry trend', 'build4u' ); ?></h2>
							<?php echo b4u_illustrative( __( 'Sample', 'build4u' ) ); ?>
						</div>
						<svg class="crm-spark" viewBox="0 0 126 40" preserveAspectRatio="none" aria-hidden="true">
							<defs>
								<linearGradient id="b4u-spark-fill" x1="0" y1="0" x2="0" y2="1">
									<stop offset="0%" stop-color="#3b82f6" stop-opacity=".35"/>
									<stop offset="100%" stop-color="#3b82f6" stop-opacity="0"/>
								</linearGradient>
							</defs>
							<path class="crm-spark__area" d="M0 34 L14 30 L28 33 L42 24 L56 26 L70 18 L84 20 L98 12 L112 15 L126 7 L126 40 L0 40 Z" fill="url(#b4u-spark-fill)"/>
							<path class="crm-spark__line" data-spark d="M0 34 L14 30 L28 33 L42 24 L56 26 L70 18 L84 20 L98 12 L112 15 L126 7" fill="none" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
						<ul class="crm-legend">
							<li><span class="dot dot--blue" aria-hidden="true"></span><?php esc_html_e( 'Forms', 'build4u' ); ?></li>
							<li><span class="dot dot--cyan" aria-hidden="true"></span><?php esc_html_e( 'WhatsApp', 'build4u' ); ?></li>
							<li><span class="dot dot--green" aria-hidden="true"></span><?php esc_html_e( 'Calls', 'build4u' ); ?></li>
						</ul>
					</div>

					<div class="crm-card crm-card--pipeline">
						<div class="crm-card__head">
							<h2 class="crm-card__title"><?php esc_html_e( 'Pipeline', 'build4u' ); ?></h2>
							<?php echo b4u_illustrative( __( 'Sample', 'build4u' ) ); ?>
						</div>
						<ol class="pipeline">
							<li><span><?php esc_html_e( 'New', 'build4u' ); ?></span><b>14</b></li>
							<li><span><?php esc_html_e( 'Contacted', 'build4u' ); ?></span><b>9</b></li>
							<li><span><?php esc_html_e( 'Proposal', 'build4u' ); ?></span><b>5</b></li>
							<li><span><?php esc_html_e( 'Won', 'build4u' ); ?></span><b>3</b></li>
						</ol>
					</div>

					<div class="crm-card crm-card--bars">
						<div class="crm-card__head">
							<h2 class="crm-card__title"><?php esc_html_e( 'Channel mix', 'build4u' ); ?></h2>
							<?php echo b4u_illustrative( __( 'Sample', 'build4u' ) ); ?>
						</div>
						<div class="crm-bars" aria-hidden="true">
							<span data-bar="46" style="height:46%"></span>
							<span data-bar="64" style="height:64%"></span>
							<span data-bar="38" style="height:38%"></span>
							<span data-bar="82" style="height:82%"></span>
							<span data-bar="56" style="height:56%"></span>
							<span data-bar="70" style="height:70%"></span>
						</div>
						<ul class="crm-legend">
							<li><?php esc_html_e( 'Search', 'build4u' ); ?></li>
							<li><?php esc_html_e( 'WhatsApp', 'build4u' ); ?></li>
							<li><?php esc_html_e( 'Email', 'build4u' ); ?></li>
						</ul>
					</div>

					<div class="crm-card crm-card--feed">
						<div class="crm-card__head">
							<h2 class="crm-card__title"><?php esc_html_e( 'Live activity', 'build4u' ); ?></h2>
							<span class="crm-live"><span class="crm-live__dot" aria-hidden="true"></span><?php esc_html_e( 'updating', 'build4u' ); ?></span>
						</div>
						<ul class="live-feed" data-feed aria-live="off">
							<li class="live-feed__item live-feed__item--blue">
								<span class="live-feed__dot" aria-hidden="true"></span>
								<span class="live-feed__text"><strong><?php esc_html_e( 'Website enquiry', 'build4u' ); ?></strong><small><?php esc_html_e( 'Pricing page · Google / cpc', 'build4u' ); ?></small></span>
								<span class="live-feed__time"><?php esc_html_e( 'just now', 'build4u' ); ?></span>
							</li>
							<li class="live-feed__item live-feed__item--green">
								<span class="live-feed__dot" aria-hidden="true"></span>
								<span class="live-feed__text"><strong><?php esc_html_e( 'WhatsApp reply', 'build4u' ); ?></strong><small><?php esc_html_e( 'Manufacturer · Kanpur', 'build4u' ); ?></small></span>
								<span class="live-feed__time"><?php esc_html_e( '3m ago', 'build4u' ); ?></span>
							</li>
							<li class="live-feed__item live-feed__item--cyan">
								<span class="live-feed__dot" aria-hidden="true"></span>
								<span class="live-feed__text"><strong><?php esc_html_e( 'Call click', 'build4u' ); ?></strong><small><?php esc_html_e( 'Mobile · Website4U page', 'build4u' ); ?></small></span>
								<span class="live-feed__time"><?php esc_html_e( '6m ago', 'build4u' ); ?></span>
							</li>
						</ul>
					</div>

					<div class="crm-card crm-card--wa">
						<div class="crm-card__head">
							<h2 class="crm-card__title"><?php esc_html_e( 'WhatsApp', 'build4u' ); ?></h2>
							<span class="tag tag--dark"><?php esc_html_e( 'API', 'build4u' ); ?></span>
						</div>
						<div class="wa-thread">
							<p class="wa-thread__in"><?php esc_html_e( 'Do you build catalogues for exporters?', 'build4u' ); ?></p>
							<p class="wa-thread__out"><?php esc_html_e( 'Yes — with enquiry capture per product. Sending two examples.', 'build4u' ); ?></p>
						</div>
						<p class="crm-card__foot"><?php echo b4u_icon( 'check', 'icon--xs' ); ?><?php esc_html_e( 'Attached to lead #1042', 'build4u' ); ?></p>
					</div>

					<div class="crm-card crm-card--campaign">
						<div class="crm-card__head">
							<h2 class="crm-card__title"><?php esc_html_e( 'Email nurture', 'build4u' ); ?></h2>
							<?php echo b4u_illustrative( __( 'Sample', 'build4u' ) ); ?>
						</div>
						<ul class="campaign">
							<li><span><?php esc_html_e( 'Step 1 · Thank you', 'build4u' ); ?></span><b><?php esc_html_e( 'sent', 'build4u' ); ?></b></li>
							<li><span><?php esc_html_e( 'Step 2 · Relevant work', 'build4u' ); ?></span><b><?php esc_html_e( 'sent', 'build4u' ); ?></b></li>
							<li><span><?php esc_html_e( 'Step 3 · Checklist', 'build4u' ); ?></span><b><?php esc_html_e( 'queued', 'build4u' ); ?></b></li>
						</ul>
					</div>
				</div>

				<div class="crm__toast" aria-hidden="true">
					<span class="crm__toast-icon"><?php echo b4u_icon( 'bolt' ); ?></span>
					<span><strong><?php esc_html_e( 'Lead assigned', 'build4u' ); ?></strong><small><?php esc_html_e( 'to the team · source recorded', 'build4u' ); ?></small></span>
				</div>
			</div>

			<p class="crm__caption">
				<?php echo b4u_icon( 'info', 'icon--xs' ); ?>
				<?php esc_html_e( 'Representative interface with sample figures. Your website visitors never see this screen — they only see your brand.', 'build4u' ); ?>
			</p>
		</div>
	</div>
</section>

<section class="section section--tight services-strip" aria-labelledby="strip-title">
	<div class="container">
		<h2 id="strip-title" class="visually-hidden"><?php esc_html_e( 'What we connect', 'build4u' ); ?></h2>
		<ul class="strip">
			<?php foreach ( $services as $key => $service ) : ?>
				<li>
					<a href="<?php echo esc_url( b4u_service_url( $key ) ); ?>">
						<?php echo b4u_icon( $service['icon'], 'icon--sm' ); ?>
						<span><?php echo esc_html( $service['name'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
			<li>
				<a href="<?php echo esc_url( b4u_page_url( 'crm-integrations' ) ); ?>">
					<?php echo b4u_icon( 'database', 'icon--sm' ); ?>
					<span>CRM</span>
				</a>
			</li>
		</ul>
	</div>
</section>

<section class="section" aria-labelledby="problem-title">
	<div class="container">
		<div class="split split--5-7" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_section_head(
					__( 'The pattern we keep seeing', 'build4u' ),
					__( 'Five vendors. Twelve plugins. Nobody owns the result.', 'build4u' ),
					__( 'Most SME digital stacks were assembled one emergency at a time. Each piece works alone. Nothing connects. The business ends up paying for tools and managing hand-offs instead of talking to customers.', 'build4u' )
				);
				?>
				<div class="stack">
					<p class="lede"><?php esc_html_e( 'We replace that with one accountable partner and one system: a fast site, connected messaging, honest search work and a CRM where every enquiry is attributed.', 'build4u' ); ?></p>
					<?php
					echo b4u_button( __( 'How our engineering works', 'build4u' ), b4u_page_url( 'custom-development' ), 'secondary', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				</div>
			</div>
			<div class="split__col">
				<div class="problem-list">
					<?php
					$home_problems = array_slice( b4u_problem_statements(), 0, 4 );
					foreach ( $home_problems as $index => $problem ) :
						?>
						<blockquote class="problem-quote" data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $index % 4 ) ); ?>">
							<span class="tag"><?php echo esc_html( $problem['tag'] ); ?></span>
							<p><?php echo esc_html( $problem['quote'] ); ?></p>
						</blockquote>
					<?php endforeach; ?>
				</div>
				<p class="problem-foot">
					<?php echo b4u_icon( 'info', 'icon--xs' ); ?>
					<?php esc_html_e( 'These are patterns we hear from businesses, not client quotations.', 'build4u' ); ?>
				</p>
			</div>
		</div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="services-title">
	<div class="container">
		<div class="section-head section-head--split">
			<?php
			b4u_section_head(
				__( 'Five disciplines, one team', 'build4u' ),
				__( 'Services that were designed to talk to each other.', 'build4u' ),
				__( 'Start with one. Add the next when the first is producing enquiries. Nothing needs rebuilding, because every service writes to the same lead record.', 'build4u' )
			);
			?>
			<div class="section-head__aside">
				<?php echo b4u_button( __( 'See all services', 'build4u' ), b4u_page_url( 'services' ), 'secondary', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>

		<div class="service-grid">
			<?php $index = 0; foreach ( $services as $key => $service ) : ?>
				<a class="service-card<?php echo 0 === $index ? ' service-card--feature' : ''; ?>" href="<?php echo esc_url( b4u_service_url( $key ) ); ?>" data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $index % 4 ) ); ?>">
					<span class="service-card__icon"><?php echo b4u_icon( $service['icon'] ); ?></span>
					<span class="service-card__discipline"><?php echo esc_html( $service['discipline'] ); ?></span>
					<h3 class="service-card__name"><?php echo esc_html( $service['name'] ); ?></h3>
					<p class="service-card__benefit"><?php echo esc_html( $service['benefit'] ); ?></p>
					<p class="service-card__copy"><?php echo esc_html( $service['short'] ); ?></p>
					<span class="service-card__foot"><?php echo esc_html( sprintf( /* translators: %s: service name. */ __( 'Explore %s', 'build4u' ), $service['name'] ) ); ?><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></span>
				</a>
				<?php $index++; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="outcomes-title">
	<div class="container">
		<?php
		b4u_section_head(
			__( 'What changes', 'build4u' ),
			__( 'Outcomes we can be held to — described without invented numbers.', 'build4u' ),
			__( 'We will not show you a screenshot of a dashboard we cannot verify. These are the working conditions we build for, and the things you can check yourself after launch.', 'build4u' ),
			'h2',
			'left',
			'outcomes-title'
		);
		?>
		<div class="outcome-grid">
			<?php
			$outcomes = array(
				array( 'icon' => 'gauge', 'title' => 'Pages that load on a 4G phone', 'copy' => 'A performance budget agreed before design begins: initial JS under 90 KB gzipped, LCP under 2s on 4G, and no layout shift when images or menus appear.' ),
				array( 'icon' => 'database', 'title' => 'One place for every enquiry', 'copy' => 'Form, WhatsApp, call click and download all land on the same lead record with the page, campaign and device attached — so follow-up has context.' ),
				array( 'icon' => 'search', 'title' => 'Search work with an honest clock', 'copy' => 'Research first, then pages built around real queries. Movement in 3–6 months, compounding from 6–12. No guaranteed positions.' ),
				array( 'icon' => 'refresh', 'title' => 'Follow-up that does not depend on memory', 'copy' => 'Templates, reminders and nurture sequences run on a queue. If someone gets busy, the customer still hears back.' ),
			);
			foreach ( $outcomes as $index => $item ) :
				?>
				<article class="outcome-card" data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $index % 4 ) ); ?>">
					<span class="outcome-card__icon"><?php echo b4u_icon( $item['icon'] ); ?></span>
					<h3 class="outcome-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
					<p><?php echo esc_html( $item['copy'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--navy engine-band" aria-labelledby="engine-title">
	<div class="engine-band__glow" aria-hidden="true"></div>
	<div class="container">
		<div class="engine-band__inner">
			<div class="engine-band__copy">
				<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'No plugin bloat', 'build4u' ); ?></p>
				<h2 id="engine-title"><?php esc_html_e( 'We build our own plugins. Only the features you need ship.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'A typical SME site runs 10–25 plugins. Each one is another update, another vulnerability and another few hundred kilobytes on every page. We write purpose-built modules instead: audited, minimal, and loaded only where they are used.', 'build4u' ); ?></p>
				<ul class="engine-list">
					<li><?php echo b4u_icon( 'check' ); ?><span><strong><?php esc_html_e( 'Payments without WooCommerce', 'build4u' ); ?></strong><?php esc_html_e( 'Razorpay, PayU, Stripe or Cashfree wired directly — no cart engine for a single payment button.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'check' ); ?><span><strong><?php esc_html_e( 'Right-sized features', 'build4u' ); ?></strong><?php esc_html_e( 'Need three functions? You get three, not a twenty-feature monolith loading on every page.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'check' ); ?><span><strong><?php esc_html_e( 'No builder licence, no lock-in', 'build4u' ); ?></strong><?php esc_html_e( 'Standard WordPress. Your theme and content stay yours, on hosting you choose.', 'build4u' ); ?></span></li>
				</ul>
				<div class="btn-row">
					<?php
					echo b4u_button( __( 'Read the engineering argument', 'build4u' ), b4u_page_url( 'custom-development' ), 'light', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo b4u_button( __( 'See the technology', 'build4u' ), b4u_page_url( 'technology' ), 'outline-light' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				</div>
			</div>

			<div class="engine-visual" aria-hidden="true">
				<div class="stack-visual">
					<span class="stack-visual__chip"><?php esc_html_e( 'Slider plugin', 'build4u' ); ?></span>
					<span class="stack-visual__chip"><?php esc_html_e( 'Form plugin', 'build4u' ); ?></span>
					<span class="stack-visual__chip"><?php esc_html_e( 'SEO plugin', 'build4u' ); ?></span>
					<span class="stack-visual__chip"><?php esc_html_e( 'Popup plugin', 'build4u' ); ?></span>
					<span class="stack-visual__chip"><?php esc_html_e( 'Builder add-on', 'build4u' ); ?></span>
					<span class="stack-visual__chip"><?php esc_html_e( 'Security plugin', 'build4u' ); ?></span>
					<span class="stack-visual__chip stack-visual__chip--fade"><?php esc_html_e( '+ 11 more', 'build4u' ); ?></span>
					<span class="stack-visual__arrow"><?php echo b4u_icon( 'arrow-right' ); ?></span>
					<span class="stack-visual__result">
						<?php echo b4u_icon( 'bolt' ); ?>
						<strong><?php esc_html_e( 'One lean module', 'build4u' ); ?></strong>
						<small><?php esc_html_e( 'loads only where needed', 'build4u' ); ?></small>
					</span>
				</div>
				<p class="engine-visual__note"><?php echo b4u_icon( 'info', 'icon--xs' ); ?><?php esc_html_e( 'Illustrative of a typical stack, not a specific client site.', 'build4u' ); ?></p>
			</div>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="crm-story-title">
	<div class="container">
		<div class="crm-story">
			<div class="crm-story__copy">
				<?php
				b4u_section_head(
					__( 'CRM, without the branded form', 'build4u' ),
					__( 'Your website stays your website. The CRM works quietly behind it.', 'build4u' ),
					__( 'Visitors never see a CRM login, an embedded vendor form or a “powered by” badge. They see your design. Behind it, every enquiry is routed, attributed and queued for follow-up.', 'build4u' ),
					'h2',
					'left',
					'crm-story-title'
				);
				?>
				<ul class="crm-story__points">
					<li><?php echo b4u_icon( 'check' ); ?><span><?php esc_html_e( 'Native forms, buttons and call links — styled by your site, not by a vendor.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'check' ); ?><span><?php esc_html_e( 'No redirect to a CRM page, no iframe, no vendor badge anywhere.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'check' ); ?><span><?php esc_html_e( 'Queue and retry: a CRM outage never loses an enquiry.', 'build4u' ); ?></span></li>
				</ul>
				<?php echo b4u_button( __( 'How the connection works', 'build4u' ), b4u_page_url( 'crm-integrations' ), 'secondary', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>

			<div class="crm-story__flow" aria-label="<?php esc_attr_e( 'Lead flow from website to CRM', 'build4u' ); ?>">
				<?php
				$flow = array(
					array( 'icon' => 'users', 'title' => 'Visitor acts', 'copy' => 'Form, WhatsApp click, call click or download.' ),
					array( 'icon' => 'filter', 'title' => 'Validated in the page', 'copy' => 'Nonce, honeypot, time trap and rate limit.' ),
					array( 'icon' => 'code', 'title' => 'Posts to the lead API', 'copy' => 'REST, token-authenticated, JSON payload.' ),
					array( 'icon' => 'database', 'title' => 'Lands in the CRM', 'copy' => 'Source, page, campaign, device, consent.' ),
					array( 'icon' => 'refresh', 'title' => 'Follow-up runs', 'copy' => 'Assignment, reminders, WhatsApp and email.' ),
				);
				foreach ( $flow as $index => $step ) :
					?>
					<div class="flow-step" data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $index % 4 ) ); ?>">
						<span class="flow-step__num"><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<span class="flow-step__icon"><?php echo b4u_icon( $step['icon'] ); ?></span>
						<span class="flow-step__text"><strong><?php echo esc_html( $step['title'] ); ?></strong><small><?php echo esc_html( $step['copy'] ); ?></small></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="process-title">
	<div class="container">
		<?php
		b4u_section_head(
			__( 'How a project runs', 'build4u' ),
			__( 'Four steps. No mystery, no monthly surprise.', 'build4u' ),
			__( 'Every engagement starts with diagnosis, because the right fix depends on what is actually broken. You approve scope and cost before build begins.', 'build4u' ),
			'h2',
			'left',
			'process-title'
		);
		?>
		<ol class="process">
			<?php
			$steps = array(
				array( 'title' => 'Diagnose', 'copy' => 'A short call and an audit of what exists: speed, plugin load, search visibility, lead capture and where enquiries currently die.', 'out' => 'Findings + fixed-scope proposal' ),
				array( 'title' => 'Design the system', 'copy' => 'Page architecture, message hierarchy, the CRM field map and the measurement plan — agreed in writing before anyone builds.', 'out' => 'Approved scope and timeline' ),
				array( 'title' => 'Build and connect', 'copy' => 'Theme, modules, integrations and content. Tested on real devices, with the lead path checked end to end.', 'out' => 'Staging review' ),
				array( 'title' => 'Launch and measure', 'copy' => 'Redirects, sitemap, analytics and CRM delivery verified. Then monthly reporting against enquiries, not vanity metrics.', 'out' => 'Live site + monthly report' ),
			);
			foreach ( $steps as $index => $step ) :
				?>
				<li class="process__step" data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $index % 4 ) ); ?>">
					<span class="process__num"><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3><?php echo esc_html( $step['title'] ); ?></h3>
					<p><?php echo esc_html( $step['copy'] ); ?></p>
					<p class="process__out"><?php echo b4u_icon( 'check', 'icon--xs' ); ?><?php echo esc_html( $step['out'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="section" aria-labelledby="plans-title">
	<div class="container">
		<div class="section-head section-head--split">
			<?php
			b4u_section_head(
				__( 'Ways to work together', 'build4u' ),
				__( 'Custom-quoted, because honest scopes are not one-size-fits-all.', 'build4u' ),
				__( 'We publish the shape of each plan rather than a fake price. After a short call you get a proposal that separates one-time build costs from recurring work and third-party charges.', 'build4u' )
			);
			?>
			<div class="section-head__aside">
				<?php echo b4u_button( __( 'Compare plans', 'build4u' ), b4u_page_url( 'pricing' ), 'secondary', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>

		<div class="plan-grid">
			<?php foreach ( $plans as $key => $plan ) : ?>
				<article class="plan-card<?php echo ! empty( $plan['popular'] ) ? ' plan-card--popular' : ''; ?>" data-reveal>
					<?php if ( ! empty( $plan['popular'] ) ) : ?>
						<span class="plan-card__badge"><?php esc_html_e( 'Most chosen starting point', 'build4u' ); ?></span>
					<?php endif; ?>
					<span class="plan-card__icon"><?php echo b4u_icon( $plan['icon'] ); ?></span>
					<h3 class="plan-card__name"><?php echo esc_html( $plan['name'] ); ?></h3>
					<p class="plan-card__for"><?php echo esc_html( $plan['for'] ); ?></p>
					<p class="plan-card__price"><?php echo esc_html( $plan['price'] ); ?></p>
					<ul class="plan-card__list">
						<?php foreach ( array_slice( $plan['includes'], 0, 4 ) as $item ) : ?>
							<li><?php echo b4u_icon( 'check', 'icon--xs' ); ?><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
					<div class="plan-card__foot">
						<?php echo b4u_button( __( 'Discuss this scope', 'build4u' ), b4u_page_url( 'contact' ), ! empty( $plan['popular'] ) ? 'primary' : 'secondary', array( 'class' => 'btn--block' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--tight" aria-labelledby="proof-title">
	<div class="container">
		<div class="proof-panel" data-reveal>
			<div class="proof-panel__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Proof, honestly', 'build4u' ); ?></p>
				<h2 id="proof-title"><?php esc_html_e( 'We would rather show you nothing than show you something invented.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'Client names, quotes and metrics appear on this site only with written permission, with the starting point and method explained. Until a client approves a story, this page stays a standard — not a gallery of borrowed logos.', 'build4u' ); ?></p>
				<?php echo b4u_button( __( 'Read our reporting standard', 'build4u' ), b4u_page_url( 'work' ), 'secondary', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<ul class="proof-panel__list">
				<li><?php echo b4u_icon( 'close', 'icon--sm' ); ?><span><?php esc_html_e( 'No invented logos, awards or certification badges', 'build4u' ); ?></span></li>
				<li><?php echo b4u_icon( 'close', 'icon--sm' ); ?><span><?php esc_html_e( 'No “#1 ranking in 15 days” claims', 'build4u' ); ?></span></li>
				<li><?php echo b4u_icon( 'close', 'icon--sm' ); ?><span><?php esc_html_e( 'No sample dashboards presented as client results', 'build4u' ); ?></span></li>
				<li><?php echo b4u_icon( 'check', 'icon--sm' ); ?><span><?php esc_html_e( 'Challenge, approach, evidence and approval — in that order', 'build4u' ); ?></span></li>
			</ul>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="home-faq-title">
	<div class="container">
		<div class="split split--5-7" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_section_head(
					__( 'Questions we get asked', 'build4u' ),
					__( 'Straight answers before you spend anything.', 'build4u' ),
					__( 'If your question is not here, WhatsApp us. A real person replies — usually the same person who would scope your work.', 'build4u' ),
					'h2',
					'left',
					'home-faq-title'
				);
				?>
				<div class="faq-side">
					<a class="faq-side__link" href="<?php echo esc_url( b4u_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo b4u_icon( 'message' ); ?>
						<span><strong><?php esc_html_e( 'Ask on WhatsApp', 'build4u' ); ?></strong><small><?php esc_html_e( 'Usually answered within the hour, Mon–Sat', 'build4u' ); ?></small></span>
					</a>
					<a class="faq-side__link" href="tel:<?php echo esc_attr( $contact['phone_raw'] ); ?>">
						<?php echo b4u_icon( 'phone' ); ?>
						<span><strong><?php echo esc_html( $contact['phone'] ); ?></strong><small><?php esc_html_e( '10:00–19:00 IST', 'build4u' ); ?></small></span>
					</a>
				</div>
			</div>
			<div class="split__col">
				<?php b4u_faq( b4u_faqs( 'home' ), '', 'home-faq-title' ); ?>
			</div>
		</div>
	</div>
</section>

<?php b4u_cta_band(); ?>

<?php get_footer(); ?>
