<?php
/**
 * Search results.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

b4u_page_hero( array(
	'eyebrow' => __( 'Search', 'build4u' ),
	/* translators: %s: search query. */
	'title'   => sprintf( __( 'Results for “%s”', 'build4u' ), get_search_query() ),
	'lead'    => sprintf( /* translators: %d: result count. */ _n( '%d page matched your search.', '%d pages matched your search.', (int) $wp_query->found_posts, 'build4u' ), (int) $wp_query->found_posts ),
) );
?>

<section class="section">
	<div class="container">
		<div class="search-panel">
			<?php get_search_form(); ?>
		</div>

		<?php if ( have_posts() ) : ?>
			<ul class="search-results">
				<?php while ( have_posts() ) : the_post(); ?>
					<li class="search-result">
						<p class="search-result__type"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? 'Page' ); ?></p>
						<h2 class="search-result__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="search-result__excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 32, '…' ) ); ?></p>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php the_posts_pagination( array( 'mid_size' => 1, 'class' => 'pagination' ) ); ?>
		<?php else : ?>
			<div class="empty-state">
				<h2><?php esc_html_e( 'No matches.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'Try a shorter phrase — “website”, “WhatsApp”, “SEO”, “CRM” or “pricing”.', 'build4u' ); ?></p>
				<div class="btn-row">
					<?php
					echo b4u_button( __( 'Browse services', 'build4u' ), b4u_page_url( 'services' ), 'primary', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo b4u_button( __( 'Contact us', 'build4u' ), b4u_page_url( 'contact' ), 'secondary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
