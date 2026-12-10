<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="content-shell content-shell--listing">
	<div class="container">
		<header class="archive-heading">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Search Build4U</p>
			<h1>Results for “<?php echo esc_html( get_search_query() ); ?>”</h1>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/content' ); ?>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php else : ?>
			<p class="empty-state">No results found. Try a different phrase or get in touch with our team.</p>
			<a class="button button--primary" href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">Ask Build4U</a>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
