<?php
/**
 * Template Name: Thank You
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

list( $state, $message ) = b4u_thank_you_status();
$contact = b4u_contact();
?>

<section class="section thanks">
	<div class="container container--narrow">
		<div class="thanks__card">
			<span class="thanks__icon thanks__icon--<?php echo esc_attr( $state ); ?>">
				<?php echo b4u_icon( 'ok' === $state ? 'check' : 'info' ); ?>
			</span>
			<h1><?php echo 'ok' === $state ? esc_html__( 'Thank you — your enquiry is with us.', 'build4u' ) : esc_html__( 'That did not go through.', 'build4u' ); ?></h1>
			<p class="lede"><?php echo esc_html( $message ); ?></p>

			<?php if ( 'ok' === $state ) : ?>
				<div class="thanks__next">
					<h2><?php esc_html_e( 'What happens next', 'build4u' ); ?></h2>
					<ol class="thanks__steps">
						<li><span>01</span><div><strong><?php esc_html_e( 'A person reads it', 'build4u' ); ?></strong><p><?php esc_html_e( 'Not a queue, not a bot. Usually within one business day.', 'build4u' ); ?></p></div></li>
						<li><span>02</span><div><strong><?php esc_html_e( 'We reply on your preferred channel', 'build4u' ); ?></strong><p><?php esc_html_e( 'Email, call or WhatsApp — whichever you selected.', 'build4u' ); ?></p></div></li>
						<li><span>03</span><div><strong><?php esc_html_e( 'You get a straight answer', 'build4u' ); ?></strong><p><?php esc_html_e( 'What we would fix first, what it involves, and whether we are the right fit.', 'build4u' ); ?></p></div></li>
					</ol>
				</div>
			<?php endif; ?>

			<div class="btn-row">
				<?php
				echo b4u_button( __( 'WhatsApp us now', 'build4u' ), b4u_whatsapp_url(), 'primary', array( 'icon' => 'message', 'external' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo b4u_button( __( 'Back to services', 'build4u' ), b4u_page_url( 'services' ), 'secondary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</div>

			<p class="thanks__contact">
				<?php esc_html_e( 'Or call', 'build4u' ); ?>
				<a href="tel:<?php echo esc_attr( $contact['phone_raw'] ); ?>"><?php echo esc_html( $contact['phone'] ); ?></a>
				<?php esc_html_e( 'during 10:00–19:00 IST, Mon–Sat.', 'build4u' ); ?>
			</p>
		</div>
	</div>
</section>

<?php get_footer(); ?>
