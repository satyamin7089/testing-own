<?php
/**
 * Search results.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<p class="label"><?php esc_html_e( 'Search', 'build4u' ); ?></p>
		<h1 class="page-hero__title" id="page-title">
			<?php
			printf(
				/* translators: %s: search query. */
				esc_html__( 'Results for “%s”', 'build4u' ),
				esc_html( get_search_query() )
			);
			?>
		</h1>
		<div class="page-hero__lead" style="max-width:520px">
			<?php get_search_form(); ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card', 'post' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1, 'class' => 'pagination' ) ); ?>
		<?php else : ?>
			<div class="empty-state">
				<h2><?php esc_html_e( 'Nothing matched that search.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'Try a shorter phrase, or start from the services page.', 'build4u' ); ?></p>
				<div class="btn-row">
					<a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>"><?php esc_html_e( 'Services', 'build4u' ); ?></a>
					<a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'build4u' ); ?></a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
