<?php
/**
 * Blog index / fallback archive.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

$title = is_home() ? __( 'Notes on speed, search and follow-up', 'build4u' ) : wp_strip_all_tags( get_the_archive_title() );
$lead  = is_home() ? __( 'Practical writing for business owners: why sites get slow, what plugin counts really cost, how SEO timelines work and how to stop leads slipping away.', 'build4u' ) : wp_strip_all_tags( get_the_archive_description() );

b4u_page_hero( array(
	'eyebrow' => __( 'Build4U journal', 'build4u' ),
	'title'   => $title,
	'lead'    => $lead,
) );
?>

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
			<?php
			the_posts_pagination( array(
				'mid_size'  => 1,
				'prev_text' => __( 'Previous', 'build4u' ),
				'next_text' => __( 'Next', 'build4u' ),
				'class'     => 'pagination',
			) );
			?>
		<?php else : ?>
			<div class="empty-state">
				<h2><?php esc_html_e( 'Nothing published here yet.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'The journal is being written. In the meantime, the service pages explain how we work in detail.', 'build4u' ); ?></p>
				<?php echo b4u_button( __( 'Explore services', 'build4u' ), b4u_page_url( 'services' ), 'primary', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
b4u_cta_band();
get_footer();
