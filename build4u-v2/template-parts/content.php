<article <?php post_class( 'post-card' ); ?> id="post-<?php the_ID(); ?>">
	<a class="post-card__image" href="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Read %s', get_the_title() ) ); ?>">
		<?php if ( has_post_thumbnail() ) : ?><?php the_post_thumbnail( 'medium_large' ); ?><?php else : ?><span class="post-card__placeholder" aria-hidden="true"><span>B4U</span></span><?php endif; ?>
	</a>
	<div class="post-card__body">
		<p class="post-card__meta"><?php echo esc_html( get_the_date() ); ?><?php if ( has_category() ) : ?><span><?php the_category( ' · ' ); ?></span><?php endif; ?></p>
		<h2><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h2>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '…' ) ); ?></p>
		<a class="text-link" href="<?php echo esc_url( get_permalink() ); ?>">Read article <span aria-hidden="true">→</span></a>
	</div>
</article>
