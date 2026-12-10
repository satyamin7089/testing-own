<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="content-shell content-shell--listing">
	<div class="container">
		<header class="archive-heading">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Build4U journal</p>
			<h1>Ideas for a more connected business.</h1>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/content' ); ?>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php else : ?>
			<p class="empty-state">There are no articles here yet. Visit the resources page for practical starting points.</p>
			<a class="button button--primary" href="<?php echo esc_url( b4v4_page_url( 'resources' ) ); ?>">Explore resources</a>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
