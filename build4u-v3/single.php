<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?><main id="main-content" class="b4v3-main b4v3-editorial-hero"><div class="b4v3-wrap b4v3-editorial-hero__inner"><p class="b4v3-kicker"><span></span><?php echo esc_html( get_the_date() ); ?></p><?php while ( have_posts() ) : the_post(); ?><article <?php post_class(); ?>><h1><?php the_title(); ?></h1><div class="b4v3-entry-content"><?php the_content(); ?></div></article><?php endwhile; ?></div></main><?php get_footer();
