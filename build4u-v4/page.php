<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="content-shell content-shell--article">
	<div class="container article-container">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'article-card' ); ?> id="post-<?php the_ID(); ?>">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Build4U</p>
				<h1><?php echo esc_html( get_the_title() ); ?></h1>
				<div class="entry-content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
