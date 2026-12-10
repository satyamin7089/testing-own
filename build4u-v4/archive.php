<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="content-shell content-shell--listing">
	<div class="container">
		<header class="archive-heading">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Explore the journal</p>
			<h1><?php echo esc_html( get_the_archive_title() ); ?></h1>
			<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/content' ); ?>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php else : ?>
			<p class="empty-state">No articles match this archive yet.</p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
