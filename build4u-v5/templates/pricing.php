<?php
/**
 * Template Name: Pricing & Plans
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

$plans = b4u_plans();

b4u_page_hero( array(
	'eyebrow' => __( 'Pricing', 'build4u' ),
	'title'   => __( 'Custom-quoted, and clear about what is one-time.', 'build4u' ),
	'lead'    => __( 'We publish the shape of each plan instead of a number that hides assumptions. After a short call you get a proposal separating one-time build costs, recurring work and third-party platform charges.', 'build4u' ),
	'actions' => array(
		array( 'label' => __( 'Get a quote', 'build4u' ), 'url' => b4u_page_url( 'contact' ), 'variant' => 'primary', 'icon' => 'arrow-right' ),
		array( 'label' => __( 'Ask on WhatsApp', 'build4u' ), 'url' => b4u_whatsapp_url(), 'variant' => 'secondary', 'icon' => 'message', 'external' => true ),
	),
) );
?>

<section class="section">
	<div class="container">
		<div class="plan-grid plan-grid--page">
			<?php foreach ( $plans as $key => $plan ) : ?>
				<article class="plan-card<?php echo ! empty( $plan['popular'] ) ? ' plan-card--popular' : ''; ?>" data-reveal>
					<?php if ( ! empty( $plan['popular'] ) ) : ?>
						<span class="plan-card__badge"><?php esc_html_e( 'Most chosen starting point', 'build4u' ); ?></span>
					<?php endif; ?>
					<span class="plan-card__icon"><?php echo b4u_icon( $plan['icon'] ); ?></span>
					<h2 class="plan-card__name"><?php echo esc_html( $plan['name'] ); ?></h2>
					<p class="plan-card__for"><?php echo esc_html( $plan['for'] ); ?></p>
					<p class="plan-card__price"><?php echo esc_html( $plan['price'] ); ?></p>
					<p class="plan-card__summary"><?php echo esc_html( $plan['summary'] ); ?></p>
					<ul class="plan-card__list">
						<?php foreach ( $plan['includes'] as $item ) : ?>
							<li><?php echo b4u_icon( 'check', 'icon--xs' ); ?><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
					<div class="plan-card__split">
						<p><strong><?php esc_html_e( 'One-time', 'build4u' ); ?></strong><span><?php echo esc_html( $plan['once'] ); ?></span></p>
						<p><strong><?php esc_html_e( 'Recurring', 'build4u' ); ?></strong><span><?php echo esc_html( $plan['monthly'] ); ?></span></p>
					</div>
					<div class="plan-card__foot">
						<?php echo b4u_button( __( 'Discuss this scope', 'build4u' ), b4u_page_url( 'contact' ), ! empty( $plan['popular'] ) ? 'primary' : 'secondary', array( 'class' => 'btn--block' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="third-party-title">
	<div class="container">
		<div class="split split--6-6" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_section_head(
					__( 'Be clear about this', 'build4u' ),
					__( 'Some costs are not ours.', 'build4u' ),
					__( 'We never bury platform fees inside a quote. These are billed by the provider, often directly to you, so you can see exactly what you are buying from whom.', 'build4u' ),
					'h2',
					'left',
					'third-party-title'
				);
				?>
				<p class="muted"><?php esc_html_e( 'Where a provider offers several tiers, we will recommend the smallest one that fits rather than the one with the best margin.', 'build4u' ); ?></p>
			</div>
			<div class="split__col">
				<ul class="cost-list">
					<li><span><?php echo b4u_icon( 'globe' ); ?></span><div><strong><?php esc_html_e( 'Domain and hosting', 'build4u' ); ?></strong><p><?php esc_html_e( 'Paid to your hosting provider, in your account.', 'build4u' ); ?></p></div></li>
					<li><span><?php echo b4u_icon( 'message' ); ?></span><div><strong><?php esc_html_e( 'WhatsApp conversation charges', 'build4u' ); ?></strong><p><?php esc_html_e( 'Billed by Meta per conversation category and volume.', 'build4u' ); ?></p></div></li>
					<li><span><?php echo b4u_icon( 'mail' ); ?></span><div><strong><?php esc_html_e( 'Email sending infrastructure', 'build4u' ); ?></strong><p><?php esc_html_e( 'Paid to the sending provider, usually by volume.', 'build4u' ); ?></p></div></li>
					<li><span><?php echo b4u_icon( 'card' ); ?></span><div><strong><?php esc_html_e( 'Payment gateway fees', 'build4u' ); ?></strong><p><?php esc_html_e( 'Per transaction, charged by Razorpay, PayU, Stripe or Cashfree.', 'build4u' ); ?></p></div></li>
					<li><span><?php echo b4u_icon( 'chart' ); ?></span><div><strong><?php esc_html_e( 'Paid advertising', 'build4u' ); ?></strong><p><?php esc_html_e( 'Spent directly with the ad platform, never marked up by us.', 'build4u' ); ?></p></div></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="pricing-faq-title">
	<div class="container container--narrow">
		<?php b4u_faq( b4u_faqs( 'pricing' ), __( 'Pricing questions', 'build4u' ), 'pricing-faq-title' ); ?>
	</div>
</section>

<?php
b4u_cta_band( array(
	'title' => __( 'Get a proposal you can compare.', 'build4u' ),
	'lead'  => __( 'A written scope, a timeline, a one-time and recurring split, and the third-party costs listed separately. No pressure to sign on the call.', 'build4u' ),
	'primary' => array( 'label' => __( 'Request a quote', 'build4u' ), 'url' => b4u_page_url( 'contact' ) ),
) );

get_footer();
