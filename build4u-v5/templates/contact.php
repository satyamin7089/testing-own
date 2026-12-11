<?php
/**
 * Template Name: Contact
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

$contact = b4u_contact();

b4u_page_hero( array(
	'eyebrow' => __( 'Contact', 'build4u' ),
	'title'   => __( 'Tell us what is happening. We will tell you what we would fix first.', 'build4u' ),
	'lead'    => __( 'Every enquiry reaches a person, with the page and campaign attached so you do not have to repeat yourself. Replies within one business day, Monday to Saturday.', 'build4u' ),
	'crumbs'  => true,
) );
?>

<section class="section">
	<div class="container">
		<div class="contact-layout">
			<div class="contact-layout__form">
				<?php b4u_lead_form( array(
					'context' => 'contact',
					'title'   => __( 'Send an enquiry', 'build4u' ),
					'lead'    => __( 'Fields marked * are required. Prefer WhatsApp? Use the button below — it opens with a message ready.', 'build4u' ),
				) ); ?>
			</div>

			<aside class="contact-layout__aside" aria-labelledby="contact-details-title">
				<h2 id="contact-details-title"><?php esc_html_e( 'Direct routes', 'build4u' ); ?></h2>
				<?php b4u_contact_details(); ?>

				<div class="contact-cta">
					<p><?php esc_html_e( 'Need an answer today?', 'build4u' ); ?></p>
					<?php echo b4u_button( __( 'WhatsApp us', 'build4u' ), b4u_whatsapp_url(), 'primary', array( 'class' => 'btn--block', 'icon' => 'message', 'external' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<a class="contact-cta__phone" href="tel:<?php echo esc_attr( $contact['phone_raw'] ); ?>"><?php echo b4u_icon( 'phone', 'icon--sm' ); ?><?php echo esc_html( $contact['phone'] ); ?></a>
				</div>

				<div class="response-note">
					<?php echo b4u_icon( 'clock' ); ?>
					<p><strong><?php esc_html_e( 'Typical response time', 'build4u' ); ?></strong><br><?php esc_html_e( 'Within one business day. WhatsApp usually within the hour during working hours.', 'build4u' ); ?></p>
				</div>
			</aside>
		</div>
	</div>
</section>

<section class="section section--ice" id="checklist" aria-labelledby="checklist-title">
	<div class="container">
		<div class="split split--6-6" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_section_head(
					__( 'Free, no email wall', 'build4u' ),
					__( 'The 12-point digital presence checklist.', 'build4u' ),
					__( 'Run through this before you spend anything on marketing. It is the same list we use in a first review — no form required, no “download to unlock”.', 'build4u' ),
					'h2',
					'left',
					'checklist-title'
				);
				?>
				<p class="muted"><?php esc_html_e( 'If two or more fail, the problem is probably technical rather than promotional.', 'build4u' ); ?></p>
			</div>
			<div class="split__col">
				<ol class="checklist">
					<li><?php esc_html_e( 'Does the first screen say what you sell, in the customer’s words?', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Does it load in under three seconds on a mid-range Android on 4G?', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Is there one obvious next step above the fold?', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Can a visitor reach you on WhatsApp in one tap?', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Does every form actually deliver — and do you know when it fails?', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Do you know which page produced last month’s enquiries?', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Is the same enquiry answered twice by two people?', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Are your name, address and phone identical everywhere online?', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Does each page have one H1 and a clear heading order?', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Do you rank for anything other than your own business name?', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'If a plugin update broke the site, who would notice?', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Can you export your content and move hosts without a rebuild?', 'build4u' ); ?></li>
				</ol>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="visit-card" data-reveal>
			<div>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Office', 'build4u' ); ?></p>
				<h2><?php esc_html_e( 'Kanpur, Uttar Pradesh', 'build4u' ); ?></h2>
				<address><?php echo esc_html( $contact['address'] ); ?></address>
				<p class="muted"><?php esc_html_e( 'Local clients are welcome to visit — please call or WhatsApp first so someone is available.', 'build4u' ); ?></p>
			</div>
			<ul class="visit-card__facts">
				<li><span><?php echo b4u_icon( 'clock' ); ?></span><div><strong><?php esc_html_e( 'Mon–Sat', 'build4u' ); ?></strong><small>10:00–19:00 IST</small></div></li>
				<li><span><?php echo b4u_icon( 'phone' ); ?></span><div><strong><?php echo esc_html( $contact['phone'] ); ?></strong><small><?php esc_html_e( 'Call or WhatsApp', 'build4u' ); ?></small></div></li>
				<li><span><?php echo b4u_icon( 'mail' ); ?></span><div><strong><?php echo esc_html( $contact['email'] ); ?></strong><small><?php esc_html_e( 'Replies within one business day', 'build4u' ); ?></small></div></li>
			</ul>
		</div>
	</div>
</section>

<?php get_footer(); ?>
