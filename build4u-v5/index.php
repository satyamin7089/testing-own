<?php
/**
 * Journal index / fallback archive.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

$b4u_title = is_home() ? __( 'Notes on speed, search and follow-up', 'build4u' ) : wp_strip_all_tags( get_the_archive_title() );
$b4u_lead  = is_home()
	? __( 'Practical writing for business owners: why sites get slow, what plugin counts really cost, how SEO timelines work, and how to stop leads slipping away.', 'build4u' )
	: wp_strip_all_tags( get_the_archive_description() );
?>

<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<p class="label"><?php esc_html_e( 'Journal', 'build4u' ); ?></p>
		<h1 class="page-hero__title" id="page-title"><?php echo esc_html( $b4u_title ); ?></h1>
		<?php if ( $b4u_lead ) : ?>
			<p class="page-hero__lead"><?php echo esc_html( $b4u_lead ); ?></p>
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
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => __( 'Previous', 'build4u' ),
					'next_text' => __( 'Next', 'build4u' ),
					'class'     => 'pagination',
				)
			);
			?>
		<?php else : ?>
			<div class="empty-state">
				<p class="label"><?php esc_html_e( 'Nothing here yet', 'build4u' ); ?></p>
				<h2><?php esc_html_e( 'The first notes are being written.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'The journal covers performance, search, integrations and follow-up. In the meantime, the service pages explain how we work in detail.', 'build4u' ); ?></p>
				<div class="btn-row">
					<a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>"><?php esc_html_e( 'Explore services', 'build4u' ); ?></a>
					<a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Talk to us', 'build4u' ); ?></a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
