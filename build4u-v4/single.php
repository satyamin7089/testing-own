<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="content-shell content-shell--article">
	<div class="container article-container">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'article-card' ); ?> id="post-<?php the_ID(); ?>">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php echo esc_html( get_the_date() ); ?></p>
				<h1><?php echo esc_html( get_the_title() ); ?></h1>
				<div class="article-meta"><span>By <?php echo esc_html( get_the_author() ); ?></span><?php if ( has_category() ) : ?><span><?php the_category( ', ' ); ?></span><?php endif; ?></div>
				<?php if ( has_post_thumbnail() ) : ?><figure class="article-featured-image"><?php the_post_thumbnail( 'large' ); ?></figure><?php endif; ?>
				<div class="entry-content"><?php the_content(); ?></div>
				<?php wp_link_pages(); ?>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
