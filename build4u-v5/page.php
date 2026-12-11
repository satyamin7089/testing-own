<?php
/**
 * Default page: page hero, block content, CTA.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	b4u_page_hero( array(
		'eyebrow' => __( 'Build4U', 'build4u' ),
		'title'   => get_the_title(),
		'lead'    => has_excerpt() ? get_the_excerpt() : '',
		'actions' => array(
			array( 'label' => __( 'Talk to us', 'build4u' ), 'url' => b4u_page_url( 'contact' ), 'variant' => 'primary', 'icon' => 'arrow-right' ),
		),
	) );
	?>
	<section class="section">
		<div class="container container--narrow">
			<article class="entry entry--page">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="entry__media">
						<?php the_post_thumbnail( 'b4u-wide', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
					</figure>
				<?php endif; ?>
				<div class="entry__content">
					<?php the_content(); ?>
				</div>
			</article>
		</div>
	</section>
	<?php
endwhile;

b4u_cta_band();
get_footer();
