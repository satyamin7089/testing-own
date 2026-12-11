<?php
/**
 * Default page template.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="page-hero" aria-labelledby="page-title">
		<div class="container">
			<p class="label"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
			<h1 class="page-hero__title" id="page-title"><?php the_title(); ?></h1>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<article <?php post_class( 'prose' ); ?>>
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<nav class="pagination" aria-label="' . esc_attr__( 'Page sections', 'build4u' ) . '">',
						'after'  => '</nav>',
					)
				);
				?>
			</article>
		</div>
	</section>
	<?php
endwhile;

get_footer();
