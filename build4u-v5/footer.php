<?php
/**
 * Site footer: contact, service links, company, legal, ownership line.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

$contact = b4u_contact();
$services = b4u_services();
?>
</main>

<footer class="site-footer" aria-labelledby="footer-title">
	<h2 id="footer-title" class="visually-hidden"><?php esc_html_e( 'Site footer', 'build4u' ); ?></h2>
	<div class="container">
		<div class="footer-grid">
			<div class="footer-brand">
				<a class="brand brand--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Build4U — home', 'build4u' ); ?>">
					<?php echo b4u_logo( 'light' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<p class="footer-brand__pitch"><?php esc_html_e( 'One digital partner. Everything connected. Website, WhatsApp, SEO, social and email — wired into one lead record, run by one accountable team.', 'build4u' ); ?></p>
				<a class="footer-brand__review" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Get a free digital presence review', 'build4u' ); ?><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a>
			</div>

			<nav class="footer-col" aria-labelledby="footer-services">
				<h3 id="footer-services"><?php esc_html_e( 'Services', 'build4u' ); ?></h3>
				<ul>
					<?php foreach ( $services as $key => $service ) : ?>
						<li><a href="<?php echo esc_url( b4u_service_url( $key ) ); ?>"><?php echo esc_html( $service['name'] ); ?></a></li>
					<?php endforeach; ?>
					<li><a href="<?php echo esc_url( b4u_page_url( 'crm-integrations' ) ); ?>"><?php esc_html_e( 'CRM & Integrations', 'build4u' ); ?></a></li>
					<li><a href="<?php echo esc_url( b4u_page_url( 'custom-development' ) ); ?>"><?php esc_html_e( 'Custom Development', 'build4u' ); ?></a></li>
				</ul>
			</nav>

			<nav class="footer-col" aria-labelledby="footer-company">
				<h3 id="footer-company"><?php esc_html_e( 'Company', 'build4u' ); ?></h3>
				<ul>
					<li><a href="<?php echo esc_url( b4u_page_url( 'about' ) ); ?>"><?php esc_html_e( 'About Build4U', 'build4u' ); ?></a></li>
					<li><a href="<?php echo esc_url( b4u_page_url( 'ecosystem' ) ); ?>"><?php esc_html_e( 'Ecosystem', 'build4u' ); ?></a></li>
					<li><a href="<?php echo esc_url( b4u_page_url( 'technology' ) ); ?>"><?php esc_html_e( 'Technology', 'build4u' ); ?></a></li>
					<li><a href="<?php echo esc_url( b4u_page_url( 'work' ) ); ?>"><?php esc_html_e( 'Case studies', 'build4u' ); ?></a></li>
					<li><a href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'Pricing', 'build4u' ); ?></a></li>
					<li><a href="<?php echo esc_url( b4u_page_url( 'blog' ) ); ?>"><?php esc_html_e( 'Blog', 'build4u' ); ?></a></li>
					<li><a href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'build4u' ); ?></a></li>
				</ul>
			</nav>

			<div class="footer-col footer-col--contact">
				<h3><?php esc_html_e( 'Talk to us', 'build4u' ); ?></h3>
				<ul class="footer-contact">
					<li><a href="mailto:<?php echo esc_attr( $contact['email'] ); ?>"><?php echo b4u_icon( 'mail', 'icon--sm' ); ?><?php echo esc_html( $contact['email'] ); ?></a></li>
					<li><a href="tel:<?php echo esc_attr( $contact['phone_raw'] ); ?>"><?php echo b4u_icon( 'phone', 'icon--sm' ); ?><?php echo esc_html( $contact['phone'] ); ?></a></li>
					<li><a href="<?php echo esc_url( b4u_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--sm' ); ?><?php esc_html_e( 'WhatsApp', 'build4u' ); ?></a></li>
				</ul>
				<address class="footer-address">
					<?php echo b4u_icon( 'pin', 'icon--xs' ); ?>
					<span>MIG-49, Barra-6,<br>Kanpur (UP) 208027 — IN</span>
				</address>
				<p class="footer-hours"><?php echo b4u_icon( 'clock', 'icon--xs' ); ?><?php esc_html_e( 'Mon–Sat, 10:00–19:00 IST', 'build4u' ); ?></p>
			</div>
		</div>

		<div class="footer-bottom">
			<p class="footer-legal">
				<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Build4U</span>
				<span class="footer-legal__sep" aria-hidden="true">·</span>
				<a href="<?php echo esc_url( b4u_page_url( 'privacy-policy' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'build4u' ); ?></a>
				<span class="footer-legal__sep" aria-hidden="true">·</span>
				<a href="<?php echo esc_url( b4u_page_url( 'terms' ) ); ?>"><?php esc_html_e( 'Terms', 'build4u' ); ?></a>
			</p>
			<p class="footer-owner"><?php esc_html_e( 'Build4U.in is owned and operated by ASRSBot Technology.', 'build4u' ); ?></p>
		</div>
	</div>
</footer>

<div class="mobile-bar" aria-label="<?php esc_attr_e( 'Quick contact', 'build4u' ); ?>">
	<a class="mobile-bar__item" href="tel:+917007607191"><?php echo b4u_icon( 'phone', 'icon--sm' ); ?><span><?php esc_html_e( 'Call', 'build4u' ); ?></span></a>
	<a class="mobile-bar__item mobile-bar__item--wa" href="<?php echo esc_url( b4u_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--sm' ); ?><span><?php esc_html_e( 'WhatsApp', 'build4u' ); ?></span></a>
	<a class="mobile-bar__item mobile-bar__item--cta" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>"><?php echo b4u_icon( 'arrow-right', 'icon--sm' ); ?><span><?php esc_html_e( 'Get a quote', 'build4u' ); ?></span></a>
</div>

<?php wp_footer(); ?>
</body>
</html>
