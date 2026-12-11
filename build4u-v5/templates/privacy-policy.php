<?php
/**
 * Template Name: Privacy Policy
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

$contact = b4u_contact();
$updated = get_the_modified_date();
?>

<section class="page-hero page-hero--legal">
	<div class="container">
		<?php b4u_breadcrumbs(); ?>
		<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Legal', 'build4u' ); ?></p>
		<h1><?php esc_html_e( 'Privacy Policy', 'build4u' ); ?></h1>
		<p class="page-hero__lead"><?php esc_html_e( 'What we collect when you contact us, why we collect it, where it goes and how to have it removed. Written to be read, not to be survived.', 'build4u' ); ?></p>
		<p class="legal-meta">
			<span><?php echo b4u_icon( 'clock', 'icon--xs' ); ?><?php echo esc_html( sprintf( /* translators: %s: date. */ __( 'Last updated %s', 'build4u' ), $updated ) ); ?></span>
			<span><?php echo b4u_icon( 'shield', 'icon--xs' ); ?><?php esc_html_e( 'Applies to build4u.in', 'build4u' ); ?></span>
		</p>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="legal-layout">
			<nav class="legal-nav" aria-label="<?php esc_attr_e( 'On this page', 'build4u' ); ?>">
				<p class="legal-nav__title"><?php esc_html_e( 'On this page', 'build4u' ); ?></p>
				<ol>
					<li><a href="#who"><?php esc_html_e( 'Who we are', 'build4u' ); ?></a></li>
					<li><a href="#collect"><?php esc_html_e( 'What we collect', 'build4u' ); ?></a></li>
					<li><a href="#why"><?php esc_html_e( 'Why we collect it', 'build4u' ); ?></a></li>
					<li><a href="#crm"><?php esc_html_e( 'CRM and processors', 'build4u' ); ?></a></li>
					<li><a href="#cookies"><?php esc_html_e( 'Cookies and analytics', 'build4u' ); ?></a></li>
					<li><a href="#retention"><?php esc_html_e( 'How long we keep it', 'build4u' ); ?></a></li>
					<li><a href="#rights"><?php esc_html_e( 'Your choices and rights', 'build4u' ); ?></a></li>
					<li><a href="#security"><?php esc_html_e( 'Security', 'build4u' ); ?></a></li>
					<li><a href="#contact"><?php esc_html_e( 'Contact', 'build4u' ); ?></a></li>
				</ol>
			</nav>

			<div class="legal-content prose">
				<div class="legal-notice">
					<?php echo b4u_icon( 'info' ); ?>
					<p><?php esc_html_e( 'This policy describes how the Build4U website actually behaves. It is written for review by your legal counsel — it is not legal advice, and it should be checked against your own obligations before publication.', 'build4u' ); ?></p>
				</div>

				<h2 id="who"><?php esc_html_e( '1. Who we are', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'Build4U.in is owned and operated by ASRSBot Technology, with its office at MIG-49, Barra-6, Kanpur (UP) 208027, India. For the purposes of applicable data protection law, ASRSBot Technology is the controller of the personal data described here.', 'build4u' ); ?></p>
				<p><?php echo wp_kses_post( sprintf( /* translators: 1: email, 2: phone. */ __( 'You can reach us at <a href="mailto:%1$s">%1$s</a> or <a href="tel:%2$s">%3$s</a>.', 'build4u' ), $contact['email'], $contact['phone_raw'], $contact['phone'] ) ); ?></p>

				<h2 id="collect"><?php esc_html_e( '2. What we collect', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'We only collect what the enquiry needs. When you submit a form on this site, we receive:', 'build4u' ); ?></p>
				<ul>
					<li><?php esc_html_e( 'Your name, business name, email address and phone number.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Your current website address, if you choose to give it.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'The service you are interested in, your message and your preferred reply channel.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'The page you submitted from, the referring URL, campaign parameters (UTM), a click identifier if you arrived from an ad, and the submission time.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'A record that you ticked the consent box, and when.', 'build4u' ); ?></li>
				</ul>
				<p><?php esc_html_e( 'We do not ask for and do not want sensitive personal data (health, biometric, financial account numbers, identity documents) through this website. If a project requires documents, we agree a secure method separately.', 'build4u' ); ?></p>
				<p><?php esc_html_e( 'If you contact us on WhatsApp, your message and phone number are processed through the WhatsApp Business Platform and are subject to WhatsApp’s own terms in addition to this policy.', 'build4u' ); ?></p>

				<h2 id="why"><?php esc_html_e( '3. Why we collect it', 'build4u' ); ?></h2>
				<ul>
					<li><strong><?php esc_html_e( 'To answer you.', 'build4u' ); ?></strong> <?php esc_html_e( 'The enquiry cannot be handled without a way to reply.', 'build4u' ); ?></li>
					<li><strong><?php esc_html_e( 'To prepare a useful response.', 'build4u' ); ?></strong> <?php esc_html_e( 'Knowing the page and service helps us not ask you to repeat yourself.', 'build4u' ); ?></li>
					<li><strong><?php esc_html_e( 'To keep a record of consent.', 'build4u' ); ?></strong> <?php esc_html_e( 'So we can show that you agreed to be contacted.', 'build4u' ); ?></li>
					<li><strong><?php esc_html_e( 'To improve the site.', 'build4u' ); ?></strong> <?php esc_html_e( 'Aggregated page performance and enquiry sources, not individual profiling.', 'build4u' ); ?></li>
				</ul>
				<p><?php esc_html_e( 'We do not sell personal data. We do not add you to a marketing list because you asked a question — marketing email requires a separate, explicit opt-in.', 'build4u' ); ?></p>

				<h2 id="crm"><?php esc_html_e( '4. CRM and processors', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'Enquiries from this website are delivered to our customer relationship management system so that follow-up is not lost. The website sends your details to that system through a secure, token-authenticated server connection. Visitors never see the CRM interface on this site.', 'build4u' ); ?></p>
				<p><?php esc_html_e( 'Depending on the services you use, your data may also be processed by:', 'build4u' ); ?></p>
				<ul>
					<li><?php esc_html_e( 'Our hosting and email providers, for delivery and storage.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Meta, if you contact us through WhatsApp Business.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Our email sending provider, if you opt in to occasional notes.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Payment gateways, if you become a client and pay online — those pages are hosted by the gateway.', 'build4u' ); ?></li>
				</ul>
				<p><?php esc_html_e( 'Each of these processes data under its own terms. We choose providers that process data lawfully and limit what we send them to what the task requires.', 'build4u' ); ?></p>

				<h2 id="cookies"><?php esc_html_e( '5. Cookies and analytics', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'This website sets no advertising cookies and loads no third-party tracking scripts by default. Fonts, icons and styles are served from this domain, so visiting a page does not send your IP address to a font or icon CDN.', 'build4u' ); ?></p>
				<p><?php esc_html_e( 'If analytics is enabled on the live site, it is configured to measure page performance and enquiry sources in aggregate. Where required, a consent banner will gate any non-essential measurement, and you can decline without losing access to the site.', 'build4u' ); ?></p>
				<p><?php esc_html_e( 'A strictly necessary cookie may be set to remember a form’s state or to protect against cross-site request forgery. These are not used for tracking.', 'build4u' ); ?></p>

				<h2 id="retention"><?php esc_html_e( '6. How long we keep it', 'build4u' ); ?></h2>
				<ul>
					<li><?php esc_html_e( 'Enquiries that do not become projects: retained for up to 24 months, then deleted.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Client project records: retained for the duration of the engagement and for the period required by tax and contract law afterwards.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Marketing subscriptions: retained until you unsubscribe, plus a suppression record so we do not email you again by mistake.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Consent records: retained for as long as we rely on that consent.', 'build4u' ); ?></li>
				</ul>

				<h2 id="rights"><?php esc_html_e( '7. Your choices and rights', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'You can ask us to:', 'build4u' ); ?></p>
				<ul>
					<li><?php esc_html_e( 'Tell you what personal data we hold about you.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Correct anything inaccurate.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Delete your enquiry and contact record.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Withdraw consent for future contact.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Stop marketing email — every email includes an unsubscribe link.', 'build4u' ); ?></li>
				</ul>
				<p><?php echo wp_kses_post( sprintf( /* translators: %s: email. */ __( 'Email <a href="mailto:%s">%s</a> with the request. We respond within 30 days and may ask a question to confirm the request is genuinely yours. Erasure requests are honoured unless we are legally required to retain a record.', 'build4u' ), $contact['email'], $contact['email'] ) ); ?></p>

				<h2 id="security"><?php esc_html_e( '8. Security', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'Form submissions are validated on the server, protected by a nonce, a honeypot and a time check, and rate limited. Data in transit is encrypted. Access to the CRM is limited to the people who need it to reply to you. No system is perfectly secure, but we minimise the surface deliberately: no third-party form embeds, no unnecessary scripts and no marketing pixels on the site.', 'build4u' ); ?></p>

				<h2 id="contact"><?php esc_html_e( '9. Contact and changes', 'build4u' ); ?></h2>
				<p><?php echo wp_kses_post( sprintf( /* translators: 1: address, 2: email. */ __( 'Write to us at %1$s, or email <a href="mailto:%2$s">%2$s</a>. If we change this policy materially, we will update the date at the top of this page and, where the change affects existing enquiries, tell affected contacts directly.', 'build4u' ), esc_html( $contact['address'] ), $contact['email'] ) ); ?></p>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
