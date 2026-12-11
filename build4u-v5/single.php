<?php
/**
 * Single post.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article class="entry entry--single">
		<header class="entry-hero">
			<div class="container container--narrow">
				<?php b4u_breadcrumbs(); ?>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php echo esc_html( get_the_date() ); ?></p>
				<h1 class="entry-hero__title"><?php the_title(); ?></h1>
				<p class="entry-hero__meta">
					<span><?php echo b4u_icon( 'clock', 'icon--xs' ); ?><?php echo esc_html( sprintf( /* translators: %d: minutes. */ __( '%d min read', 'build4u' ), b4u_reading_time() ) ); ?></span>
					<?php if ( has_category() ) : ?>
						<span><?php echo b4u_icon( 'filter', 'icon--xs' ); ?><?php echo wp_kses_post( get_the_category_list( ', ' ) ); ?></span>
					<?php endif; ?>
				</p>
			</div>
		</header>

		<div class="container container--narrow">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry__media">
					<?php the_post_thumbnail( 'b4u-wide', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async' ) ); ?>
				</figure>
			<?php endif; ?>

			<div class="entry__content">
				<?php the_content(); ?>
				<?php
				wp_link_pages( array(
					'before' => '<nav class="entry-pages" aria-label="' . esc_attr__( 'Post pages', 'build4u' ) . '">',
					'after'  => '</nav>',
				) );
				?>
			</div>

			<aside class="entry-cta">
				<div>
					<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Related service', 'build4u' ); ?></p>
					<h2><?php esc_html_e( 'Want this done for your business?', 'build4u' ); ?></h2>
					<p><?php esc_html_e( 'Tell us what is happening now. We will say plainly whether we can help, and what we would fix first.', 'build4u' ); ?></p>
				</div>
				<div class="btn-row">
					<?php
					echo b4u_button( __( 'Get a free review', 'build4u' ), b4u_page_url( 'contact' ), 'primary', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo b4u_button( __( 'Explore services', 'build4u' ), b4u_page_url( 'services' ), 'secondary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				</div>
			</aside>

			<?php
			$related = get_posts( array(
				'post_type'      => 'post',
				'posts_per_page' => 3,
				'post__not_in'   => array( get_the_ID() ),
				'category__in'   => wp_get_post_categories( get_the_ID() ),
			) );

			if ( $related ) :
				?>
				<section class="entry-related" aria-labelledby="related-posts">
					<h2 id="related-posts"><?php esc_html_e( 'Keep reading', 'build4u' ); ?></h2>
					<div class="post-grid">
						<?php
						global $post;
						foreach ( $related as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
							setup_postdata( $post );
							get_template_part( 'template-parts/card', 'post' );
						endforeach;
						wp_reset_postdata();
						?>
					</div>
				</section>
			<?php endif; ?>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
