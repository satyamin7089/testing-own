<?php
/**
 * Template Name: About Build4U
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

$contact = b4u_contact();

b4u_page_hero( array(
	'eyebrow' => __( 'About', 'build4u' ),
	'title'   => __( 'A small team in Kanpur, building the systems we wished our clients already had.', 'build4u' ),
	'lead'    => __( 'Build4U.in is owned and operated by ASRSBot Technology. We work with SMEs, manufacturers, exporters, professional firms and local businesses across India — usually replacing a stack that grew one emergency at a time.', 'build4u' ),
	'actions' => array(
		array( 'label' => __( 'Talk to us', 'build4u' ), 'url' => b4u_page_url( 'contact' ), 'variant' => 'primary', 'icon' => 'arrow-right' ),
		array( 'label' => __( 'See how we work', 'build4u' ), 'url' => b4u_page_url( 'ecosystem' ), 'variant' => 'secondary' ),
	),
	'meta'    => array(
		__( 'Kanpur, Uttar Pradesh', 'build4u' ),
		__( 'One named contact per project', 'build4u' ),
		__( 'No invented team photos or client logos', 'build4u' ),
	),
) );
?>

<section class="section">
	<div class="container">
		<div class="split split--6-6" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_section_head(
					__( 'Why we exist', 'build4u' ),
					__( 'We got tired of watching good businesses pay for bad plumbing.', 'build4u' ),
					__( 'A manufacturer with a slow catalogue. A CA firm with no visible expertise. A trader paying for WooCommerce to sell twelve products. None of these were marketing failures — they were engineering and follow-up failures.', 'build4u' ),
					'h2',
					'left',
					'why-title'
				);
				?>
				<div class="prose">
					<p><?php esc_html_e( 'So we built a different shape of agency. One team covers the website, the messaging, the search work and the campaigns, and all of it writes to the same lead record. That means fewer meetings about who owns what, and more time on the work that produces enquiries.', 'build4u' ); ?></p>
					<p><?php esc_html_e( 'We are deliberately small. The people who scope your project are the people who build it, which is why we can commit to a fixed set of deliverables and a named contact instead of an account manager relay.', 'build4u' ); ?></p>
				</div>
			</div>
			<div class="split__col">
				<div class="about-facts">
					<div class="about-fact"><span class="about-fact__label"><?php esc_html_e( 'Legal entity', 'build4u' ); ?></span><strong><?php esc_html_e( 'ASRSBot Technology', 'build4u' ); ?></strong><p><?php esc_html_e( 'Owner and operator of Build4U.in', 'build4u' ); ?></p></div>
					<div class="about-fact"><span class="about-fact__label"><?php esc_html_e( 'Base', 'build4u' ); ?></span><strong><?php echo esc_html( $contact['address'] ); ?></strong><p><?php esc_html_e( 'Working remotely with clients across India', 'build4u' ); ?></p></div>
					<div class="about-fact"><span class="about-fact__label"><?php esc_html_e( 'Hours', 'build4u' ); ?></span><strong><?php esc_html_e( 'Mon–Sat, 10:00–19:00 IST', 'build4u' ); ?></strong><p><?php esc_html_e( 'WhatsApp is usually the fastest route', 'build4u' ); ?></p></div>
					<div class="about-fact"><span class="about-fact__label"><?php esc_html_e( 'Direct', 'build4u' ); ?></span><strong><a href="tel:<?php echo esc_attr( $contact['phone_raw'] ); ?>"><?php echo esc_html( $contact['phone'] ); ?></a></strong><p><a href="mailto:<?php echo esc_attr( $contact['email'] ); ?>"><?php echo esc_html( $contact['email'] ); ?></a></p></div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="principles-title">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'How we decide', 'build4u' ); ?></p>
			<h2 id="principles-title"><?php esc_html_e( 'Five principles we actually apply.', 'build4u' ); ?></h2>
		</div>
		<ol class="principles">
			<li data-reveal><span>01</span><div><h3><?php esc_html_e( 'Diagnose before prescribing', 'build4u' ); ?></h3><p><?php esc_html_e( 'We audit before quoting. Sometimes the answer is a fix, not a rebuild — and we will say so.', 'build4u' ); ?></p></div></li>
			<li data-reveal data-reveal-delay="1"><span>02</span><div><h3><?php esc_html_e( 'Plain language, including the bad news', 'build4u' ); ?></h3><p><?php esc_html_e( 'If a budget cannot achieve the goal, or a timeline is unrealistic, you hear it before you sign.', 'build4u' ); ?></p></div></li>
			<li data-reveal data-reveal-delay="2"><span>03</span><div><h3><?php esc_html_e( 'Build only what earns its place', 'build4u' ); ?></h3><p><?php esc_html_e( 'Every feature has a performance and maintenance cost. We would rather ship three things that work.', 'build4u' ); ?></p></div></li>
			<li data-reveal><span>04</span><div><h3><?php esc_html_e( 'No borrowed proof', 'build4u' ); ?></h3><p><?php esc_html_e( 'No invented testimonials, logos, award badges or “#1” claims. Evidence or silence.', 'build4u' ); ?></p></div></li>
			<li data-reveal data-reveal-delay="1"><span>05</span><div><h3><?php esc_html_e( 'You keep the keys', 'build4u' ); ?></h3><p><?php esc_html_e( 'Domains, hosting, code, content and CRM data stay in your name. Leaving should be easy, which is why it rarely happens.', 'build4u' ); ?></p></div></li>
		</ol>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="split split--5-7" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_section_head(
					__( 'Who we work with', 'build4u' ),
					__( 'Businesses where a missed enquiry actually costs money.', 'build4u' ),
					__( 'We are not the right fit for everyone. We are a good fit when enquiries matter and someone is accountable for following them up.', 'build4u' ),
					'h2',
					'left',
					'who-title'
				);
				?>
				<?php echo b4u_button( __( 'Check the fit with us', 'build4u' ), b4u_page_url( 'contact' ), 'secondary', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<div class="split__col">
				<ul class="who-grid">
					<li><?php echo b4u_icon( 'layers' ); ?><span><?php esc_html_e( 'Manufacturers and exporters', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'users' ); ?><span><?php esc_html_e( 'CA, legal and consulting firms', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'cart' ); ?><span><?php esc_html_e( 'Traders and e-commerce', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'pin' ); ?><span><?php esc_html_e( 'Local service businesses', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'grid' ); ?><span><?php esc_html_e( 'Real estate and education', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'shield' ); ?><span><?php esc_html_e( 'Healthcare and clinics', 'build4u' ); ?></span></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="section section--tight">
	<div class="container container--narrow">
		<?php b4u_faq( b4u_faqs( 'about' ), __( 'About us, briefly', 'build4u' ), 'about-faq-title' ); ?>
	</div>
</section>

<?php
b4u_cta_band( array(
	'title' => __( 'A conversation, not a pitch deck.', 'build4u' ),
	'lead'  => __( 'Tell us what is happening. If we are not the right partner, we will say so and point you somewhere better.', 'build4u' ),
	'primary' => array( 'label' => __( 'Talk to Build4U', 'build4u' ), 'url' => b4u_page_url( 'contact' ) ),
) );

get_footer();
