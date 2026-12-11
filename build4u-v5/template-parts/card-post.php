<?php
/**
 * Post card used on the blog index, archives and related posts.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;
?>
<article class="post-card">
	<a class="post-card__link" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<div class="post-card__media">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'b4u-card', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
			<?php else : ?>
				<div class="post-card__placeholder" aria-hidden="true"><?php echo b4u_icon( 'chart', 'icon--lg' ); ?></div>
			<?php endif; ?>
		</div>
		<div class="post-card__body">
			<p class="post-card__meta">
				<span><?php echo esc_html( get_the_date() ); ?></span>
				<span><?php echo esc_html( sprintf( /* translators: %d: minutes. */ __( '%d min read', 'build4u' ), b4u_reading_time() ) ); ?></span>
			</p>
			<h2 class="post-card__title"><?php the_title(); ?></h2>
			<p class="post-card__excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 24, '…' ) ); ?></p>
			<span class="post-card__foot"><?php esc_html_e( 'Read the note', 'build4u' ); ?><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></span>
		</div>
	</a>
</article>
