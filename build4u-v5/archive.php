<?php
/**
 * Archive (category, tag, date, author).
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<p class="label"><?php esc_html_e( 'Archive', 'build4u' ); ?></p>
		<h1 class="page-hero__title" id="page-title"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		<?php if ( get_the_archive_description() ) : ?>
			<div class="page-hero__lead"><?php the_archive_description(); ?></div>
		<?php endif; ?>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card', 'post' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1, 'class' => 'pagination' ) ); ?>
		<?php else : ?>
			<div class="empty-state">
				<h2><?php esc_html_e( 'Nothing published under this archive yet.', 'build4u' ); ?></h2>
				<div class="btn-row">
					<a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'blog' ) ); ?>"><?php esc_html_e( 'Read the journal', 'build4u' ); ?></a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
