<?php
/**
 * 404.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section error-404" aria-labelledby="page-title">
	<div class="container">
		<div class="split split--6-6">
			<div class="split__col">
				<p class="error-404__code" aria-hidden="true">404</p>
				<h1 class="page-hero__title" id="page-title" style="margin-top:24px"><?php esc_html_e( 'That page has moved, or never existed.', 'build4u' ); ?></h1>
				<p class="lede"><?php esc_html_e( 'Nothing is broken on your side. Pick a direction below, or search for what you were after.', 'build4u' ); ?></p>
				<div class="btn-row">
					<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'build4u' ); ?></a>
					<a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>"><?php esc_html_e( 'Services', 'build4u' ); ?></a>
				</div>
			</div>
			<div class="split__col">
				<div class="panel">
					<p class="panel__title"><?php esc_html_e( 'Search the site', 'build4u' ); ?></p>
					<?php get_search_form(); ?>
				</div>
				<div class="panel" style="margin-top:16px">
					<p class="panel__title"><?php esc_html_e( 'Start here', 'build4u' ); ?></p>
					<ul class="panel-list">
						<li><a href="<?php echo esc_url( b4u_page_url( 'website4u' ) ); ?>"><strong>Website4U</strong><span>Custom themes, two-second targets</span></a></li>
						<li><a href="<?php echo esc_url( b4u_page_url( 'crm-integrations' ) ); ?>"><strong>CRM &amp; Integrations</strong><span>One enquiry record</span></a></li>
						<li><a href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>"><strong>Pricing</strong><span>Published starting points</span></a></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
