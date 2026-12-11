<?php
/**
 * 404.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section error-page">
	<div class="container">
		<div class="error-page__inner">
			<p class="error-page__code" aria-hidden="true">404</p>
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Page not found', 'build4u' ); ?></p>
			<h1><?php esc_html_e( 'That page has moved, or never existed.', 'build4u' ); ?></h1>
			<p class="lede"><?php esc_html_e( 'Nothing is broken on your side. Here are the routes people usually want — or search the site.', 'build4u' ); ?></p>

			<div class="search-panel"><?php get_search_form(); ?></div>

			<ul class="error-links">
				<li><a href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>"><?php echo b4u_icon( 'layers', 'icon--sm' ); ?><span><?php esc_html_e( 'All services', 'build4u' ); ?></span><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></li>
				<li><a href="<?php echo esc_url( b4u_page_url( 'crm-integrations' ) ); ?>"><?php echo b4u_icon( 'database', 'icon--sm' ); ?><span><?php esc_html_e( 'CRM & Integrations', 'build4u' ); ?></span><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></li>
				<li><a href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>"><?php echo b4u_icon( 'card', 'icon--sm' ); ?><span><?php esc_html_e( 'Pricing', 'build4u' ); ?></span><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></li>
				<li><a href="<?php echo esc_url( b4u_page_url( 'blog' ) ); ?>"><?php echo b4u_icon( 'chart', 'icon--sm' ); ?><span><?php esc_html_e( 'Blog', 'build4u' ); ?></span><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></li>
				<li><a href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>"><?php echo b4u_icon( 'mail', 'icon--sm' ); ?><span><?php esc_html_e( 'Contact', 'build4u' ); ?></span><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></li>
			</ul>

			<div class="btn-row">
				<?php
				echo b4u_button( __( 'Back to home', 'build4u' ), home_url( '/' ), 'primary', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo b4u_button( __( 'WhatsApp us', 'build4u' ), b4u_whatsapp_url(), 'secondary', array( 'icon' => 'message', 'external' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
