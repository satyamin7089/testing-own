<?php
/**
 * Comments.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments" aria-labelledby="comments-title">
	<?php if ( have_comments() ) : ?>
		<h2 id="comments-title" class="comments__title">
			<?php
			$count = get_comments_number();
			echo esc_html( sprintf( _n( '%s response', '%s responses', $count, 'build4u' ), number_format_i18n( $count ) ) );
			?>
		</h2>
		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'      => 'ol',
				'short_ping' => true,
				'avatar_size'=> 44,
			) );
			?>
		</ol>
		<?php the_comments_pagination( array( 'class' => 'pagination' ) ); ?>
	<?php endif; ?>

	<?php
	comment_form( array(
		'class_submit'  => 'btn btn--primary',
		'title_reply'   => __( 'Add a response', 'build4u' ),
		'label_submit'  => __( 'Post response', 'build4u' ),
		'comment_notes_before' => '<p class="comment-notes">' . esc_html__( 'Your email address is never published. Required fields are marked.', 'build4u' ) . '</p>',
	) );
	?>
</section>
