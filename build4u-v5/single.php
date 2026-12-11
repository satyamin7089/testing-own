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
	<article <?php post_class( 'entry' ); ?>>
		<header class="entry-header">
			<div class="container">
				<p class="label"><?php echo esc_html( get_the_date() ); ?></p>
				<h1 class="page-hero__title" style="margin-top:16px"><?php the_title(); ?></h1>
				<p class="entry-meta">
					<span><?php echo esc_html( b4u_reading_time() ); ?> <?php esc_html_e( 'min read', 'build4u' ); ?></span>
					<?php
					$b4u_cats = get_the_category_list( ', ' );
					if ( $b4u_cats ) {
						echo '<span>' . wp_kses_post( $b4u_cats ) . '</span>';
					}
					?>
				</p>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="container" style="margin-top:32px">
				<figure class="entry__media"><?php the_post_thumbnail( 'large' ); ?></figure>
			</div>
		<?php endif; ?>

		<div class="container" style="margin-top:40px">
			<div class="prose entry__content"><?php the_content(); ?></div>

			<?php
			wp_link_pages(
				array(
					'before' => '<nav class="pagination" aria-label="' . esc_attr__( 'Post pages', 'build4u' ) . '">',
					'after'  => '</nav>',
				)
			);
			?>

			<aside class="entry-cta" style="margin-top:48px">
				<div class="panel panel--ink">
					<p class="panel__title"><?php esc_html_e( 'Need this done properly?', 'build4u' ); ?></p>
					<p style="margin:0;color:var(--c-on-ink-soft)"><?php esc_html_e( 'One team for the website, WhatsApp, search and follow-up. Twenty minutes is usually enough to say whether we are the right partner.', 'build4u' ); ?></p>
					<div class="btn-row">
						<a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Book a call', 'build4u' ); ?></a>
					</div>
				</div>
			</aside>
		</div>

		<section class="section" aria-labelledby="related-posts">
			<div class="container">
				<div class="sec-head">
					<p class="sec-head__index"><span>01</span><?php esc_html_e( 'Keep reading', 'build4u' ); ?></p>
					<h2 class="sec-head__title" id="related-posts"><?php esc_html_e( 'Other notes', 'build4u' ); ?></h2>
				</div>
				<div class="post-grid">
					<?php
					$b4u_related = new WP_Query(
						array(
							'post_type'           => 'post',
							'posts_per_page'      => 3,
							'post__not_in'        => array( get_the_ID() ),
							'ignore_sticky_posts' => true,
							'category__in'        => wp_get_post_categories( get_the_ID() ),
						)
					);
					if ( $b4u_related->have_posts() ) :
						while ( $b4u_related->have_posts() ) :
							$b4u_related->the_post();
							get_template_part( 'template-parts/card', 'post' );
						endwhile;
						wp_reset_postdata();
					else :
						echo '<p class="muted">' . esc_html__( 'No further notes yet.', 'build4u' ) . '</p>';
					endif;
					?>
				</div>
			</div>
		</section>
	</article>
	<?php
endwhile;

if ( comments_open() || get_comments_number() ) {
	echo '<section class="section section--paper"><div class="container"><div class="comments-area">';
	comments_template();
	echo '</div></div></section>';
}

get_footer();
