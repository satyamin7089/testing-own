<?php
/**
 * Template Name: Blog Index
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

b4u_page_hero( array(
	'eyebrow' => __( 'Journal', 'build4u' ),
	'title'   => __( 'Notes on speed, search and follow-up.', 'build4u' ),
	'lead'    => __( 'Practical writing for business owners: why sites get slow, what plugin counts really cost, how SEO timelines work, and how to stop leads slipping away. No filler, no daily posting quota.', 'build4u' ),
) );
?>

<section class="section">
	<div class="container">
		<?php
		$blog_query = new WP_Query( array(
			'post_type'      => 'post',
			'posts_per_page' => 9,
			'ignore_sticky_posts' => true,
		) );

		if ( $blog_query->have_posts() ) :
			?>
			<div class="post-grid">
				<?php
				while ( $blog_query->have_posts() ) :
					$blog_query->the_post();
					get_template_part( 'template-parts/card', 'post' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php
			the_posts_pagination( array(
				'mid_size' => 1,
				'class'    => 'pagination',
			) );
			?>
		<?php else : ?>
			<div class="empty-state">
				<h2><?php esc_html_e( 'The first notes are being written.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'The journal covers WordPress performance, plugin risk, honest SEO timelines and CRM practice. In the meantime, the service pages explain how we work in detail.', 'build4u' ); ?></p>
				<div class="btn-row">
					<?php
					echo b4u_button( __( 'Explore services', 'build4u' ), b4u_page_url( 'services' ), 'primary', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo b4u_button( __( 'Talk to us', 'build4u' ), b4u_page_url( 'contact' ), 'secondary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="section section--ice">
	<div class="container">
		<div class="newsletter">
			<div>
				<h2><?php esc_html_e( 'One useful note a month.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'No newsletter theatre. One idea you can apply, and a clear way to unsubscribe. Consent is recorded, and the list is never sold or shared.', 'build4u' ); ?></p>
			</div>
			<form class="newsletter__form" action="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>" method="get">
				<label class="visually-hidden" for="newsletter-email"><?php esc_html_e( 'Email address', 'build4u' ); ?></label>
				<input type="email" id="newsletter-email" name="email" placeholder="you@business.in" required>
				<button class="btn btn--primary" type="submit"><?php esc_html_e( 'Request to join', 'build4u' ); ?><?php echo b4u_icon( 'arrow-right', 'btn__icon' ); ?></button>
			</form>
		</div>
	</div>
</section>

<?php get_footer(); ?>
