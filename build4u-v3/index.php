<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<main id="main-content" class="b4v3-main b4v3-editorial-hero"><div class="b4v3-wrap b4v3-editorial-hero__inner"><p class="b4v3-kicker"><span></span>BUILD4U JOURNAL</p><h1>Ideas for a more useful digital presence.</h1><div class="b4v3-post-list"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?><article <?php post_class(); ?>><p><?php echo esc_html( get_the_date() ); ?></p><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article><?php endwhile; the_posts_pagination(); else : ?><p>There are no articles published yet. <a href="<?php echo esc_url( b4v3_url( 'resources' ) ); ?>">Explore the resources page.</a></p><?php endif; ?></div></div></main><?php get_footer();
